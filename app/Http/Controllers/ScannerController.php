<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Office;
use App\Models\User;

class ScannerController extends Controller
{
    private const SCANNER_TIMEZONE = 'Asia/Manila';
    private const EMPTY_TIME = '-';

    /**
     * Parse a raw QR string into a student identifier.
     */
    private function parseStudentId(string $raw): ?string
    {
        $trimmed = trim($raw);
        if (preg_match('/^[A-Za-z0-9_-]+$/', $trimmed)) {
            return $trimmed;
        }

        $decoded = json_decode($trimmed, true);
        if (is_array($decoded)) {
            return $decoded['student_id'] ?? $decoded['id'] ?? $decoded['studentId'] ?? null;
        }

        return null;
    }

    /**
     * Get the configured scanner schedule for the given day.
     */
    private function getScannerSchedule(?Carbon $date = null): array
    {
        $base = ($date ?: Carbon::now(self::SCANNER_TIMEZONE))
            ->copy()
            ->setTimezone(self::SCANNER_TIMEZONE)
            ->format('Y-m-d');

        return [
            // AM time-in: on-time window ends at 8:15 AM; anything after is Late
            'am_in_ontime_cutoff' => Carbon::parse($base . ' 08:15:00', self::SCANNER_TIMEZONE),
            // AM time-out window
            'am_out_start' => Carbon::parse($base . ' 12:00:00', self::SCANNER_TIMEZONE),
            'am_out_end'   => Carbon::parse($base . ' 13:00:00', self::SCANNER_TIMEZONE),
            // PM time-in: on-time window ends at 1:30 PM; anything after is Late
            'pm_in_start'          => Carbon::parse($base . ' 12:00:00', self::SCANNER_TIMEZONE),
            'pm_in_ontime_cutoff'  => Carbon::parse($base . ' 13:30:00', self::SCANNER_TIMEZONE),
            // PM time-out window
            'pm_out_start' => Carbon::parse($base . ' 17:00:00', self::SCANNER_TIMEZONE),
            'pm_out_end'   => Carbon::parse($base . ' 20:00:00', self::SCANNER_TIMEZONE),
            // Day boundaries for session detection
            'am_start' => Carbon::parse($base . ' 00:00:00', self::SCANNER_TIMEZONE),
            'am_end'   => Carbon::parse($base . ' 11:59:59', self::SCANNER_TIMEZONE),
        ];
    }

    /**
     * Determine which session a scan belongs to based on current time.
     * AM = before noon, PM = noon onwards.
     */
    private function getCurrentSession(): ?string
    {
        $now = Carbon::now(self::SCANNER_TIMEZONE);
        return $now->hour < 12 ? 'AM' : 'PM';
    }

    /**
     * Resolve the supervisor's office name.
     */
    private function getSupervisorOffice(User $user): ?string
    {
        $office = Office::where(function ($q) use ($user) {
            $q->where('supervisor_id', $user->id)
                ->orWhere('supervisor_name', $user->name);
        })->first();

        return $office?->name ?? $user->name;
    }

    /**
     * Format a DTR record into display strings.
     */
    private function formatDtr(?DailyTimeRecord $dtr): array
    {
        $fmt = fn($val) => $val
            ? Carbon::parse($val)->setTimezone(self::SCANNER_TIMEZONE)->format('g:i A')
            : self::EMPTY_TIME;

        return [
            'am_time_in' => $fmt($dtr?->am_time_in),
            'am_time_out' => $fmt($dtr?->am_time_out),
            'pm_time_in' => $fmt($dtr?->pm_time_in),
            'pm_time_out' => $fmt($dtr?->pm_time_out),
        ];
    }

