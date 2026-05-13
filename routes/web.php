<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\EvaluationFormController;
// use App\Http\Controllers\EvaluationController; // TEMPORARILY DISABLED - COMING SOON
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Demo Routes (Public Access)
Route::get('/demo', [DemoController::class, 'index'])->name('demo.index');
Route::get('/demo/{role}', [DemoController::class, 'roleDemo'])->name('demo.role');

// Demo Video Management (Admin only)
Route::middleware(['auth', 'admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/admin/demo-videos', [DemoController::class, 'manageVideos'])->name('admin.demo.videos');
    Route::post('/admin/demo-videos/upload', [DemoController::class, 'uploadVideo'])->name('admin.demo.videos.upload');
    Route::delete('/admin/demo-videos/{role}', [DemoController::class, 'deleteVideo'])->name('admin.demo.videos.delete');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'prevent-back-history'])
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

    // OJT Student Profile
    Route::get('/ojt/profile', [StudentsController::class, 'showOjtProfile'])->name('ojt.profile.show');
    Route::get('/ojt/profile/edit', [StudentsController::class, 'editOjtProfile'])->name('ojt.profile.edit');
    Route::put('/ojt/profile/update', [StudentsController::class, 'updateOjtProfile'])->name('ojt.profile.update');
});

// Routes that require password change check
Route::middleware(['auth', 'prevent-back-history', 'check-password-change'])->group(function () {
    // OJT Student self-service routes
    Route::middleware(['student'])->group(function () {
        Route::get('/ojt/dashboard', [StudentsController::class, 'studentDashboard'])->name('ojt.dashboard');

        // OJT Student Attendance Management
        Route::get('/ojt/attendance', [StudentsController::class, 'studentAttendanceDetail'])->name('ojt.attendance');
        Route::get('/ojt/attendance/list', [StudentsController::class, 'studentAttendance'])->name('ojt.attendance.list');
        Route::get('/ojt/attendance/checkin', [StudentsController::class, 'studentCheckin'])->name('ojt.attendance.checkin');
        Route::post('/ojt/attendance/checkin', [StudentsController::class, 'storeCheckin'])->name('ojt.attendance.checkin.store');
        Route::post('/ojt/attendance/checkout', [StudentsController::class, 'storeCheckout'])->name('ojt.attendance.checkout.store');
        Route::post('/ojt/attendance/request', [StudentsController::class, 'submitAttendanceRequest'])->name('ojt.attendance.request');
        Route::get('/ojt/attendance/print', [StudentsController::class, 'printAttendance'])->name('ojt.attendance.print');

        // OJT Student Task Management
        Route::get('/ojt/tasks', [StudentsController::class, 'studentTasks'])->name('ojt.tasks');
        Route::post('/ojt/tasks/{taskId}/update', [StudentsController::class, 'updateStudentTask'])->name('ojt.tasks.update');
        Route::post('/ojt/tasks/{taskId}/complete', [StudentsController::class, 'completeTask'])->name('ojt.tasks.complete');

        // OJT Student Communication & Requests
        Route::get('/ojt/requests', [StudentsController::class, 'studentRequests'])->name('ojt.requests');
        Route::post('/ojt/requests', [StudentsController::class, 'submitRequest'])->name('ojt.requests.submit');
        Route::get('/ojt/requests/{requestId}', [StudentsController::class, 'showRequest'])->name('ojt.requests.show');

        // OJT Student Feedback
        Route::get('/ojt/feedback', [StudentsController::class, 'ojtStudentFeedback'])->name('ojt.feedback');
        Route::post('/ojt/feedback', [StudentsController::class, 'storeOjtFeedback'])->name('ojt.feedback.store');
        Route::get('/ojt/feedback/create', [StudentsController::class, 'createOjtFeedbackForm'])->name('ojt.feedback.create');
        Route::get('/ojt/feedback/{id}', [StudentsController::class, 'viewOjtFeedback'])->name('ojt.feedback.view');
        Route::put('/ojt/feedback/{id}', [StudentsController::class, 'updateOjtFeedback'])->name('ojt.feedback.update');
        Route::delete('/ojt/feedback/{id}', [StudentsController::class, 'deleteOjtFeedback'])->name('ojt.feedback.delete');
    });

    // Legacy routes (keeping for backward compatibility)
    Route::get('/students/attendance/{perId}', [StudentsController::class, 'attendanceByStudent'])->name('students.attendance.student');
    Route::post('/students/{perId}/attendance', [StudentsController::class, 'storeAttendance'])->name('students.attendance.store');

    // Help & Support
    Route::get('/help', function () {
        return view('help');
    })->name('help');

    // Notifications (all roles)
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Reports (Phase 1)
    Route::get('/reports/profile/{perId}', [\App\Http\Controllers\ReportController::class, 'profile'])->name('reports.profile');
    Route::get('/reports/ojt/{perId}', [\App\Http\Controllers\ReportController::class, 'ojt'])->name('reports.ojt');
    Route::get('/reports/overview/{perId}', [\App\Http\Controllers\ReportController::class, 'overview'])->name('reports.overview');

    // Evaluation Forms System
    Route::prefix('evaluations')->name('evaluations.')->group(function () {
        // Student -> Supervisor Evaluation Form
        Route::get('/student-supervisor', [EvaluationFormController::class, 'studentSupervisorIndex'])->name('student-supervisor.index');
        Route::get('/student-supervisor/create', [EvaluationFormController::class, 'studentSupervisorCreate'])->name('student-supervisor.create');
        Route::post('/student-supervisor', [EvaluationFormController::class, 'studentSupervisorStore'])->name('student-supervisor.store');
        Route::get('/student-supervisor/{evaluation}', [EvaluationFormController::class, 'studentSupervisorShow'])->name('student-supervisor.show');
        Route::get('/student-supervisor/{evaluation}/edit', [EvaluationFormController::class, 'studentSupervisorEdit'])->name('student-supervisor.edit');
        Route::put('/student-supervisor/{evaluation}', [EvaluationFormController::class, 'studentSupervisorUpdate'])->name('student-supervisor.update');
        Route::delete('/student-supervisor/{evaluation}', [EvaluationFormController::class, 'studentSupervisorDestroy'])->name('student-supervisor.destroy');

        // Compatibility alias used by existing controller redirect
        Route::get('/create', [EvaluationFormController::class, 'studentSupervisorCreate'])->name('create');

        // Supervisor -> Student Evaluation Form
        Route::get('/supervisor-student', [EvaluationFormController::class, 'supervisorStudentIndex'])->name('supervisor-student.index');
        Route::get('/supervisor-student/create', [EvaluationFormController::class, 'supervisorStudentCreate'])->name('supervisor-student.create');
        Route::post('/supervisor-student', [EvaluationFormController::class, 'supervisorStudentStore'])->name('supervisor-student.store');
        Route::get('/supervisor-student/{evaluation}', [EvaluationFormController::class, 'supervisorStudentShow'])->name('supervisor-student.show');
        Route::get('/supervisor-student/{evaluation}/edit', [EvaluationFormController::class, 'supervisorStudentEdit'])->name('supervisor-student.edit');
        Route::put('/supervisor-student/{evaluation}', [EvaluationFormController::class, 'supervisorStudentUpdate'])->name('supervisor-student.update');
        Route::delete('/supervisor-student/{evaluation}', [EvaluationFormController::class, 'supervisorStudentDestroy'])->name('supervisor-student.destroy');
    });
});
// Super Admin Routes
Route::middleware(['auth', 'admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/attendance-heatmap', [AdminController::class, 'getAttendanceHeatmapData'])->name('admin.attendance.heatmap');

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
    Route::get('/admin/attendance/export', [AdminController::class, 'exportAttendance'])->name('admin.attendance.export');
    Route::post('/admin/attendance/manual/store', [AdminController::class, 'storeManualAttendance'])->name('admin.attendance.manual.store');
    Route::patch('/admin/attendance/{attendance}/verify', [AdminController::class, 'verifyAttendance'])->name('admin.attendance.verify');
    Route::delete('/admin/attendance/student/{studentId}/delete-all', [AdminController::class, 'deleteAllStudentAttendance'])->name('admin.attendance.student.delete.all');
    Route::get('/admin/dtr/{dtr}/edit', [AdminController::class, 'editDTR'])->name('admin.dtr.edit');
    Route::put('/admin/dtr/{dtr}', [AdminController::class, 'updateDTR'])->name('admin.dtr.update');
    Route::delete('/admin/dtr/{dtr}', [AdminController::class, 'deleteDTR'])->name('admin.dtr.delete');

    // Scanner Module
    Route::get('/admin/scanner', [ScannerController::class, 'index'])->name('admin.scanner');
    Route::post('/admin/scanner/validate', [ScannerController::class, 'validate'])->name('admin.scanner.validate');
    Route::post('/admin/scanner/time-in', [ScannerController::class, 'timeIn'])->name('admin.scanner.time-in');
    Route::post('/admin/scanner/time-out', [ScannerController::class, 'timeOut'])->name('admin.scanner.time-out');

    // Tasks Management - Admin sees ALL tasks from all supervisors
    Route::get('/admin/tasks', [AdminController::class, 'allTasks'])->name('admin.tasks');
    Route::get('/admin/tasks/create', [AdminController::class, 'createTask'])->name('admin.tasks.create');
    Route::post('/admin/tasks', [AdminController::class, 'storeTask'])->name('admin.tasks.store');
    Route::get('/admin/tasks/{studentId}/add', [AdminController::class, 'addTaskForStudent'])->name('admin.tasks.add');
    Route::post('/admin/tasks/{studentId}/store', [AdminController::class, 'storeTaskForStudent'])->name('admin.tasks.store.student');
    Route::get('/admin/tasks/{studentId}/view', [AdminController::class, 'viewStudentTasksJson'])->name('admin.tasks.view.json');
    Route::get('/admin/tasks/{studentId}/view-page', [AdminController::class, 'viewStudentTasksPage'])->name('admin.tasks.view');
    Route::delete('/admin/tasks/student/{studentId}/delete-all', [AdminController::class, 'deleteAllStudentTasks'])->name('admin.tasks.student.delete.all');
    Route::get('/admin/tasks/{taskId}', [AdminController::class, 'showTask'])->name('admin.tasks.show');
    Route::get('/admin/tasks/{taskId}/edit', [AdminController::class, 'editTask'])->name('admin.tasks.edit');
    Route::put('/admin/tasks/{taskId}', [AdminController::class, 'updateTask'])->name('admin.tasks.update');
    Route::delete('/admin/tasks/{taskId}', [AdminController::class, 'deleteTask'])->name('admin.tasks.delete');
    Route::post('/admin/tasks/{taskId}/status', [AdminController::class, 'updateTaskStatus'])->name('admin.tasks.status');



    Route::get('/admin/student/{studentId}/tasks', [AdminController::class, 'viewStudentTasks'])->name('admin.student.tasks');
    Route::get('/admin/student/{studentId}/attendance', [AdminController::class, 'viewStudentAttendance'])->name('admin.student.attendance');

    // Admin Overview - Combined Tasks Dashboard
    Route::get('/admin/overview', [AdminController::class, 'adminOverview'])->name('admin.overview');



    // OJT Records (Legacy route - redirects to students management)
    Route::get('/admin/ojt-records', [AdminController::class, 'ojtRecords'])->name('admin.ojt_records');



    // Admin Override System
    Route::post('/admin/override-action', [AdminController::class, 'overrideAction'])->name('admin.override');
    Route::get('/admin/override-history', [AdminController::class, 'overrideHistory'])->name('admin.override.history');

    // Archive (soft-deleted records)
    Route::get('/admin/archive', [\App\Http\Controllers\ArchiveController::class, 'index'])->name('admin.archive');
    Route::patch('/admin/archive/{type}/{id}/restore', [\App\Http\Controllers\ArchiveController::class, 'restore'])->name('admin.archive.restore');
    Route::delete('/admin/archive/{type}/{id}/force-delete', [\App\Http\Controllers\ArchiveController::class, 'forceDelete'])->name('admin.archive.force-delete');

    // Legacy routes
    Route::get('/admin/students/search', [AdminController::class, 'searchStudents'])->name('admin.students.search');
});

