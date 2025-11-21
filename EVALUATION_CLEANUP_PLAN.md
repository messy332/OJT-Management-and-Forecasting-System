# Evaluation System Cleanup Plan

## Current State Analysis

### ✅ KEEP - Current Evaluation Forms (Latest System)

1. **Student-Trainee's Feedback Form** (Student Side)
   - Route: `/ojt/evaluation/feedback/create`
   - Controller: `StudentsController::createOjtFeedbackForm()`
   - Model: `Evaluation` with `feedback_*` fields
   - Purpose: Students fill out their feedback about their OJT experience

2. **Student-Trainee's Performance Appraisal Report - Part I** (Supervisor Side)
   - Fields: `part1_*` in Evaluation model
   - Purpose: In-Plant Performance Appraisal by Training Supervisor
   - Access: Supervisor fills, others view only

3. **Student-Trainee's Performance Appraisal Report - Part II** (Coordinator Side)
   - Fields: `part2_*` in Evaluation model
   - Purpose: OJT Coordinator Performance Appraisal
   - Access: Coordinator fills, others view only

4. **Training Supervisor's Feedback Form** (Supervisor Side)
   - Fields: `feedback_supervisor_*` in Evaluation model
   - Purpose: Supervisor provides feedback about student

### ❌ REMOVE - Outdated OJT Feedback System

The `ojt_feedback` table and related functionality is a **previous/legacy system** that should be removed to avoid confusion:

#### Files to Delete:
1. **Model**: `app/Models/OjtFeedback.php`
2. **Migration**: `database/migrations/2025_11_18_000000_create_ojt_feedback_table.php`
3. **Views**:
   - `resources/views/admin/ojt_feedback.blade.php`
   - `resources/views/coordinator/ojt_feedback.blade.php`
   - `resources/views/supervisor/ojt_feedback.blade.php`
   - `resources/views/hte/ojt_feedback.blade.php`
   - `resources/views/students/ojt_feedback.blade.php` (if exists)

#### Routes to Remove from `routes/web.php`:

**OJT Student Routes (Lines 77-82)**:
```php
// OJT Student Feedback Management
Route::get('/ojt/feedback', [StudentsController::class, 'ojtStudentFeedback'])->name('ojt.feedback');
Route::post('/ojt/feedback', [StudentsController::class, 'storeOjtFeedback'])->name('ojt.feedback.store');
Route::get('/ojt/feedback/{id}', [StudentsController::class, 'viewOjtFeedback'])->name('ojt.feedback.view');
Route::put('/ojt/feedback/{id}', [StudentsController::class, 'updateOjtFeedback'])->name('ojt.feedback.update');
Route::delete('/ojt/feedback/{id}', [StudentsController::class, 'deleteOjtFeedback'])->name('ojt.feedback.delete');
```

**Admin Routes (Lines 151-156)**:
```php
// OJT Feedback Management
Route::get('/admin/ojt/feedback', [AdminController::class, 'ojtFeedback'])->name('admin.ojt.feedback');
Route::post('/admin/ojt/feedback', [AdminController::class, 'storeFeedback'])->name('admin.ojt.feedback.store');
Route::get('/admin/ojt/feedback/{id}', [AdminController::class, 'viewFeedback'])->name('admin.ojt.feedback.view');
Route::put('/admin/ojt/feedback/{id}', [AdminController::class, 'updateFeedback'])->name('admin.ojt.feedback.update');
Route::delete('/admin/ojt/feedback/{id}', [AdminController::class, 'deleteFeedback'])->name('admin.ojt.feedback.delete');
```

**HTE Routes (Lines 252-259)**:
```php
// OJT Feedback Management
Route::get('/hte/ojt/feedback', [\App\Http\Controllers\HteController::class, 'ojtFeedback'])->name('hte.ojt.feedback');
Route::post('/hte/ojt/feedback', [\App\Http\Controllers\HteController::class, 'storeFeedback'])->name('hte.ojt.feedback.store');
Route::get('/hte/ojt/feedback/{id}', [\App\Http\Controllers\HteController::class, 'viewFeedback'])->name('hte.ojt.feedback.view');
Route::put('/hte/ojt/feedback/{id}', [\App\Http\Controllers\HteController::class, 'updateFeedback'])->name('hte.ojt.feedback.update');
Route::delete('/hte/ojt/feedback/{id}', [\App\Http\Controllers\HteController::class, 'deleteFeedback'])->name('hte.ojt.feedback.delete');
```

**Coordinator Routes** (similar pattern):
```php
Route::get('/coordinator/ojt/feedback', [CoordinatorController::class, 'ojtFeedback'])->name('coordinator.ojt.feedback');
// ... and related CRUD routes
```

**Supervisor Routes** (similar pattern):
```php
Route::get('/supervisor/ojt/feedback', [SupervisorController::class, 'ojtFeedback'])->name('supervisor.ojt.feedback');
// ... and related CRUD routes
```

#### Controller Methods to Remove:

**StudentsController.php**:
- `ojtStudentFeedback()`
- `storeOjtFeedback()`
- `viewOjtFeedback()`
- `updateOjtFeedback()`
- `deleteOjtFeedback()`

**AdminController.php**:
- `ojtFeedback()`
- `storeFeedback()` (if related to ojt_feedback)
- `viewFeedback()` (if related to ojt_feedback)
- `updateFeedback()` (if related to ojt_feedback)
- `deleteFeedback()` (if related to ojt_feedback)

**HteController.php**:
- `ojtFeedback()`
- `storeFeedback()` (if related to ojt_feedback)
- `viewFeedback()` (if related to ojt_feedback)
- `updateFeedback()` (if related to ojt_feedback)
- `deleteFeedback()` (if related to ojt_feedback)

**CoordinatorController.php**:
- `ojtFeedback()`
- `viewFeedback()` (if related to ojt_feedback)
- Related CRUD methods

**SupervisorController.php**:
- `ojtFeedback()`
- `viewFeedback()` (if related to ojt_feedback)
- Related CRUD methods

## Summary

**The confusion stems from having TWO separate feedback systems:**

1. ✅ **NEW SYSTEM (Keep)**: `evaluations` table with comprehensive fields for all forms
2. ❌ **OLD SYSTEM (Remove)**: `ojt_feedback` table - legacy system causing confusion

By removing the old `ojt_feedback` system entirely, we'll have a clean, unified evaluation system using only the `evaluations` table.
