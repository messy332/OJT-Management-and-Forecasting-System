<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\AnnouncementController;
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
    Route::get('/students/password/change', function() {
        return redirect()->route('students.profile')->with('info', 'Please use the form below to change your password.');
    });
    Route::post('/students/password/change', [StudentsController::class, 'changePassword'])->name('students.password.change');
});

// Routes that require password change check
Route::middleware(['auth', 'prevent-back-history', 'check-password-change'])->group(function () {
    // OJT Student self-service routes
    Route::get('/ojt/dashboard', [StudentsController::class, 'studentDashboard'])->name('ojt.dashboard');
    
    // OJT Student Attendance Management
    Route::get('/ojt/attendance', [StudentsController::class, 'studentAttendance'])->name('ojt.attendance');
    Route::get('/ojt/attendance/print', [StudentsController::class, 'studentDtrPrint'])->name('ojt.attendance.print');
    
    // OJT Student Task Management
    Route::get('/ojt/tasks', [StudentsController::class, 'studentTasks'])->name('ojt.tasks');
    Route::post('/ojt/tasks/{taskId}/update', [StudentsController::class, 'updateStudentTask'])->name('ojt.tasks.update');
    Route::post('/ojt/tasks/{taskId}/complete', [StudentsController::class, 'completeTask'])->name('ojt.tasks.complete');
    
    // OJT Student Evaluation (View Only)
    Route::get('/ojt/evaluation', [StudentsController::class, 'studentEvaluation'])->name('ojt.evaluation');
    
    // System Announcements (All authenticated users)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])->name('announcements.show');
    
    // Announcement Management (Admin, Coordinator, Supervisor only)
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::post('/announcements/{id}/archive', [AnnouncementController::class, 'archive'])->name('announcements.archive');
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    
    // Legacy routes (keeping for backward compatibility)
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
    

    
    // Offices Management
    Route::get('/admin/offices', [AdminController::class, 'manageOffices'])->name('admin.offices');
    Route::post('/admin/offices', [AdminController::class, 'createOffice'])->name('admin.offices.create');
    Route::get('/admin/offices/{office}', [AdminController::class, 'showOffice'])->name('admin.offices.show');
    Route::get('/admin/offices/{office}/edit', [AdminController::class, 'editOffice'])->name('admin.offices.edit');
    Route::put('/admin/offices/{office}', [AdminController::class, 'updateOffice'])->name('admin.offices.update');
    Route::delete('/admin/offices/{office}', [AdminController::class, 'deleteOffice'])->name('admin.offices.delete');
    
    // Attendance Records - Admin sees ALL attendance from all supervisors/coordinators
    Route::get('/admin/attendance', [AdminController::class, 'attendanceRecords'])->name('admin.attendance');
    Route::get('/admin/attendance/student/{studentId}/view', [AdminController::class, 'viewStudentAttendance'])->name('admin.student.attendance.view');
    
    // Coordinator Management - Admin manages all coordinator functionality
    Route::get('/admin/coordinators', [AdminController::class, 'manageCoordinators'])->name('admin.coordinators.index');
    Route::get('/admin/coordinators/create', [AdminController::class, 'createCoordinator'])->name('admin.coordinators.create');
    Route::post('/admin/coordinators', [AdminController::class, 'storeCoordinator'])->name('admin.coordinators.store');
    Route::get('/admin/coordinators/{coordinatorId}', [AdminController::class, 'showCoordinator'])->name('admin.coordinators.show');
    Route::get('/admin/coordinators/{coordinatorId}/edit', [AdminController::class, 'editCoordinator'])->name('admin.coordinators.edit');
    Route::put('/admin/coordinators/{coordinatorId}', [AdminController::class, 'updateCoordinator'])->name('admin.coordinators.update');
    
    // Coordinator Student Management (Admin Override)
    Route::get('/admin/coordinators/{coordinatorId}/students', [AdminController::class, 'coordinatorStudents'])->name('admin.coordinators.students');
    Route::post('/admin/coordinators/assign-students', [AdminController::class, 'assignStudentsToCoordinator'])->name('admin.coordinators.assign-students');
    
    // Coordinator Attendance Management (Admin Override)
    Route::get('/admin/coordinators/{coordinatorId}/attendance', [AdminController::class, 'coordinatorAttendance'])->name('admin.coordinators.attendance');
    
    // Coordinator Leave Requests Management (Admin Override)
    Route::get('/admin/coordinators/{coordinatorId}/leave-requests', [AdminController::class, 'coordinatorLeaveRequests'])->name('admin.coordinators.leave-requests');
    Route::post('/admin/coordinators/{coordinatorId}/leave-requests/{recordId}/process', [AdminController::class, 'processCoordinatorLeaveRequest'])->name('admin.coordinators.leave-requests.process');
    
    // Coordinator Reports (Admin View)
    Route::get('/admin/coordinators/{coordinatorId}/reports', [AdminController::class, 'coordinatorReports'])->name('admin.coordinators.reports');
    Route::get('/admin/attendance/export', [AdminController::class, 'exportAttendance'])->name('admin.attendance.export');
    Route::patch('/admin/attendance/{attendance}/verify', [AdminController::class, 'verifyAttendance'])->name('admin.attendance.verify');
    Route::post('/admin/attendance/manual/store', [AdminController::class, 'storeManualAttendance'])->name('admin.attendance.manual.store');
    Route::get('/admin/dtr/{dtr}/edit', [AdminController::class, 'editDTR'])->name('admin.dtr.edit');
    Route::put('/admin/dtr/{dtr}', [AdminController::class, 'updateDTR'])->name('admin.dtr.update');
    Route::delete('/admin/dtr/{dtr}', [AdminController::class, 'deleteDTR'])->name('admin.dtr.delete');
    
    // Tasks Management - Admin sees ALL tasks from all supervisors
    Route::get('/admin/tasks', [AdminController::class, 'allTasks'])->name('admin.tasks');
    Route::get('/admin/tasks/student/{studentId}/view', [AdminController::class, 'viewStudentTasksPage'])->name('admin.tasks.view');
    Route::get('/admin/tasks/student/{studentId}/add', [AdminController::class, 'addStudentTask'])->name('admin.tasks.add');
    Route::post('/admin/tasks/student/{studentId}/store', [AdminController::class, 'storeStudentTask'])->name('admin.tasks.store');
    Route::delete('/admin/tasks/student/{studentId}/delete-all', [AdminController::class, 'deleteAllStudentTasks'])->name('admin.tasks.deleteAll');
    Route::get('/admin/tasks/task/{taskId}/edit', [AdminController::class, 'editStudentTask'])->name('admin.tasks.edit');
    Route::put('/admin/tasks/task/{taskId}/update', [AdminController::class, 'updateStudentTask'])->name('admin.tasks.update');
    Route::delete('/admin/tasks/task/{taskId}/delete', [AdminController::class, 'deleteStudentTask'])->name('admin.tasks.delete');
    
    // Evaluations Management - Admin sees ALL evaluations from all supervisors
    Route::get('/admin/evaluations', [AdminController::class, 'allEvaluations'])->name('admin.evaluations');
    Route::get('/admin/evaluation/view/{studentId}', [\App\Http\Controllers\EvaluationController::class, 'viewEvaluation'])->name('admin.evaluation.view');
    Route::resource('evaluations', \App\Http\Controllers\EvaluationController::class);
    
    // Individual student evaluation routes
    Route::get('/admin/student/{studentId}/evaluation', [AdminController::class, 'viewStudentEvaluation'])->name('admin.student.evaluation.view');
    Route::get('/admin/student/{studentId}/evaluation/create', [\App\Http\Controllers\EvaluationController::class, 'create'])->name('admin.student.evaluation.create');
    Route::post('/admin/student/{studentId}/evaluation', [\App\Http\Controllers\EvaluationController::class, 'store'])->name('admin.student.evaluation.store');
    Route::get('/admin/student/{studentId}/evaluation/edit', [AdminController::class, 'editStudentEvaluation'])->name('admin.student.evaluation.edit');
    Route::put('/admin/student/{studentId}/evaluation/update', [AdminController::class, 'updateStudentEvaluation'])->name('admin.student.evaluation.update');
    Route::delete('/admin/student/{studentId}/evaluation/delete', [AdminController::class, 'deleteStudentEvaluation'])->name('admin.student.evaluation.delete');
    Route::get('/admin/student/{studentId}/tasks', [AdminController::class, 'viewStudentTasks'])->name('admin.student.tasks');
    Route::get('/admin/student/{studentId}/attendance', [AdminController::class, 'viewStudentAttendance'])->name('admin.student.attendance');
    
    // Admin Overview - Combined Tasks and Evaluations Dashboard
    Route::get('/admin/overview', [AdminController::class, 'adminOverview'])->name('admin.overview');
    

    
    // OJT Records (Legacy route - redirects to students management)
    Route::get('/admin/ojt-records', [AdminController::class, 'ojtRecords'])->name('admin.ojt_records');
    

    
    // Admin Override System
    Route::post('/admin/override-action', [AdminController::class, 'overrideAction'])->name('admin.override');
    Route::get('/admin/override-history', [AdminController::class, 'overrideHistory'])->name('admin.override.history');
    

    
    // Legacy routes
    Route::get('/admin/students/search', [AdminController::class, 'searchStudents'])->name('admin.students.search');
});