// HTE Admin Routes (Super Admin can also access)
Route::middleware(['auth', 'hte-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/hte/dashboard', [\App\Http\Controllers\HteController::class, 'dashboard'])->name('hte.dashboard');
    Route::get('/hte/attendance-heatmap', [\App\Http\Controllers\HteController::class, 'getAttendanceHeatmapData'])->name('hte.attendance.heatmap');

    // QR Scanner
    Route::get('/hte/scanner', [ScannerController::class, 'index'])->name('hte.scanner');
    Route::post('/hte/scanner/validate', [ScannerController::class, 'validate'])->name('hte.scanner.validate');
    Route::post('/hte/scanner/time-in', [ScannerController::class, 'timeIn'])->name('hte.scanner.time-in');
    Route::post('/hte/scanner/time-out', [ScannerController::class, 'timeOut'])->name('hte.scanner.time-out');

    // User Management
    Route::get('/hte/users', [\App\Http\Controllers\HteController::class, 'manageUsers'])->name('hte.users');
    Route::post('/hte/users', [\App\Http\Controllers\HteController::class, 'createUser'])->name('hte.users.create');
    Route::get('/hte/users/{user}', [\App\Http\Controllers\HteController::class, 'viewUser'])->name('hte.users.view');
    Route::get('/hte/users/{user}/edit', [\App\Http\Controllers\HteController::class, 'editUser'])->name('hte.users.edit');
    Route::put('/hte/users/{user}', [\App\Http\Controllers\HteController::class, 'updateUser'])->name('hte.users.update');
    Route::patch('/hte/users/{user}/toggle', [\App\Http\Controllers\HteController::class, 'toggleUserStatus'])->name('hte.users.toggle');
    Route::delete('/hte/users/{user}', [\App\Http\Controllers\HteController::class, 'deleteUser'])->name('hte.users.delete');

    // Students Management
    Route::get('/hte/students', function() {
        return redirect()->route('students.personal.index');
    })->name('hte.students');
    Route::get('/hte/students/{student}', [\App\Http\Controllers\HteController::class, 'viewStudent'])->name('hte.students.view');
    Route::post('/hte/students/{student}/approve-ojt', [\App\Http\Controllers\HteController::class, 'approveStudentForOJT'])->name('hte.students.approve.ojt');
    Route::get('/hte/students/{student}/attendance', [\App\Http\Controllers\HteController::class, 'studentAttendance'])->name('hte.students.attendance');
    Route::get('/hte/students/{student}/reports', [\App\Http\Controllers\HteController::class, 'studentReports'])->name('hte.students.reports');

    // Offices Management
    Route::get('/hte/offices', [\App\Http\Controllers\HteController::class, 'manageOffices'])->name('hte.offices');
    Route::post('/hte/offices', [\App\Http\Controllers\HteController::class, 'createOffice'])->name('hte.offices.create');
    Route::get('/hte/offices/{office}', [\App\Http\Controllers\HteController::class, 'showOffice'])->name('hte.offices.show');
    Route::get('/hte/offices/{office}/edit', [\App\Http\Controllers\HteController::class, 'editOffice'])->name('hte.offices.edit');
    Route::put('/hte/offices/{office}', [\App\Http\Controllers\HteController::class, 'updateOffice'])->name('hte.offices.update');
    Route::delete('/hte/offices/{office}', [\App\Http\Controllers\HteController::class, 'deleteOffice'])->name('hte.offices.delete');

    // Attendance Records
    Route::get('/hte/attendance', [\App\Http\Controllers\HteController::class, 'attendanceRecords'])->name('hte.attendance');
    Route::get('/hte/attendance/export', [\App\Http\Controllers\HteController::class, 'exportAttendance'])->name('hte.attendance.export');
    Route::post('/hte/attendance/manual/store', [\App\Http\Controllers\HteController::class, 'storeManualAttendance'])->name('hte.attendance.manual.store');
    Route::patch('/hte/attendance/{attendance}/verify', [\App\Http\Controllers\HteController::class, 'verifyAttendance'])->name('hte.attendance.verify');
    Route::delete('/hte/attendance/student/{studentId}/delete-all', [\App\Http\Controllers\HteController::class, 'deleteAllStudentAttendance'])->name('hte.attendance.student.delete.all');
    Route::get('/hte/dtr/{dtr}/edit', [\App\Http\Controllers\HteController::class, 'editDTR'])->name('hte.dtr.edit');
    Route::put('/hte/dtr/{dtr}', [\App\Http\Controllers\HteController::class, 'updateDTR'])->name('hte.dtr.update');
    Route::delete('/hte/dtr/{dtr}', [\App\Http\Controllers\HteController::class, 'deleteDTR'])->name('hte.dtr.delete');


    // Tasks Management
    Route::get('/hte/tasks', [\App\Http\Controllers\HteController::class, 'allTasks'])->name('hte.tasks');
    Route::get('/hte/tasks/create', [\App\Http\Controllers\HteController::class, 'createTask'])->name('hte.tasks.create');
    Route::post('/hte/tasks', [\App\Http\Controllers\HteController::class, 'storeTask'])->name('hte.tasks.store');
    Route::get('/hte/tasks/{studentId}/add', [\App\Http\Controllers\HteController::class, 'addTaskForStudent'])->name('hte.tasks.add');
    Route::post('/hte/tasks/{studentId}/store', [\App\Http\Controllers\HteController::class, 'storeTaskForStudent'])->name('hte.tasks.store.student');
    Route::get('/hte/tasks/{studentId}/view', [\App\Http\Controllers\HteController::class, 'viewStudentTasksJson'])->name('hte.tasks.view.json');
    Route::get('/hte/tasks/{studentId}/view-page', [\App\Http\Controllers\HteController::class, 'viewStudentTasksPage'])->name('hte.tasks.view');
    Route::delete('/hte/tasks/student/{studentId}/delete-all', [\App\Http\Controllers\HteController::class, 'deleteAllStudentTasks'])->name('hte.tasks.student.delete.all');
    Route::get('/hte/tasks/{taskId}', [\App\Http\Controllers\HteController::class, 'showTask'])->name('hte.tasks.show');
    Route::get('/hte/tasks/{taskId}/edit', [\App\Http\Controllers\HteController::class, 'editTask'])->name('hte.tasks.edit');
    Route::put('/hte/tasks/{taskId}', [\App\Http\Controllers\HteController::class, 'updateTask'])->name('hte.tasks.update');
    Route::delete('/hte/tasks/{taskId}', [\App\Http\Controllers\HteController::class, 'deleteTask'])->name('hte.tasks.delete');
    Route::post('/hte/tasks/{taskId}/status', [\App\Http\Controllers\HteController::class, 'updateTaskStatus'])->name('hte.tasks.status');

    Route::get('/hte/student/{studentId}/tasks', [\App\Http\Controllers\HteController::class, 'viewStudentTasks'])->name('hte.student.tasks');
    Route::get('/hte/student/{studentId}/attendance', [\App\Http\Controllers\HteController::class, 'viewStudentAttendance'])->name('hte.student.attendance');

    // HTE Overview
    Route::get('/hte/overview', [\App\Http\Controllers\HteController::class, 'adminOverview'])->name('hte.overview');

    // OJT Records
    Route::get('/hte/ojt-records', [\App\Http\Controllers\HteController::class, 'ojtRecords'])->name('hte.ojt_records');

    // Legacy routes
    Route::get('/hte/students/search', [\App\Http\Controllers\HteController::class, 'searchStudents'])->name('hte.students.search');

    // Evaluations
    Route::get('/hte/evaluations', [\App\Http\Controllers\HteController::class, 'allEvaluations'])->name('hte.evaluations');
    Route::get('/hte/evaluations/{ojtId}', [\App\Http\Controllers\HteController::class, 'viewStudentEvaluation'])->name('hte.evaluations.view');
    Route::get('/hte/evaluations/{ojtId}/create', [\App\Http\Controllers\HteController::class, 'createStudentEvaluation'])->name('hte.evaluations.create');
    Route::post('/hte/evaluations/{ojtId}', [\App\Http\Controllers\HteController::class, 'storeStudentEvaluation'])->name('hte.evaluations.store');

    // Feedback
    Route::get('/hte/feedback', [\App\Http\Controllers\HteController::class, 'ojtFeedback'])->name('hte.feedback');
    Route::post('/hte/feedback', [\App\Http\Controllers\HteController::class, 'storeFeedback'])->name('hte.feedback.store');
    Route::get('/hte/feedback/{id}', [\App\Http\Controllers\HteController::class, 'viewFeedback'])->name('hte.feedback.view');
    Route::put('/hte/feedback/{id}', [\App\Http\Controllers\HteController::class, 'updateFeedback'])->name('hte.feedback.update');
    Route::delete('/hte/feedback/{id}', [\App\Http\Controllers\HteController::class, 'deleteFeedback'])->name('hte.feedback.delete');
});