    /**
     * Get the current button availability for the scanner UI.
     * The scanner is always open; this just indicates what action is next.
     */
    private function getScannerAvailability(?DailyTimeRecord $dtr = null): array
    {
        $now = Carbon::now(self::SCANNER_TIMEZONE);
        $isAm = $now->hour < 12;

        // Determine what the next action is
        $window = null;
        if ($isAm) {
            if (!$dtr?->am_time_in) {
                $window = 'am_time_in';
            } elseif (!$dtr?->am_time_out) {
                $window = 'am_time_out';
            }
        } else {
            if (!$dtr?->pm_time_in) {
                $window = 'pm_time_in';
            } elseif (!$dtr?->pm_time_out) {
                $window = 'pm_time_out';
            }
        }

        $canTimeIn  = in_array($window, ['am_time_in', 'pm_time_in']);
        $canTimeOut = in_array($window, ['am_time_out', 'pm_time_out']);

        return [
            'can_time_in'     => $canTimeIn,
            'can_time_out'    => $canTimeOut,
            'current_window'  => $window,
            'message'         => 'On-time: AM in by 8:15 AM | PM in by 1:30 PM. Scanner always open — late arrivals are recorded as Late.',
        ];
    }

    /**
     * Render the scanner page.
     */
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return view('admin.scanner', ['apiBase' => '/admin/scanner']);
        }

        if ($user->isCoordinator()) {
            return view('scanner', ['apiBase' => '/coordinator/scanner']);
        }

        if ($user->isHteAdmin()) {
            return view('scanner', ['apiBase' => '/hte/scanner']);
        }

        return view('scanner', ['apiBase' => '/scanner']);
    }

    /**
     * Validate a student ID and return profile + today's DTR.
     */
    public function validate(Request $request)
    {
        $raw = $request->input('student_id', '');
        $studentId = $this->parseStudentId($raw);
        if (!$studentId) {
            return response()->json(['error' => 'Invalid QR code'], 400);
        }

        try {
            $personal = PersonalInformation::where('student_id', $studentId)->first();
            if (!$personal) {
                return response()->json(['error' => 'Student not found', 'student_id' => $studentId], 404);
            }

            $school = SchoolInformation::where('per_id', $personal->per_id)->first();
            $ojt = OjtInfomation::where('student_id', $studentId)
                ->orderBy('ojt_start_date', 'desc')
                ->first();

            /** @var User|null $user */
            $user = Auth::user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if ($user->isSupervisor() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json([
                        'error' => "Student is assigned to {$assignedOffice}, not your office",
                    ], 403);
                }
            }

            $today = Carbon::now(self::SCANNER_TIMEZONE)->toDateString();
            $dtr = DailyTimeRecord::where('student_id', $studentId)
                ->where('date', $today)
                ->first();

            return response()->json([
                'student' => [
                    'student_id' => $studentId,
                    'name' => trim("{$personal->fname} {$personal->lname}"),
                    'course' => $school?->course ?? '',
                    'year_level' => $school?->year_level ?? '',
                    'assigned_office' => $assignedOffice,
                ],
                'dtr' => $this->formatDtr($dtr),
                'session' => $this->getCurrentSession(),
                'availability' => $this->getScannerAvailability($dtr),
            ]);
        } catch (\Exception $e) {
            Log::error('Scanner validate error', [
                'student_id' => $studentId,
                'user' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We encountered a problem processing this scan.',
            ], 500);
        }
    }

    /**
     * Record time-in for the current session.
     * Scanner is always open — Late status is applied when past the on-time cutoff.
     */
    public function timeIn(Request $request)
    {
        $raw = $request->input('student_id', '');
        $studentId = $this->parseStudentId($raw);
        if (!$studentId) {
            return response()->json(['error' => 'Invalid QR code'], 400);
        }

        try {
            $personal = PersonalInformation::where('student_id', $studentId)->first();
            if (!$personal) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $ojt = OjtInfomation::where('student_id', $studentId)
                ->orderBy('ojt_start_date', 'desc')
                ->first();

            /** @var User|null $user */
            $user = Auth::user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if ($user->isSupervisor() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json(['error' => "Student is assigned to {$assignedOffice}, not your office"], 403);
                }
            }

            $today    = Carbon::now(self::SCANNER_TIMEZONE)->toDateString();
            $now      = Carbon::now(self::SCANNER_TIMEZONE);
            $schedule = $this->getScannerSchedule($now);
            $isAm     = $now->hour < 12;

            $dtr = DailyTimeRecord::firstOrNew(['student_id' => $studentId, 'date' => $today]);
            if (!$dtr->exists && $ojt) {
                $dtr->ojt_id = $ojt->ojt_id;
            }

            if ($isAm) {
                if ($dtr->am_time_in) {
                    return response()->json(['error' => 'AM time-in already recorded'], 409);
                }

                // On-time if at or before 8:15 AM, otherwise Late
                $status = $now->lte($schedule['am_in_ontime_cutoff']) ? 'Present' : 'Late';
                $dtr->am_time_in  = $now;
                $dtr->am_status   = $status;
                $dtr->daily_status = $status;
                $dtr->save();

                return response()->json([
                    'message'      => 'AM Time In recorded' . ($status === 'Late' ? ' (Late)' : ''),
                    'status'       => $status,
                    'dtr'          => $this->formatDtr($dtr),
                    'availability' => $this->getScannerAvailability($dtr),
                ]);
            }

            // PM session
            if ($dtr->pm_time_in) {
                return response()->json(['error' => 'PM time-in already recorded'], 409);
            }

            // On-time if at or before 1:30 PM, otherwise Late
            $status = $now->lte($schedule['pm_in_ontime_cutoff']) ? 'Present' : 'Late';
            $dtr->pm_time_in  = $now;
            $dtr->pm_status   = $status;
            // Only downgrade daily_status to Late, never upgrade from an already-Late AM
            if (!$dtr->daily_status || $dtr->daily_status === 'Absent') {
                $dtr->daily_status = $status;
            } elseif ($status === 'Late' && $dtr->daily_status === 'Present') {
                $dtr->daily_status = 'Late';
            }
            $dtr->save();

            return response()->json([
                'message'      => 'PM Time In recorded' . ($status === 'Late' ? ' (Late)' : ''),
                'status'       => $status,
                'dtr'          => $this->formatDtr($dtr),
                'availability' => $this->getScannerAvailability($dtr),
            ]);
        } catch (\Exception $e) {
            Log::error('Scanner time-in error', [
                'student_id' => $studentId,
                'user'       => Auth::id(),
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not record the time-in. Please try again.',
            ], 500);
        }
    }

    /**
     * Record time-out for the current session.
     * Scanner is always open — records whenever the student scans out.
     */
    public function timeOut(Request $request)
    {
        $raw = $request->input('student_id', '');
        $studentId = $this->parseStudentId($raw);
        if (!$studentId) {
            return response()->json(['error' => 'Invalid QR code'], 400);
        }

        try {
            $personal = PersonalInformation::where('student_id', $studentId)->first();
            if (!$personal) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $ojt = OjtInfomation::where('student_id', $studentId)
                ->orderBy('ojt_start_date', 'desc')
                ->first();

            /** @var User|null $user */
            $user = Auth::user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if ($user->isSupervisor() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json(['error' => "Student is assigned to {$assignedOffice}, not your office"], 403);
                }
            }

            $today = Carbon::now(self::SCANNER_TIMEZONE)->toDateString();
            $now   = Carbon::now(self::SCANNER_TIMEZONE);
            $isAm  = $now->hour < 12;

            $dtr = DailyTimeRecord::where('student_id', $studentId)
                ->where('date', $today)
                ->first();

            if ($isAm) {
                if (!$dtr || !$dtr->am_time_in) {
                    return response()->json(['error' => 'No AM time-in recorded for this student'], 400);
                }
                if ($dtr->am_time_out) {
                    return response()->json(['error' => 'AM time-out already recorded'], 409);
                }

                $dtr->am_time_out = $now;
                $dtr->save();

                return response()->json([
                    'message'      => 'AM Time Out recorded',
                    'dtr'          => $this->formatDtr($dtr),
                    'availability' => $this->getScannerAvailability($dtr),
                ]);
            }

            // PM session
            if (!$dtr || !$dtr->pm_time_in) {
                return response()->json(['error' => 'No PM time-in recorded for this student'], 400);
            }
            if ($dtr->pm_time_out) {
                return response()->json(['error' => 'PM time-out already recorded'], 409);
            }

            $dtr->pm_time_out = $now;
            $dtr->save();

            return response()->json([
                'message'      => 'PM Time Out recorded',
                'dtr'          => $this->formatDtr($dtr),
                'availability' => $this->getScannerAvailability($dtr),
            ]);
        } catch (\Exception $e) {
            Log::error('Scanner time-out error', [
                'student_id' => $studentId,
                'user'       => Auth::id(),
                'error'      => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not record the time-out. Please try again.',
            ], 500);
        }
    }
}