// Supervisor Routes (Super Admin can also access)
Route::middleware(['auth', 'supervisor-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/supervisor/dashboard', [SupervisorController::class, 'dashboard'])->name('supervisor.dashboard');
    Route::get('/supervisor/students', [SupervisorController::class, 'students'])->name('supervisor.students');
    Route::get('/supervisor/students/{ojtId}', [SupervisorController::class, 'showStudent'])->name('supervisor.students.show');
    Route::get('/supervisor/students/{ojtId}/attendance', [SupervisorController::class, 'studentAttendance'])->name('supervisor.students.attendance');

    // Supervisor Attendance - Shows attendance for supervisor's students only
    Route::get('/supervisor/attendance', [SupervisorController::class, 'attendanceRecords'])->name('supervisor.attendance');
    Route::post('/supervisor/attendance/manual/store', [SupervisorController::class, 'storeManualAttendance'])->name('supervisor.attendance.manual.store');
    Route::get('/supervisor/dtr/{dtr}/edit', [SupervisorController::class, 'editDTR'])->name('supervisor.dtr.edit');
    Route::put('/supervisor/dtr/{dtr}', [SupervisorController::class, 'updateDTR'])->name('supervisor.dtr.update');
    Route::delete('/supervisor/dtr/{dtr}', [SupervisorController::class, 'deleteDTR'])->name('supervisor.dtr.delete');
    Route::get('/supervisor/student/{studentId}/attendance', [SupervisorController::class, 'studentAttendance'])->name('supervisor.student.attendance.view');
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
});

