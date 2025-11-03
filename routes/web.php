<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\CoordinatorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [WelcomeController::class, 'index']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Password change routes (excluded from password check middleware)
    Route::get('/password/change', [ProfileController::class, 'showPasswordChangeForm'])->name('password.change');
    Route::post('/password/update', [ProfileController::class, 'updatePassword'])->name('password.update');

    // Student profile and password management (excluded from password check middleware)
    Route::get('/students/profile', [StudentsController::class, 'showProfile'])->name('students.profile');
    Route::put('/students/profile', [StudentsController::class, 'updateProfile'])->name('students.profile.update');
    Route::post('/students/password/change', [StudentsController::class, 'changePassword'])->name('students.password.change');
});

// Routes that require password change check
Route::middleware(['auth', 'prevent-back-history', 'check-password-change'])->group(function () {
    // Student self-service routes (for OJT students)
    Route::get('/student/dashboard', [StudentsController::class, 'studentDashboard'])->name('student.dashboard');
    Route::get('/student/tasks', [StudentsController::class, 'studentTasks'])->name('student.tasks');
    Route::post('/student/tasks/{taskId}/update', [StudentsController::class, 'updateStudentTask'])->name('student.tasks.update');
    Route::get('/students/attendance/{perId}', [StudentsController::class, 'attendanceByStudent'])->name('students.attendance.student');
    Route::post('/students/{perId}/attendance', [StudentsController::class, 'storeAttendance'])->name('students.attendance.store');

    // Help & Support
    Route::get('/help', function () {
        return view('help');
    })->name('help');

    // Reports (Phase 1)
    Route::get('/reports/profile/{perId}', [\App\Http\Controllers\ReportController::class, 'profile'])->name('reports.profile');
    Route::get('/reports/ojt/{perId}', [\App\Http\Controllers\ReportController::class, 'ojt'])->name('reports.ojt');
    Route::get('/reports/overview/{perId}', [\App\Http\Controllers\ReportController::class, 'overview'])->name('reports.overview');
});
// Super Admin Routes
Route::middleware(['auth', 'admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User Management
    Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::get('/admin/users/{user}', [AdminController::class, 'viewUser'])->name('admin.users.view');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    // Students Management - Redirect to students.personal
    Route::get('/admin/students', function() {
        return redirect()->route('students.personal.index');
    })->name('admin.students');
    Route::get('/admin/students/{student}', [AdminController::class, 'viewStudent'])->name('admin.students.view');
    Route::post('/admin/students/{student}/approve-ojt', [AdminController::class, 'approveStudentForOJT'])->name('admin.students.approve.ojt');
    Route::get('/admin/students/{student}/attendance', [AdminController::class, 'studentAttendance'])->name('admin.students.attendance');
    Route::get('/admin/students/{student}/reports', [AdminController::class, 'studentReports'])->name('admin.students.reports');
    Route::get('/admin/students/{student}/evaluations', [AdminController::class, 'studentEvaluations'])->name('admin.students.evaluations');
    
    // Role Hierarchy Management
    Route::get('/admin/roles', function() {
        return view('admin.role_hierarchy');
    })->name('admin.roles');
    
    // System Validation
    Route::get('/admin/system/validate', [App\Http\Controllers\SystemValidatorController::class, 'validateSystem'])->name('admin.system.validate');
    Route::post('/admin/system/autofix', [App\Http\Controllers\SystemValidatorController::class, 'autoFix'])->name('admin.system.autofix');
    
    // Offices Management
    Route::get('/admin/offices', [AdminController::class, 'manageOffices'])->name('admin.offices');
    Route::post('/admin/offices', [AdminController::class, 'createOffice'])->name('admin.offices.create');
    Route::get('/admin/offices/{office}', [AdminController::class, 'showOffice'])->name('admin.offices.show');
    Route::get('/admin/offices/{office}/edit', [AdminController::class, 'editOffice'])->name('admin.offices.edit');
    Route::put('/admin/offices/{office}', [AdminController::class, 'updateOffice'])->name('admin.offices.update');
    Route::delete('/admin/offices/{office}', [AdminController::class, 'deleteOffice'])->name('admin.offices.delete');
    
    // Attendance Records
    Route::get('/admin/attendance', [AdminController::class, 'attendanceRecords'])->name('admin.attendance');
    Route::get('/admin/attendance/export', [AdminController::class, 'exportAttendance'])->name('admin.attendance.export');
    Route::patch('/admin/attendance/{attendance}/verify', [AdminController::class, 'verifyAttendance'])->name('admin.attendance.verify');
    Route::get('/admin/dtr/{dtr}/edit', [AdminController::class, 'editDTR'])->name('admin.dtr.edit');
    Route::put('/admin/dtr/{dtr}', [AdminController::class, 'updateDTR'])->name('admin.dtr.update');
    
    // Evaluations & Reports
    Route::get('/admin/evaluations', [AdminController::class, 'evaluationsReports'])->name('admin.evaluations');
    Route::get('/admin/evaluations/templates', [AdminController::class, 'evaluationTemplates'])->name('admin.evaluations.templates');
    Route::post('/admin/evaluations/templates', [AdminController::class, 'createEvaluationTemplate'])->name('admin.evaluations.templates.create');
    Route::get('/admin/evaluations/consolidated', [AdminController::class, 'consolidatedEvaluations'])->name('admin.evaluations.consolidated');
    Route::patch('/admin/evaluations/{evaluation}/approve', [AdminController::class, 'approveEvaluation'])->name('admin.evaluations.approve');
    
    // Announcements
    Route::get('/admin/announcements', [AdminController::class, 'manageAnnouncements'])->name('admin.announcements');
    Route::post('/admin/announcements', [AdminController::class, 'createAnnouncement'])->name('admin.announcements.create');
    Route::put('/admin/announcements/{announcement}', [AdminController::class, 'updateAnnouncement'])->name('admin.announcements.update');
    Route::delete('/admin/announcements/{announcement}', [AdminController::class, 'deleteAnnouncement'])->name('admin.announcements.delete');
    
    // OJT Records (Legacy route - redirects to students management)
    Route::get('/admin/ojt-records', [AdminController::class, 'ojtRecords'])->name('admin.ojt_records');
    

    
    // Admin Override System
    Route::post('/admin/override-action', [AdminController::class, 'overrideAction'])->name('admin.override');
    Route::get('/admin/override-history', [AdminController::class, 'overrideHistory'])->name('admin.override.history');
    
    // Settings
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    
    // Legacy routes
    Route::get('/admin/students/search', [AdminController::class, 'searchStudents'])->name('admin.students.search');
});

