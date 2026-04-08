<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            'am_in_start' => Carbon::parse($base . ' 07:00:00', self::SCANNER_TIMEZONE),
            'am_in_end' => Carbon::parse($base . ' 08:15:00', self::SCANNER_TIMEZONE),
            'am_out_start' => Carbon::parse($base . ' 12:00:00', self::SCANNER_TIMEZONE),
            'am_out_end' => Carbon::parse($base . ' 13:00:00', self::SCANNER_TIMEZONE),
            'pm_in_start' => Carbon::parse($base . ' 13:00:00', self::SCANNER_TIMEZONE),
            'pm_in_end' => Carbon::parse($base . ' 13:30:00', self::SCANNER_TIMEZONE),
            'pm_out_start' => Carbon::parse($base . ' 17:00:00', self::SCANNER_TIMEZONE),
            'pm_out_end' => Carbon::parse($base . ' 20:00:00', self::SCANNER_TIMEZONE),
        ];
    }

    /**
     * Get current session: AM or PM while scanner windows are active.
     */
    private function getCurrentSession(): ?string
    {
        $now = Carbon::now(self::SCANNER_TIMEZONE);
        $schedule = $this->getScannerSchedule($now);

        if ($now->betweenIncluded($schedule['am_in_start'], $schedule['am_out_end'])) {
            return 'AM';
        }

        if ($now->betweenIncluded($schedule['pm_in_start'], $schedule['pm_out_end'])) {
            return 'PM';
        }

        return null;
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
     */
    private function getScannerAvailability(?DailyTimeRecord $dtr = null): array
    {
        $now = Carbon::now(self::SCANNER_TIMEZONE);
        $schedule = $this->getScannerSchedule($now);

        $canAmTimeIn = !$dtr?->am_time_in && $now->betweenIncluded($schedule['am_in_start'], $schedule['am_in_end']);
        $canAmTimeOut = (bool) $dtr?->am_time_in && !$dtr?->am_time_out && $now->betweenIncluded($schedule['am_out_start'], $schedule['am_out_end']);
        $canPmTimeIn = !$dtr?->pm_time_in && $now->betweenIncluded($schedule['pm_in_start'], $schedule['pm_in_end']);
        $canPmTimeOut = (bool) $dtr?->pm_time_in && !$dtr?->pm_time_out && $now->betweenIncluded($schedule['pm_out_start'], $schedule['pm_out_end']);

        $window = null;
        if ($canAmTimeIn) {
            $window = 'am_time_in';
        } elseif ($canAmTimeOut) {
            $window = 'am_time_out';
        } elseif ($canPmTimeIn) {
            $window = 'pm_time_in';
        } elseif ($canPmTimeOut) {
            $window = 'pm_time_out';
        }

        return [
            'can_time_in' => $canAmTimeIn || $canPmTimeIn,
            'can_time_out' => $canAmTimeOut || $canPmTimeOut,
            'current_window' => $window,
            'message' => 'Morning time-in: 7:00 AM-8:15 AM | Morning time-out: 12:00 PM-1:00 PM | Afternoon time-in: 1:00 PM-1:30 PM | Afternoon time-out: 5:00 PM-8:00 PM',
        ];
    }

    /**
     * Render the scanner page.
     */
    public function index()
    {
        $user = auth()->user();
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

            $user = auth()->user();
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
                'user' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Database error'], 500);
        }
    }

    /**
     * Record time-in for the current session.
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

            $user = auth()->user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if ($user->isSupervisor() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json(['error' => "Student is assigned to {$assignedOffice}, not your office"], 403);
                }
            }

            $today = Carbon::now(self::SCANNER_TIMEZONE)->toDateString();
            $now = Carbon::now(self::SCANNER_TIMEZONE);
            $schedule = $this->getScannerSchedule($now);

            $dtr = DailyTimeRecord::firstOrNew(['student_id' => $studentId, 'date' => $today]);
            if (!$dtr->exists && $ojt) {
                $dtr->ojt_id = $ojt->ojt_id;
            }

            if ($now->betweenIncluded($schedule['am_in_start'], $schedule['am_in_end'])) {
                if ($dtr->am_time_in) {
                    return response()->json(['error' => 'AM session time-in already recorded'], 409);
                }

                $dtr->am_time_in = $now;
                $dtr->save();

                return response()->json([
                    'message' => 'AM Time In recorded',
                    'dtr' => $this->formatDtr($dtr),
                    'availability' => $this->getScannerAvailability($dtr),
                ]);
            }

            if ($now->betweenIncluded($schedule['pm_in_start'], $schedule['pm_in_end'])) {
                if ($dtr->pm_time_in) {
                    return response()->json(['error' => 'PM session time-in already recorded'], 409);
                }

                $dtr->pm_time_in = $now;
                $dtr->save();

                return response()->json([
                    'message' => 'PM Time In recorded',
                    'dtr' => $this->formatDtr($dtr),
                    'availability' => $this->getScannerAvailability($dtr),
                ]);
            }

            return response()->json([
                'error' => 'Time In is only allowed from 7:00 AM-8:15 AM and 1:00 PM-1:30 PM',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Scanner time-in error', [
                'student_id' => $studentId,
                'user' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Database error'], 500);
        }
    }

    /**
     * Record time-out for the current session.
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

            $user = auth()->user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if ($user->isSupervisor() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json(['error' => "Student is assigned to {$assignedOffice}, not your office"], 403);
                }
            }

            $today = Carbon::now(self::SCANNER_TIMEZONE)->toDateString();
            $now = Carbon::now(self::SCANNER_TIMEZONE);
            $schedule = $this->getScannerSchedule($now);

            $dtr = DailyTimeRecord::where('student_id', $studentId)
                ->where('date', $today)
                ->first();

            if ($now->betweenIncluded($schedule['am_out_start'], $schedule['am_out_end'])) {
                if (!$dtr || !$dtr->am_time_in) {
                    return response()->json(['error' => 'No AM time-in recorded for this student'], 400);
                }
                if ($dtr->am_time_out) {
                    return response()->json(['error' => 'AM session complete'], 409);
                }

                $dtr->am_time_out = $now;
                $dtr->save();

                return response()->json([
                    'message' => 'AM Time Out recorded',
                    'dtr' => $this->formatDtr($dtr),
                    'availability' => $this->getScannerAvailability($dtr),
                ]);
            }

            if ($now->betweenIncluded($schedule['pm_out_start'], $schedule['pm_out_end'])) {
                if (!$dtr || !$dtr->pm_time_in) {
                    return response()->json(['error' => 'No PM time-in recorded for this student'], 400);
                }
                if ($dtr->pm_time_out) {
                    return response()->json(['error' => 'PM session complete'], 409);
                }

                $dtr->pm_time_out = $now;
                $dtr->save();

                return response()->json([
                    'message' => 'PM Time Out recorded',
                    'dtr' => $this->formatDtr($dtr),
                    'availability' => $this->getScannerAvailability($dtr),
                ]);
            }

            return response()->json([
                'error' => 'Time Out is only allowed from 12:00 PM-1:00 PM and 5:00 PM-8:00 PM',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Scanner time-out error', [
                'student_id' => $studentId,
                'user' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Database error'], 500);
        }
    }
}