// Coordinator Routes (Super Admin can also access)
Route::middleware(['auth', 'coordinator-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    // Dashboard
    Route::get('/coordinator/dashboard', [CoordinatorController::class, 'dashboard'])->name('coordinator.dashboard');
    Route::get('/coordinator/dashboard/data', [CoordinatorController::class, 'getDashboardData'])->name('coordinator.dashboard.data');
    
    // 1. Student Management (CRUD) - Same interface as admin but restricted data
    Route::get('/coordinator/students', [CoordinatorController::class, 'students'])->name('coordinator.students');
    
    // Student Records - Same as admin interface but filtered for coordinator
    Route::get('/coordinator/students/personal', [CoordinatorController::class, 'personalIndex'])->name('coordinator.students.personal.index');
    Route::get('/coordinator/students/school', [CoordinatorController::class, 'schoolIndex'])->name('coordinator.students.school.index');
    Route::get('/coordinator/students/ojt', [CoordinatorController::class, 'ojtIndex'])->name('coordinator.students.ojt.index');
    
    // Student CRUD operations (reuse admin functionality with coordinator restrictions)
    Route::get('/coordinator/students/create', [CoordinatorController::class, 'createStudent'])->name('coordinator.students.create');
    Route::post('/coordinator/students', [CoordinatorController::class, 'storeStudent'])->name('coordinator.students.store');
    Route::get('/coordinator/students/{ojtId}', [CoordinatorController::class, 'showStudent'])->name('coordinator.students.show');
    Route::get('/coordinator/students/{ojtId}/edit', [CoordinatorController::class, 'editStudent'])->name('coordinator.students.edit');
    Route::put('/coordinator/students/{ojtId}', [CoordinatorController::class, 'updateStudent'])->name('coordinator.students.update');
    Route::delete('/coordinator/students/{ojtId}', [CoordinatorController::class, 'deleteStudent'])->name('coordinator.students.delete');
    
    // 2. Task Management (View Only) - Same interface as admin but restricted data
    Route::get('/coordinator/tasks', [CoordinatorController::class, 'tasks'])->name('coordinator.tasks');
    Route::get('/coordinator/tasks/view/{studentId}', [CoordinatorController::class, 'viewStudentTasks'])->name('coordinator.tasks.view');
    
    // 3. Evaluations Management (View Only) - Same interface as admin but restricted data
    Route::get('/coordinator/evaluations', [CoordinatorController::class, 'evaluations'])->name('coordinator.evaluations');
    Route::get('/coordinator/evaluations/view/{studentId}', [CoordinatorController::class, 'viewStudentEvaluation'])->name('coordinator.evaluations.view');
    
    // 4. Attendance Monitoring (View Only)
    Route::get('/coordinator/attendance', [CoordinatorController::class, 'attendanceRecords'])->name('coordinator.attendance');
    Route::get('/coordinator/attendance/student/{studentId}', [CoordinatorController::class, 'studentAttendance'])->name('coordinator.attendance.student');
    
    // 4. Leave/Absence Requests (Approve/Reject)
    Route::get('/coordinator/leave-requests', [CoordinatorController::class, 'leaveRequests'])->name('coordinator.leave.index');
    Route::post('/coordinator/leave-requests/{recordId}/process', [CoordinatorController::class, 'processLeaveRequest'])->name('coordinator.leave.process');
    
    // 5. Reports/Summary
    Route::get('/coordinator/reports', [CoordinatorController::class, 'reports'])->name('coordinator.reports.index');
    Route::get('/coordinator/reports/export', [CoordinatorController::class, 'exportReports'])->name('coordinator.reports.export');
    
    // Assignment Management
    Route::get('/coordinator/assignments', [CoordinatorController::class, 'assignments'])->name('coordinator.assignments.index');
    Route::post('/coordinator/assignments', [CoordinatorController::class, 'assignStudent'])->name('coordinator.assignments.store');
    Route::post('/coordinator/assignments/bulk', [CoordinatorController::class, 'bulkAssign'])->name('coordinator.assignments.bulk');
    
    // Company/Office Management
    Route::get('/coordinator/companies', [CoordinatorController::class, 'companies'])->name('coordinator.companies.index');
});