// Supervisor Routes (Super Admin can also access)
Route::middleware(['auth', 'supervisor-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/supervisor/dashboard', [SupervisorController::class, 'dashboard'])->name('supervisor.dashboard');
    Route::get('/supervisor/students', [SupervisorController::class, 'students'])->name('supervisor.students');
    Route::get('/supervisor/students/{ojtId}', [SupervisorController::class, 'showStudent'])->name('supervisor.students.show');
    Route::get('/supervisor/students/{ojtId}/attendance', [SupervisorController::class, 'studentAttendance'])->name('supervisor.students.attendance');

    // Redirect supervisor attendance to admin attendance (better structure)
    Route::get('/supervisor/attendance', function() {
        return redirect()->route('admin.attendance');
    })->name('supervisor.attendance');
    Route::get('/supervisor/attendance/{ojtId}', [SupervisorController::class, 'studentAttendance'])->name('supervisor.attendance.student');
    Route::get('/supervisor/evaluations', [SupervisorController::class, 'evaluations'])->name('supervisor.evaluations');
    Route::get('/supervisor/evaluations/{ojtId}/create', [SupervisorController::class, 'createEvaluation'])->name('supervisor.evaluations.create');
    Route::post('/supervisor/evaluations/{ojtId}', [SupervisorController::class, 'storeEvaluation'])->name('supervisor.evaluations.store');
    Route::get('/supervisor/tasks', [SupervisorController::class, 'tasks'])->name('supervisor.tasks');
    Route::get('/supervisor/tasks/create', [SupervisorController::class, 'createTask'])->name('supervisor.tasks.create');
    Route::post('/supervisor/tasks', [SupervisorController::class, 'storeTask'])->name('supervisor.tasks.store');
    Route::get('/supervisor/tasks/{taskId}', [SupervisorController::class, 'showTask'])->name('supervisor.tasks.show');
    Route::get('/supervisor/tasks/{taskId}/edit', [SupervisorController::class, 'editTask'])->name('supervisor.tasks.edit');
    Route::put('/supervisor/tasks/{taskId}', [SupervisorController::class, 'updateTask'])->name('supervisor.tasks.update');
    Route::delete('/supervisor/tasks/{taskId}', [SupervisorController::class, 'deleteTask'])->name('supervisor.tasks.delete');
    Route::post('/supervisor/tasks/{taskId}/status', [SupervisorController::class, 'updateTaskStatus'])->name('supervisor.tasks.status');
    Route::get('/supervisor/reports', [SupervisorController::class, 'reports'])->name('supervisor.reports');
    Route::get('/supervisor/reports/{ojtId}', [SupervisorController::class, 'generateReport'])->name('supervisor.reports.detail');
    Route::get('/supervisor/charges', [SupervisorController::class, 'charges'])->name('supervisor.charges');
});

