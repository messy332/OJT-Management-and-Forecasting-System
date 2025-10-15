 
<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('attendance.index');
});

// Attendance routes - Full CRUD
Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
Route::get('/attendance/{id}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
Route::put('/attendance/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');

// Student routes - Full CRUD
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

// Student attendance printing
Route::get('/students/{id}/attendance/print', [StudentController::class, 'attendancePrint'])->name('students.attendance.print');

// Test route
// Route::get('/test-data', function () {
//     return [
//         'total_students' => \App\Models\Student::count(),
//         'total_attendance_today' => \App\Models\Attendance::whereDate('date', today())->count(),
//         'latest_students' => \App\Models\Student::latest()->take(5)->get(),
//         'latest_attendance' => \App\Models\Attendance::with('student')->latest()->take(5)->get(),
//     ];
// });
?>