// Student Routes (Students access their own data - READ ONLY)
Route::middleware(['auth', 'prevent-back-history', 'check-password-change'])->group(function () {
    // Student Dashboard and Personal Data (READ ONLY)
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/profile', [StudentController::class, 'profile'])->name('student.profile');
    
    // Student Attendance (READ ONLY + Self-reporting)
    Route::get('/student/attendance', [StudentController::class, 'attendance'])->name('student.attendance');
    Route::post('/student/attendance/request', [StudentController::class, 'submitAttendanceRequest'])->name('student.attendance.request');
    Route::post('/student/check-in', [StudentController::class, 'checkIn'])->name('student.checkin');
    Route::post('/student/check-out', [StudentController::class, 'checkOut'])->name('student.checkout');
    
    // Student Tasks (READ ONLY + Mark as Done)
    Route::get('/student/tasks', [StudentController::class, 'tasks'])->name('student.tasks');
    Route::post('/student/tasks/{taskId}/complete', [StudentController::class, 'markTaskCompleted'])->name('student.tasks.complete');
    
    // Student Requests/Communications
    Route::post('/student/submit-request', [StudentController::class, 'submitRequest'])->name('student.submit.request');
});

// Student Management Routes (Super Admin & Supervisor only)
Route::middleware(['auth', 'student-manager', 'prevent-back-history', 'check-password-change'])->group(function () {
    // Student Management
    Route::get('/students/personal', [StudentsController::class, 'personalIndex'])->name('students.personal.index');
    Route::get('/students/personal/create', [StudentsController::class, 'personalCreate'])->name('students.personal.create');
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