// Coordinator Routes (Super Admin can also access)
Route::middleware(['auth', 'coordinator-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/coordinator/dashboard', [CoordinatorController::class, 'dashboard'])->name('coordinator.dashboard');
    Route::get('/coordinator/assignments', [CoordinatorController::class, 'assignments'])->name('coordinator.assignments');
    Route::post('/coordinator/assignments', [CoordinatorController::class, 'assignStudent'])->name('coordinator.assignments.store');
    Route::get('/coordinator/attendance', [CoordinatorController::class, 'attendanceRecords'])->name('coordinator.attendance');
    Route::get('/coordinator/companies', [CoordinatorController::class, 'companies'])->name('coordinator.companies');
    Route::get('/coordinator/reports', [CoordinatorController::class, 'reports'])->name('coordinator.reports');
    Route::get('/coordinator/announcements', [CoordinatorController::class, 'announcements'])->name('coordinator.announcements');
});

// Student Management Routes (Super Admin & Supervisor only)
Route::middleware(['auth', 'student-manager', 'prevent-back-history', 'check-password-change'])->group(function () {
    // Student Management
    Route::get('/students/personal', [StudentsController::class, 'personalIndex'])->name('students.personal.index');

    Route::post('/students/personal', [StudentsController::class, 'personalStore'])->name('students.personal.store');
    Route::get('/students/school', [StudentsController::class, 'schoolIndex'])->name('students.school.index');
    Route::get('/students/ojt', [StudentsController::class, 'ojtIndex'])->name('students.ojt.index');
    Route::patch('/students/ojt/{ojtId}/status', [StudentsController::class, 'updateOJTStatus'])->name('students.ojt.status.update');
    Route::get('/students/ojt/{ojtId}/suggested-status', [StudentsController::class, 'getSuggestedOJTStatus'])->name('students.ojt.suggested.status');

    // Students: Add OJT
    Route::get('/students/{perId}/ojt/create', [StudentsController::class, 'createOjt'])->name('students.ojt.create');
    Route::post('/students/{perId}/ojt', [StudentsController::class, 'storeOjt'])->name('students.ojt.store');

    // Students: Edit personal info
    Route::get('/students/{perId}/edit', [StudentsController::class, 'edit'])->name('students.edit');
    Route::put('/students/{perId}', [StudentsController::class, 'update'])->name('students.update');

    // Students: Delete
    Route::delete('/students/{perId}', [StudentsController::class, 'destroy'])->name('students.destroy');
    Route::delete('/students/school/{schoolId}', [StudentsController::class, 'destroySchool'])->name('students.school.destroy');
    Route::delete('/students/ojt/{ojtId}', [StudentsController::class, 'destroyOjt'])->name('students.ojt.destroy');

    // Daily Time Record (DTR) Routes
    Route::get('/students/{perId}/dtr', [StudentsController::class, 'dtrIndex'])->name('students.dtr.index');
    Route::post('/students/{perId}/dtr/record', [StudentsController::class, 'dtrRecord'])->name('students.dtr.record');
    Route::post('/students/{perId}/dtr/manual', [StudentsController::class, 'dtrManual'])->name('students.dtr.manual');
    Route::get('/students/{perId}/dtr/print', [StudentsController::class, 'dtrPrint'])->name('students.dtr.print');
});
require __DIR__.'/auth.php';
