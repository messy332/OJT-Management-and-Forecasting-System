<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;
use App\Models\Office;

class ArchiveController extends Controller
{
    /**
     * Show all archived records grouped by type.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'students');

        $data = match ($type) {
            'students'   => $this->archivedStudents($request),
            'users'      => $this->archivedUsers($request),
            'attendance' => $this->archivedAttendance($request),
            'tasks'      => $this->archivedTasks($request),
            'offices'    => $this->archivedOffices($request),
            default      => $this->archivedStudents($request),
        };

        $counts = [
            'students'   => PersonalInformation::onlyTrashed()->count(),
            'users'      => User::onlyTrashed()->count(),
            'attendance' => DailyTimeRecord::onlyTrashed()->count(),
            'tasks'      => Task::onlyTrashed()->count(),
            'offices'    => Office::onlyTrashed()->count(),
        ];

        return view('admin.archive', compact('data', 'type', 'counts'));
    }

    private function archivedStudents(Request $request)
    {
        return PersonalInformation::onlyTrashed()
            ->with(['schoolInformation' => fn($q) => $q->withTrashed()])
            ->when($request->search, fn($q, $s) =>
                $q->where(fn($w) => $w->where('fname', 'like', "%$s%")
                    ->orWhere('lname', 'like', "%$s%")
                    ->orWhere('student_id', 'like', "%$s%"))
            )
            ->orderByDesc('deleted_at')
            ->paginate(20)
            ->appends($request->query());
    }

    private function archivedUsers(Request $request)
    {
        return User::onlyTrashed()
            ->with('role')
            ->when($request->search, fn($q, $s) =>
                $q->where(fn($w) => $w->where('name', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%"))
            )
            ->orderByDesc('deleted_at')
            ->paginate(20)
            ->appends($request->query());
    }

    private function archivedAttendance(Request $request)
    {
        return DailyTimeRecord::onlyTrashed()
            ->when($request->search, fn($q, $s) =>
                $q->where('student_id', 'like', "%$s%")
            )
            ->orderByDesc('deleted_at')
            ->paginate(20)
            ->appends($request->query());
    }

    private function archivedTasks(Request $request)
    {
        return Task::onlyTrashed()
            ->when($request->search, fn($q, $s) =>
                $q->where(fn($w) => $w->where('title', 'like', "%$s%")
                    ->orWhere('student_id', 'like', "%$s%"))
            )
            ->orderByDesc('deleted_at')
            ->paginate(20)
            ->appends($request->query());
    }

    private function archivedOffices(Request $request)
    {
        return Office::onlyTrashed()
            ->when($request->search, fn($q, $s) =>
                $q->where('name', 'like', "%$s%")
            )
            ->orderByDesc('deleted_at')
            ->paginate(20)
            ->appends($request->query());
    }

    /**
     * Restore a single archived record.
     */
    public function restore(Request $request, string $type, int $id)
    {
        match ($type) {
            'students' => $this->restoreStudent($id),
            'users'    => User::withTrashed()->findOrFail($id)->restore(),
            'attendance' => DailyTimeRecord::withTrashed()->findOrFail($id)->restore(),
            'tasks'    => Task::withTrashed()->findOrFail($id)->restore(),
            'offices'  => Office::withTrashed()->findOrFail($id)->restore(),
            default    => abort(404),
        };

        return redirect()->route('admin.archive', ['type' => $type])
            ->with('success', ucfirst($type) . ' record restored successfully.');
    }

    private function restoreStudent(int $id): void
    {
        $personal = PersonalInformation::withTrashed()->findOrFail($id);
        $personal->restore();

        // Restore cascaded school and OJT records
        SchoolInformation::withTrashed()->where('per_id', $personal->per_id)->restore();
        OjtInfomation::withTrashed()->where('student_id', $personal->student_id)->restore();

        // Restore associated user account if it was soft-deleted at the same time
        if ($personal->email) {
            User::withTrashed()
                ->where('email', $personal->email)
                ->whereNotNull('deleted_at')
                ->restore();
        }
    }

    /**
     * Permanently delete a single archived record (admin only).
     */
    public function forceDelete(string $type, int $id)
    {
        match ($type) {
            'students'   => PersonalInformation::withTrashed()->findOrFail($id)->forceDelete(),
            'users'      => User::withTrashed()->findOrFail($id)->forceDelete(),
            'attendance' => DailyTimeRecord::withTrashed()->findOrFail($id)->forceDelete(),
            'tasks'      => Task::withTrashed()->findOrFail($id)->forceDelete(),
            'offices'    => Office::withTrashed()->findOrFail($id)->forceDelete(),
            default      => abort(404),
        };

        return redirect()->route('admin.archive', ['type' => $type])
            ->with('success', 'Record permanently deleted.');
    }
}