// Supervisor Routes (Super Admin can also access)
Route::middleware(['auth', 'supervisor-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    Route::get('/supervisor/dashboard', [SupervisorController::class, 'dashboard'])->name('supervisor.dashboard');

    // Student Management with Tabs (Personal, School, OJT)
    Route::get('/supervisor/students', [SupervisorController::class, 'students'])->name('supervisor.students');
    Route::get('/supervisor/students/personal', [SupervisorController::class, 'studentsPersonalIndex'])->name('supervisor.students.personal.index');
    Route::get('/supervisor/students/school', [SupervisorController::class, 'studentsSchoolIndex'])->name('supervisor.students.school.index');
    Route::get('/supervisor/students/ojt', [SupervisorController::class, 'studentsOjtIndex'])->name('supervisor.students.ojt.index');
    Route::get('/supervisor/students/{ojtId}', [SupervisorController::class, 'showStudent'])->name('supervisor.students.show');
    Route::get('/supervisor/students/{ojtId}/attendance', [SupervisorController::class, 'studentAttendance'])->name('supervisor.students.attendance');

    // Supervisor Attendance Management - Full Access
    Route::get('/supervisor/attendance', [SupervisorController::class, 'attendanceRecords'])->name('supervisor.attendance');
    Route::post('/supervisor/attendance/manual/store', [SupervisorController::class, 'storeManualAttendance'])->name('supervisor.attendance.manual.store');
    Route::patch('/supervisor/attendance/{dtr}/approve', [SupervisorController::class, 'approveAttendance'])->name('supervisor.attendance.approve');
    Route::delete('/supervisor/attendance/student/{studentId}/delete-all', [SupervisorController::class, 'deleteAllStudentAttendance'])->name('supervisor.attendance.student.delete.all');
    Route::get('/supervisor/dtr/{dtr}', [SupervisorController::class, 'showDTR'])->name('supervisor.dtr.show');
    Route::get('/supervisor/dtr/{dtr}/edit', [SupervisorController::class, 'editDTR'])->name('supervisor.dtr.edit');
    Route::put('/supervisor/dtr/{dtr}', [SupervisorController::class, 'updateDTR'])->name('supervisor.dtr.update');
    Route::delete('/supervisor/dtr/{dtr}', [SupervisorController::class, 'deleteDTR'])->name('supervisor.dtr.delete');
    Route::get('/supervisor/attendance/{ojtId}', [SupervisorController::class, 'studentAttendance'])->name('supervisor.attendance.student');

    Route::get('/supervisor/tasks', [SupervisorController::class, 'tasks'])->name('supervisor.tasks');
    Route::get('/supervisor/tasks/create', [SupervisorController::class, 'createTask'])->name('supervisor.tasks.create');
    Route::post('/supervisor/tasks', [SupervisorController::class, 'storeTask'])->name('supervisor.tasks.store');
    Route::get('/supervisor/tasks/student/{studentId}', [SupervisorController::class, 'viewStudentTasks'])->name('supervisor.tasks.student.view');
    Route::get('/supervisor/tasks/{taskId}', [SupervisorController::class, 'showTask'])->name('supervisor.tasks.show');
    Route::get('/supervisor/tasks/{taskId}/edit', [SupervisorController::class, 'editTask'])->name('supervisor.tasks.edit');
    Route::put('/supervisor/tasks/{taskId}', [SupervisorController::class, 'updateTask'])->name('supervisor.tasks.update');
    Route::delete('/supervisor/tasks/{taskId}', [SupervisorController::class, 'deleteTask'])->name('supervisor.tasks.delete');
    Route::post('/supervisor/tasks/{taskId}/status', [SupervisorController::class, 'updateTaskStatus'])->name('supervisor.tasks.status');

    // Office Management - View only for supervisors
    Route::get('/supervisor/office', [SupervisorController::class, 'manageOffice'])->name('supervisor.office');
    Route::get('/supervisor/office/{office}', [SupervisorController::class, 'showOffice'])->name('supervisor.office.show');

    Route::get('/supervisor/reports', [SupervisorController::class, 'reports'])->name('supervisor.reports');
    Route::get('/supervisor/reports/{ojtId}', [SupervisorController::class, 'generateReport'])->name('supervisor.reports.detail');

    // Supervisor Evaluations (Student Performance)
    Route::get('/supervisor/evaluations', [SupervisorController::class, 'evaluations'])->name('supervisor.evaluations');
    Route::get('/supervisor/evaluations/{ojtId}/create', [SupervisorController::class, 'createEvaluation'])->name('supervisor.evaluations.create');
    Route::post('/supervisor/evaluations/{ojtId}', [SupervisorController::class, 'storeEvaluation'])->name('supervisor.evaluations.store');
    Route::get('/supervisor/evaluations/{ojtId}', [SupervisorController::class, 'showEvaluation'])->name('supervisor.evaluations.show');
    Route::get('/supervisor/evaluations/{ojtId}/{evaluationId}/edit', [SupervisorController::class, 'editEvaluation'])->name('supervisor.evaluations.edit');
    Route::put('/supervisor/evaluations/{ojtId}/{evaluationId}', [SupervisorController::class, 'updateEvaluation'])->name('supervisor.evaluations.update');
    Route::delete('/supervisor/evaluations/{ojtId}/{evaluationId}', [SupervisorController::class, 'deleteEvaluation'])->name('supervisor.evaluations.delete');

    // Supervisor Feedback (View Only)
    Route::get('/supervisor/feedback', [SupervisorController::class, 'ojtFeedback'])->name('supervisor.feedback');
    Route::get('/supervisor/feedback/{id}', [SupervisorController::class, 'viewFeedback'])->name('supervisor.feedback.view');

    // QR Scanner
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/validate', [ScannerController::class, 'validate'])->name('scanner.validate');
    Route::post('/scanner/time-in', [ScannerController::class, 'timeIn'])->name('scanner.time-in');
    Route::post('/scanner/time-out', [ScannerController::class, 'timeOut'])->name('scanner.time-out');

});

