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
    /**
     * Parse a raw QR string into a student identifier.
     */
    private function parseStudentId(string $raw): ?string
    {
        $trimmed = trim($raw);
        if (preg_match('/^[A-Za-z0-9_-]+$/', $trimmed)) return $trimmed;
        $decoded = json_decode($trimmed, true);
        if (is_array($decoded)) {
            return $decoded['student_id'] ?? $decoded['id'] ?? $decoded['studentId'] ?? null;
        }
        return null;
    }

    /**
     * Get current PST session: 'AM', 'PM', or null if outside hours.
     */
    private function getCurrentSession(): ?string
    {
        $hour = (int) Carbon::now('Asia/Manila')->format('G');
        if ($hour >= 7 && $hour < 13)  return 'AM';
        if ($hour >= 13 && $hour < 19) return 'PM';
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
        $fmt = fn($val) => $val ? Carbon::parse($val)->setTimezone('Asia/Manila')->format('g:i A') : '—';
        return [
            'am_time_in'  => $fmt($dtr?->am_time_in),
            'am_time_out' => $fmt($dtr?->am_time_out),
            'pm_time_in'  => $fmt($dtr?->pm_time_in),
            'pm_time_out' => $fmt($dtr?->pm_time_out),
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
            $ojt    = OjtInfomation::where('student_id', $studentId)
                          ->orderBy('ojt_start_date', 'desc')->first();

            $user             = auth()->user();
            $assignedOffice   = $ojt?->assigned_office ?? '';

            if (!$user->isSuperAdmin() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json([
                        'error' => "Student is assigned to {$assignedOffice}, not your office"
                    ], 403);
                }
            }

            $today = Carbon::now('Asia/Manila')->toDateString();
            $dtr   = DailyTimeRecord::where('student_id', $studentId)->where('date', $today)->first();

            return response()->json([
                'student' => [
                    'student_id'      => $studentId,
                    'name'            => trim("{$personal->fname} {$personal->lname}"),
                    'course'          => $school?->course ?? '',
                    'year_level'      => $school?->year_level ?? '',
                    'assigned_office' => $assignedOffice,
                ],
                'dtr'     => $this->formatDtr($dtr),
                'session' => $this->getCurrentSession(),
            ]);
        } catch (\Exception $e) {
            Log::error('Scanner validate error', ['student_id' => $studentId, 'user' => auth()->id(), 'error' => $e->getMessage()]);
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

        $session = $this->getCurrentSession();
        if (!$session) {
            return response()->json(['error' => 'Outside working hours (7AM–1PM, 1PM–7PM)'], 400);
        }

        try {
            $personal = PersonalInformation::where('student_id', $studentId)->first();
            if (!$personal) return response()->json(['error' => 'Student not found'], 404);

            $ojt = OjtInfomation::where('student_id', $studentId)->orderBy('ojt_start_date', 'desc')->first();
            $user           = auth()->user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if (!$user->isSuperAdmin() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json(['error' => "Student is assigned to {$assignedOffice}, not your office"], 403);
                }
            }

            $today = Carbon::now('Asia/Manila')->toDateString();
            $now   = Carbon::now('Asia/Manila');
            $field = $session === 'AM' ? 'am_time_in' : 'pm_time_in';

            $dtr = DailyTimeRecord::firstOrNew(['student_id' => $studentId, 'date' => $today]);
            if (!$dtr->exists && $ojt) {
                $dtr->ojt_id = $ojt->ojt_id;
            }

            if ($dtr->$field) {
                return response()->json(['error' => "{$session} session time-in already recorded"], 409);
            }

            $dtr->$field = $now;
            $dtr->save();

            return response()->json([
                'message' => "{$session} Time In recorded",
                'dtr'     => $this->formatDtr($dtr),
            ]);
        } catch (\Exception $e) {
            Log::error('Scanner time-in error', ['student_id' => $studentId, 'user' => auth()->id(), 'error' => $e->getMessage()]);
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

        $session = $this->getCurrentSession();
        if (!$session) {
            return response()->json(['error' => 'Outside working hours (7AM–1PM, 1PM–7PM)'], 400);
        }

        try {
            $personal = PersonalInformation::where('student_id', $studentId)->first();
            if (!$personal) return response()->json(['error' => 'Student not found'], 404);

            $ojt = OjtInfomation::where('student_id', $studentId)->orderBy('ojt_start_date', 'desc')->first();
            $user           = auth()->user();
            $assignedOffice = $ojt?->assigned_office ?? '';

            if (!$user->isSuperAdmin() && $assignedOffice) {
                $supervisorOffice = $this->getSupervisorOffice($user);
                if (strtolower($assignedOffice) !== strtolower($supervisorOffice)) {
                    return response()->json(['error' => "Student is assigned to {$assignedOffice}, not your office"], 403);
                }
            }

            $today   = Carbon::now('Asia/Manila')->toDateString();
            $now     = Carbon::now('Asia/Manila');
            $inField  = $session === 'AM' ? 'am_time_in'  : 'pm_time_in';
            $outField = $session === 'AM' ? 'am_time_out' : 'pm_time_out';

            $dtr = DailyTimeRecord::where('student_id', $studentId)->where('date', $today)->first();

            if (!$dtr || !$dtr->$inField) {
                return response()->json(['error' => 'No time-in recorded for this session'], 400);
            }
            if ($dtr->$outField) {
                return response()->json(['error' => "{$session} session complete"], 409);
            }

            $dtr->$outField = $now;
            $dtr->save();

            return response()->json([
                'message' => "{$session} Time Out recorded",
                'dtr'     => $this->formatDtr($dtr),
            ]);
        } catch (\Exception $e) {
            Log::error('Scanner time-out error', ['student_id' => $studentId, 'user' => auth()->id(), 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Database error'], 500);
        }
    }
}
