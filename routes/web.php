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

    // Student self-service routes (for OJT students)
    Route::get('/students/attendance/today', [StudentsController::class, 'attendanceTodayIndex'])->name('students.attendance.today');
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
Route::middleware(['auth', 'admin', 'prevent-back-history'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User Management
    Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    
    // School/Department Management
    Route::get('/admin/schools', [AdminController::class, 'manageSchools'])->name('admin.schools');
    
    // OJT Records Management
    Route::get('/admin/ojt-records', [AdminController::class, 'ojtRecords'])->name('admin.ojt_records');
    
    // Reports & Analytics
    Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    
    // System Logs
    Route::get('/admin/logs', [AdminController::class, 'systemLogs'])->name('admin.logs');
    
    // Settings
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    
    // Legacy routes
    Route::get('/admin/attendance/print', [AdminController::class, 'printAttendance'])->name('admin.attendance.print');
    Route::get('/admin/attendance/print/{perId}', [AdminController::class, 'printStudentReport'])->name('admin.attendance.print_student');
    Route::get('/admin/students/search', [AdminController::class, 'searchStudents'])->name('admin.students.search');
});

// Supervisor Routes
Route::middleware(['auth', 'supervisor', 'prevent-back-history'])->group(function () {
    Route::get('/supervisor/dashboard', [SupervisorController::class, 'dashboard'])->name('supervisor.dashboard');
    Route::get('/supervisor/students', [SupervisorController::class, 'students'])->name('supervisor.students');
    Route::get('/supervisor/students/{ojtId}', [SupervisorController::class, 'showStudent'])->name('supervisor.students.show');
    Route::get('/supervisor/attendance', [SupervisorController::class, 'attendance'])->name('supervisor.attendance');
    Route::get('/supervisor/attendance/{ojtId}', [SupervisorController::class, 'studentAttendance'])->name('supervisor.attendance.student');
    Route::post('/supervisor/attendance/{id}/approve', [SupervisorController::class, 'approveAttendance'])->name('supervisor.attendance.approve');
    Route::post('/supervisor/attendance/{id}/reject', [SupervisorController::class, 'rejectAttendance'])->name('supervisor.attendance.reject');
    Route::get('/supervisor/evaluations', [SupervisorController::class, 'evaluations'])->name('supervisor.evaluations');
    Route::get('/supervisor/evaluations/{ojtId}/create', [SupervisorController::class, 'createEvaluation'])->name('supervisor.evaluations.create');
    Route::post('/supervisor/evaluations/{ojtId}', [SupervisorController::class, 'storeEvaluation'])->name('supervisor.evaluations.store');
    Route::get('/supervisor/tasks', [SupervisorController::class, 'tasks'])->name('supervisor.tasks');
    Route::get('/supervisor/reports', [SupervisorController::class, 'reports'])->name('supervisor.reports');
    Route::get('/supervisor/reports/{ojtId}', [SupervisorController::class, 'generateReport'])->name('supervisor.reports.detail');
});

// Coordinator Routes
Route::middleware(['auth', 'coordinator', 'prevent-back-history'])->group(function () {
    Route::get('/coordinator/dashboard', [CoordinatorController::class, 'dashboard'])->name('coordinator.dashboard');
    Route::get('/coordinator/assignments', [CoordinatorController::class, 'assignments'])->name('coordinator.assignments');
    Route::post('/coordinator/assignments', [CoordinatorController::class, 'assignStudent'])->name('coordinator.assignments.store');
    Route::get('/coordinator/attendance', [CoordinatorController::class, 'attendanceRecords'])->name('coordinator.attendance');
    Route::get('/coordinator/companies', [CoordinatorController::class, 'companies'])->name('coordinator.companies');
    Route::get('/coordinator/reports', [CoordinatorController::class, 'reports'])->name('coordinator.reports');
    Route::get('/coordinator/announcements', [CoordinatorController::class, 'announcements'])->name('coordinator.announcements');
});

// Student Management Routes (Super Admin & Supervisor only)
Route::middleware(['auth', 'student-manager', 'prevent-back-history'])->group(function () {
    // Student Management
    Route::get('/students/personal', [StudentsController::class, 'personalIndex'])->name('students.personal.index');
    Route::get('/students/personal/create', [StudentsController::class, 'personalCreate'])->name('students.personal.create');
    Route::post('/students/personal', [StudentsController::class, 'personalStore'])->name('students.personal.store');
    Route::get('/students/school', [StudentsController::class, 'schoolIndex'])->name('students.school.index');
    Route::get('/students/ojt', [StudentsController::class, 'ojtIndex'])->name('students.ojt.index');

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
});
require __DIR__.'/auth.php';