// Coordinator Routes (Super Admin can also access)
Route::middleware(['auth', 'coordinator-or-admin', 'prevent-back-history', 'check-password-change'])->group(function () {
    // Dashboard
    Route::get('/coordinator/dashboard', [CoordinatorController::class, 'dashboard'])->name('coordinator.dashboard');
    Route::get('/coordinator/dashboard/data', [CoordinatorController::class, 'getDashboardData'])->name('coordinator.dashboard.data');

    // QR Scanner
    Route::get('/coordinator/scanner', [ScannerController::class, 'index'])->name('coordinator.scanner');
    Route::post('/coordinator/scanner/validate', [ScannerController::class, 'validate'])->name('coordinator.scanner.validate');
    Route::post('/coordinator/scanner/time-in', [ScannerController::class, 'timeIn'])->name('coordinator.scanner.time-in');
    Route::post('/coordinator/scanner/time-out', [ScannerController::class, 'timeOut'])->name('coordinator.scanner.time-out');

    // 1. Student Management (CRUD) - Full Access like Admin
    Route::get('/coordinator/students', [CoordinatorController::class, 'students'])->name('coordinator.students');
    Route::post('/coordinator/students', [CoordinatorController::class, 'storeStudent'])->name('coordinator.students.store');
    Route::get('/coordinator/students/{ojtId}/edit', [CoordinatorController::class, 'editStudentByOjt'])->name('coordinator.students.edit');
    Route::put('/coordinator/students/{ojtId}', [CoordinatorController::class, 'updateStudentByOjt'])->name('coordinator.students.update');
    Route::delete('/coordinator/students/{ojtId}', [CoordinatorController::class, 'destroyStudentByOjt'])->name('coordinator.students.destroy');

    // Student Management with Tabs (Personal, School, OJT) - View Only
    Route::get('/coordinator/students/personal', [CoordinatorController::class, 'personalIndex'])->name('coordinator.students.personal.index');
    Route::get('/coordinator/students/school', [CoordinatorController::class, 'schoolIndex'])->name('coordinator.students.school.index');
    Route::get('/coordinator/students/ojt', [CoordinatorController::class, 'ojtIndex'])->name('coordinator.students.ojt.index');

    // Student CRUD Operations (by personal ID)
    Route::get('/coordinator/students/personal/{perId}/edit', [CoordinatorController::class, 'editStudent'])->name('coordinator.students.personal.edit');
    Route::put('/coordinator/students/personal/{perId}', [CoordinatorController::class, 'updateStudent'])->name('coordinator.students.personal.update');
    Route::delete('/coordinator/students/personal/{perId}', [CoordinatorController::class, 'deleteStudent'])->name('coordinator.students.personal.destroy');
    Route::delete('/coordinator/students/school/{schoolId}', [CoordinatorController::class, 'destroySchool'])->name('coordinator.students.school.destroy');
    Route::delete('/coordinator/students/ojt/{ojtId}', [CoordinatorController::class, 'destroyOjt'])->name('coordinator.students.ojt.destroy');

    // Add OJT to existing student
    Route::get('/coordinator/students/{perId}/ojt/create', [CoordinatorController::class, 'createOjt'])->name('coordinator.students.ojt.create');
    Route::post('/coordinator/students/{perId}/ojt', [CoordinatorController::class, 'storeOjt'])->name('coordinator.students.ojt.store');

    // OJT Status Management
    Route::patch('/coordinator/students/ojt/{ojtId}/status', [CoordinatorController::class, 'updateOJTStatus'])->name('coordinator.students.ojt.status.update');
    Route::get('/coordinator/students/ojt/{ojtId}/suggested-status', [CoordinatorController::class, 'getSuggestedOJTStatus'])->name('coordinator.students.ojt.suggested.status');

    // 2. Task Management (View Only)
    Route::get('/coordinator/tasks', [CoordinatorController::class, 'tasks'])->name('coordinator.tasks');
    Route::get('/coordinator/tasks/{studentId}/view', [CoordinatorController::class, 'viewStudentTasks'])->name('coordinator.tasks.student');

    // 4. Attendance Monitoring (View Only)
    Route::get('/coordinator/attendance', [CoordinatorController::class, 'attendanceRecords'])->name('coordinator.attendance');
    Route::get('/coordinator/attendance/student/{studentId}', [CoordinatorController::class, 'studentAttendance'])->name('coordinator.attendance.student');

    // 5. Office Management (Full Access) - Same as Admin
    Route::get('/coordinator/offices', [CoordinatorController::class, 'manageOffices'])->name('coordinator.offices');
    Route::post('/coordinator/offices', [CoordinatorController::class, 'createOffice'])->name('coordinator.offices.create');
    Route::get('/coordinator/offices/{office}', [CoordinatorController::class, 'showOffice'])->name('coordinator.offices.show');
    Route::get('/coordinator/offices/{office}/edit', [CoordinatorController::class, 'editOffice'])->name('coordinator.offices.edit');
    Route::put('/coordinator/offices/{office}', [CoordinatorController::class, 'updateOffice'])->name('coordinator.offices.update');
    Route::delete('/coordinator/offices/{office}', [CoordinatorController::class, 'deleteOffice'])->name('coordinator.offices.delete');

    // 6. Leave/Absence Requests (Approve/Reject)
    Route::get('/coordinator/leave-requests', [CoordinatorController::class, 'leaveRequests'])->name('coordinator.leave.index');
    Route::post('/coordinator/leave-requests/{recordId}/process', [CoordinatorController::class, 'processLeaveRequest'])->name('coordinator.leave.process');

    // 7. Reports/Summary
    Route::get('/coordinator/reports', [CoordinatorController::class, 'reports'])->name('coordinator.reports.index');
    Route::get('/coordinator/reports/export', [CoordinatorController::class, 'exportReports'])->name('coordinator.reports.export');

    // 8. Assignment Management
    Route::get('/coordinator/assignments', [CoordinatorController::class, 'assignments'])->name('coordinator.assignments.index');
    Route::post('/coordinator/assignments', [CoordinatorController::class, 'assignStudent'])->name('coordinator.assignments.store');
    Route::post('/coordinator/assignments/bulk', [CoordinatorController::class, 'bulkAssign'])->name('coordinator.assignments.bulk');

    // 9. Company Management (View Only for Coordinators)
    Route::get('/coordinator/companies', [CoordinatorController::class, 'companies'])->name('coordinator.companies.index');

    // 10. Evaluations (View Only)
    Route::get('/coordinator/evaluations', [CoordinatorController::class, 'evaluations'])->name('coordinator.evaluations');
    Route::get('/coordinator/evaluations/{evaluationId}', [CoordinatorController::class, 'viewStudentEvaluation'])->name('coordinator.evaluations.view');
    Route::get('/coordinator/evaluations/student/{studentId}', [CoordinatorController::class, 'getStudentEvaluations'])->name('coordinator.evaluations.student');

    // 11. Feedback (View Only)
    Route::get('/coordinator/feedback', [CoordinatorController::class, 'ojtFeedback'])->name('coordinator.feedback');
    Route::get('/coordinator/feedback/{id}', [CoordinatorController::class, 'viewFeedback'])->name('coordinator.feedback.view');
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

    // Students: View personal info (read-only for all roles)
    Route::get('/students/{perId}/view', [StudentsController::class, 'view'])->name('students.view');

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
