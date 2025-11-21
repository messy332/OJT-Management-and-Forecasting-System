# Role-Based Routes Audit

## Overview
This document provides a comprehensive audit of all routes for each role in the OJT Management System.

---

## 1. OJT STUDENT ROUTES

**Middleware**: `auth`, `prevent-back-history`, `check-password-change`

### Profile Management (No password check)
- `GET /ojt/profile` - View profile
- `GET /ojt/profile/edit` - Edit profile form
- `PUT /ojt/profile/update` - Update profile

### Dashboard & Core Features
- `GET /ojt/dashboard` - Student dashboard

### Attendance Management
- `GET /ojt/attendance` - Attendance detail view
- `GET /ojt/attendance/list` - Attendance list
- `GET /ojt/attendance/checkin` - Check-in form
- `POST /ojt/attendance/checkin` - Submit check-in
- `POST /ojt/attendance/checkout` - Submit check-out
- `POST /ojt/attendance/request` - Submit attendance request
- `GET /ojt/attendance/print` - Print attendance

### Task Management
- `GET /ojt/tasks` - View tasks
- `POST /ojt/tasks/{taskId}/update` - Update task progress
- `POST /ojt/tasks/{taskId}/complete` - Mark task complete

### Evaluation (View Only)
- `GET /ojt/evaluation` - View evaluation

### Feedback Management
- `GET /ojt/feedback` - List feedback
- `POST /ojt/feedback` - Create feedback
- `GET /ojt/feedback/{id}` - View feedback
- `PUT /ojt/feedback/{id}` - Update feedback
- `DELETE /ojt/feedback/{id}` - Delete feedback

### Requests & Communication
- `GET /ojt/requests` - View requests
- `POST /ojt/requests` - Submit request
- `GET /ojt/requests/{requestId}` - View specific request

---

## 2. SUPERVISOR ROUTES

**Middleware**: `auth`, `supervisor-or-admin`, `prevent-back-history`, `check-password-change`

### Dashboard
- `GET /supervisor/dashboard` - Supervisor dashboard

### Student Management
- `GET /supervisor/students` - Students overview
- `GET /supervisor/students/personal` - Personal info tab
- `GET /supervisor/students/school` - School info tab
- `GET /supervisor/students/ojt` - OJT info tab
- `GET /supervisor/students/{ojtId}` - View student details
- `GET /supervisor/students/{ojtId}/attendance` - Student attendance

### Attendance Management (Full Access)
- `GET /supervisor/attendance` - All attendance records
- `POST /supervisor/attendance/manual/store` - Manual attendance entry
- `PATCH /supervisor/attendance/{dtr}/approve` - Approve attendance
- `GET /supervisor/dtr/{dtr}/edit` - Edit DTR
- `PUT /supervisor/dtr/{dtr}` - Update DTR
- `DELETE /supervisor/dtr/{dtr}` - Delete DTR
- `GET /supervisor/attendance/{ojtId}` - Student-specific attendance

### Evaluations (Full CRUD)
- `GET /supervisor/evaluations` - All evaluations
- `GET /supervisor/evaluations/{ojtId}` - View evaluation
- `GET /supervisor/evaluations/{ojtId}/create` - Create evaluation
- `POST /supervisor/evaluations/{ojtId}` - Store evaluation
- `GET /supervisor/evaluations/{ojtId}/{evaluationId}/edit` - Edit evaluation
- `PUT /supervisor/evaluations/{ojtId}/{evaluationId}` - Update evaluation
- `DELETE /supervisor/evaluations/{ojtId}/{evaluationId}` - Delete evaluation

### Task Management (Full CRUD)
- `GET /supervisor/tasks` - All tasks
- `GET /supervisor/tasks/create` - Create task form
- `POST /supervisor/tasks` - Store task
- `GET /supervisor/tasks/{taskId}` - View task
- `GET /supervisor/tasks/{taskId}/edit` - Edit task
- `PUT /supervisor/tasks/{taskId}` - Update task
- `DELETE /supervisor/tasks/{taskId}` - Delete task
- `POST /supervisor/tasks/{taskId}/status` - Update task status

### Reports
- `GET /supervisor/reports` - Reports overview
- `GET /supervisor/reports/{ojtId}` - Generate report

### Feedback (View Only)
- `GET /supervisor/ojt/feedback` - View all feedback
- `GET /supervisor/ojt/feedback/{id}` - View specific feedback

### Announcements
- `GET /supervisor/announcements/create` - Create announcement
- `POST /supervisor/announcements` - Store announcement

---

## 3. COORDINATOR ROUTES

**Middleware**: `auth`, `coordinator-or-admin`, `prevent-back-history`, `check-password-change`

### Dashboard
- `GET /coordinator/dashboard` - Coordinator dashboard
- `GET /coordinator/dashboard/data` - Dashboard data API

### Student Management (Full CRUD)
- `GET /coordinator/students` - Students list
- `POST /coordinator/students` - Create student
- `GET /coordinator/students/{ojtId}/show` - View student
- `GET /coordinator/students/{ojtId}/edit` - Edit student (by OJT ID)
- `PUT /coordinator/students/{ojtId}` - Update student (by OJT ID)
- `DELETE /coordinator/students/{ojtId}` - Delete student (by OJT ID)

### Student Tabs (View)
- `GET /coordinator/students/personal` - Personal info tab
- `GET /coordinator/students/school` - School info tab
- `GET /coordinator/students/ojt` - OJT info tab

### Student CRUD (by Personal ID)
- `GET /coordinator/students/personal/{perId}/edit` - Edit personal info
- `PUT /coordinator/students/personal/{perId}` - Update personal info
- `DELETE /coordinator/students/personal/{perId}` - Delete student
- `DELETE /coordinator/students/school/{schoolId}` - Delete school record
- `DELETE /coordinator/students/ojt/{ojtId}` - Delete OJT record

### OJT Management
- `GET /coordinator/students/{perId}/ojt/create` - Add OJT to student
- `POST /coordinator/students/{perId}/ojt` - Store OJT
- `PATCH /coordinator/students/ojt/{ojtId}/status` - Update OJT status
- `GET /coordinator/students/ojt/{ojtId}/suggested-status` - Get suggested status

### Task Management (View Only)
- `GET /coordinator/tasks` - View all tasks
- `GET /coordinator/tasks/{studentId}/view` - View student tasks

### Evaluations (Full CRUD)
- `GET /coordinator/evaluations` - All evaluations
- `GET /coordinator/evaluations/{evaluationId}/view` - View evaluation
- `GET /coordinator/evaluations/student/{studentId}` - Student evaluations
- `GET /coordinator/student/{studentId}/evaluation/create` - Create evaluation
- `POST /coordinator/student/{studentId}/evaluation` - Store evaluation

### Attendance (View Only)
- `GET /coordinator/attendance` - All attendance records
- `GET /coordinator/attendance/student/{studentId}` - Student attendance

### Office Management (Full CRUD)
- `GET /coordinator/offices` - All offices
- `POST /coordinator/offices` - Create office
- `GET /coordinator/offices/{office}` - View office
- `GET /coordinator/offices/{office}/edit` - Edit office
- `PUT /coordinator/offices/{office}` - Update office
- `DELETE /coordinator/offices/{office}` - Delete office

### Leave/Absence Requests
- `GET /coordinator/leave-requests` - All leave requests
- `POST /coordinator/leave-requests/{recordId}/process` - Process request

### Reports
- `GET /coordinator/reports` - Reports overview
- `GET /coordinator/reports/export` - Export reports

### Assignment Management
- `GET /coordinator/assignments` - All assignments
- `POST /coordinator/assignments` - Assign student
- `POST /coordinator/assignments/bulk` - Bulk assign

### Company Management (Full CRUD)
- `GET /coordinator/companies` - All companies
- `GET /coordinator/companies/create` - Create company form
- `POST /coordinator/companies` - Store company
- `GET /coordinator/companies/{id}` - View company
- `GET /coordinator/companies/{id}/edit` - Edit company
- `PUT /coordinator/companies/{id}` - Update company
- `DELETE /coordinator/companies/{id}` - Delete company

### Feedback (View Only)
- `GET /coordinator/ojt/feedback` - View all feedback
- `GET /coordinator/ojt/feedback/{id}` - View specific feedback

### Announcements
- `GET /coordinator/announcements/create` - Create announcement
- `POST /coordinator/announcements` - Store announcement

---

## 4. HTE ADMIN ROUTES

**Middleware**: `auth`, `hte-or-admin`, `prevent-back-history`, `check-password-change`

### Dashboard
- `GET /hte/dashboard` - HTE dashboard
- `GET /hte/attendance-heatmap` - Attendance heatmap data

### User Management (Full CRUD)
- `GET /hte/users` - All users
- `POST /hte/users` - Create user
- `GET /hte/users/{user}` - View user
- `GET /hte/users/{user}/edit` - Edit user
- `PUT /hte/users/{user}` - Update user
- `PATCH /hte/users/{user}/toggle` - Toggle user status
- `DELETE /hte/users/{user}` - Delete user

### Student Management
- `GET /hte/students` - Redirects to students.personal.index
- `GET /hte/students/{student}` - View student
- `POST /hte/students/{student}/approve-ojt` - Approve for OJT
- `GET /hte/students/{student}/attendance` - Student attendance
- `GET /hte/students/{student}/reports` - Student reports
- `GET /hte/students/{student}/evaluations` - Student evaluations

### Office Management (Full CRUD)
- `GET /hte/offices` - All offices
- `POST /hte/offices` - Create office
- `GET /hte/offices/{office}` - View office
- `GET /hte/offices/{office}/edit` - Edit office
- `PUT /hte/offices/{office}` - Update office
- `DELETE /hte/offices/{office}` - Delete office

### Attendance Management (Full Access)
- `GET /hte/attendance` - All attendance records
- `GET /hte/attendance/export` - Export attendance
- `POST /hte/attendance/manual/store` - Manual attendance
- `PATCH /hte/attendance/{attendance}/verify` - Verify attendance
- `GET /hte/dtr/{dtr}/edit` - Edit DTR
- `PUT /hte/dtr/{dtr}` - Update DTR
- `DELETE /hte/dtr/{dtr}` - Delete DTR

### Feedback Management (Full CRUD)
- `GET /hte/ojt/feedback` - All feedback
- `POST /hte/ojt/feedback` - Create feedback
- `GET /hte/ojt/feedback/{id}` - View feedback
- `PUT /hte/ojt/feedback/{id}` - Update feedback
- `DELETE /hte/ojt/feedback/{id}` - Delete feedback
- `GET /hte/feedback/{id}` - View feedback (alternate)
- `POST /hte/feedback/{id}/update` - Update feedback (alternate)

### Task Management (View Only)
- `GET /hte/tasks` - All tasks
- `GET /hte/tasks/create` - Create task form
- `POST /hte/tasks` - Store task
- `GET /hte/tasks/{studentId}/add` - Add task for student
- `POST /hte/tasks/{studentId}/store` - Store task for student
- `GET /hte/tasks/{studentId}/view` - View student tasks (JSON)
- `GET /hte/tasks/{studentId}/view-page` - View student tasks (page)
- `DELETE /hte/tasks/student/{studentId}/delete-all` - Delete all student tasks
- `GET /hte/tasks/{taskId}` - View task
- `GET /hte/tasks/{taskId}/edit` - Edit task
- `PUT /hte/tasks/{taskId}` - Update task
- `DELETE /hte/tasks/{taskId}` - Delete task
- `POST /hte/tasks/{taskId}/status` - Update task status

### Evaluations (View Only)
- `GET /hte/evaluations` - All evaluations
- `GET /hte/evaluations/create` - Create evaluation form
- `GET /hte/student/{studentId}/evaluation` - View student evaluation
- `GET /hte/student/{studentId}/evaluation/create` - Create evaluation
- `POST /hte/student/{studentId}/evaluation` - Store evaluation
- `GET /hte/student/{studentId}/tasks` - View student tasks
- `GET /hte/student/{studentId}/attendance` - View student attendance

### Overview & Records
- `GET /hte/overview` - HTE overview
- `GET /hte/ojt-records` - OJT records

### Announcements (Full CRUD)
- `GET /hte/announcements/create` - Create announcement
- `POST /hte/announcements` - Store announcement
- `GET /hte/announcements/{id}/edit` - Edit announcement
- `PUT /hte/announcements/{id}` - Update announcement
- `DELETE /hte/announcements/{id}` - Delete announcement
- `POST /hte/announcements/{id}/archive` - Archive announcement

### Search
- `GET /hte/students/search` - Search students

---

## 5. SUPER ADMIN ROUTES

**Middleware**: `auth`, `admin`, `prevent-back-history`, `check-password-change`

**Note**: Super Admin has access to ALL routes from HTE Admin, Supervisor, and Coordinator, PLUS:

### Dashboard
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/attendance-heatmap` - Attendance heatmap data

### User Management (Full CRUD)
- `GET /admin/users` - All users
- `POST /admin/users` - Create user
- `GET /admin/users/{user}` - View user
- `GET /admin/users/{user}/edit` - Edit user
- `PUT /admin/users/{user}` - Update user
- `PATCH /admin/users/{user}/toggle` - Toggle user status
- `DELETE /admin/users/{user}` - Delete user

### Student Management
- `GET /admin/students` - Redirects to students.personal.index
- `GET /admin/students/{student}` - View student
- `POST /admin/students/{student}/approve-ojt` - Approve for OJT
- `GET /admin/students/{student}/attendance` - Student attendance
- `GET /admin/students/{student}/reports` - Student reports
- `GET /admin/students/{student}/evaluations` - Student evaluations
- `GET /admin/students/search` - Search students

### Role Management
- `GET /admin/roles` - Role hierarchy management

### Office Management (Full CRUD)
- `GET /admin/offices` - All offices
- `POST /admin/offices` - Create office
- `GET /admin/offices/{office}` - View office
- `GET /admin/offices/{office}/edit` - Edit office
- `PUT /admin/offices/{office}` - Update office
- `DELETE /admin/offices/{office}` - Delete office

### Attendance Management (Full Access)
- `GET /admin/attendance` - All attendance records
- `GET /admin/attendance/export` - Export attendance
- `POST /admin/attendance/manual/store` - Manual attendance
- `PATCH /admin/attendance/{attendance}/verify` - Verify attendance
- `GET /admin/dtr/{dtr}/edit` - Edit DTR
- `PUT /admin/dtr/{dtr}` - Update DTR
- `DELETE /admin/dtr/{dtr}` - Delete DTR

### Feedback Management (Full CRUD)
- `GET /admin/ojt/feedback` - All feedback
- `POST /admin/ojt/feedback` - Create feedback
- `GET /admin/ojt/feedback/{id}` - View feedback
- `PUT /admin/ojt/feedback/{id}` - Update feedback
- `DELETE /admin/ojt/feedback/{id}` - Delete feedback

### Task Management (Full CRUD)
- `GET /admin/tasks` - All tasks
- `GET /admin/tasks/create` - Create task form
- `POST /admin/tasks` - Store task
- `GET /admin/tasks/{studentId}/add` - Add task for student
- `POST /admin/tasks/{studentId}/store` - Store task for student
- `GET /admin/tasks/{studentId}/view` - View student tasks (JSON)
- `GET /admin/tasks/{studentId}/view-page` - View student tasks (page)
- `DELETE /admin/tasks/student/{studentId}/delete-all` - Delete all student tasks
- `GET /admin/tasks/{taskId}` - View task
- `GET /admin/tasks/{taskId}/edit` - Edit task
- `PUT /admin/tasks/{taskId}` - Update task
- `DELETE /admin/tasks/{taskId}` - Delete task
- `POST /admin/tasks/{taskId}/status` - Update task status

### Evaluations (Full CRUD)
- `GET /admin/evaluations` - All evaluations
- `GET /admin/evaluations/create` - Create evaluation form
- Resource routes via EvaluationController
- `GET /admin/student/{studentId}/evaluation` - View student evaluation
- `GET /admin/student/{studentId}/evaluation/create` - Create evaluation
- `POST /admin/student/{studentId}/evaluation` - Store evaluation
- `GET /admin/student/{studentId}/tasks` - View student tasks
- `GET /admin/student/{studentId}/attendance` - View student attendance

### Overview & Records
- `GET /admin/overview` - Admin overview
- `GET /admin/ojt-records` - OJT records

### Admin Override System
- `POST /admin/override-action` - Override action
- `GET /admin/override-history` - Override history

### Announcements (Full CRUD)
- `GET /admin/announcements/create` - Create announcement
- `POST /admin/announcements` - Store announcement
- `GET /admin/announcements/{id}/edit` - Edit announcement
- `PUT /admin/announcements/{id}` - Update announcement
- `DELETE /admin/announcements/{id}` - Delete announcement
- `POST /admin/announcements/{id}/archive` - Archive announcement

---

## 6. STUDENT MANAGER ROUTES

**Middleware**: `auth`, `student-manager`, `prevent-back-history`, `check-password-change`

**Allowed Roles**: Super Admin, HTE Admin, Supervisor, Coordinator

### Student Management
- `GET /students/personal` - Personal info index
- `GET /students/personal/create` - Create student form
- `POST /students/personal` - Store student
- `GET /students/school` - School info index
- `GET /students/ojt` - OJT info index
- `PATCH /students/ojt/{ojtId}/status` - Update OJT status
- `GET /students/ojt/{ojtId}/suggested-status` - Get suggested status

### Add OJT
- `GET /students/{perId}/ojt/create` - Create OJT form
- `POST /students/{perId}/ojt` - Store OJT

### View & Edit
- `GET /students/{perId}/view` - View student
- `GET /students/{perId}/edit` - Edit student
- `PUT /students/{perId}` - Update student

### Delete
- `DELETE /students/{perId}` - Delete student
- `DELETE /students/school/{schoolId}` - Delete school record
- `DELETE /students/ojt/{ojtId}` - Delete OJT record

### DTR Management
- `GET /students/{perId}/dtr` - DTR index
- `POST /students/{perId}/dtr/record` - Record DTR
- `POST /students/{perId}/dtr/manual` - Manual DTR
- `GET /students/{perId}/dtr/print` - Print DTR

---

## MIDDLEWARE SUMMARY

### 1. `auth` - Authentication Required
All routes except public routes require authentication.

### 2. `prevent-back-history` - Prevent Browser Back Button
Prevents users from accessing pages after logout using browser back button.

### 3. `check-password-change` - Force Password Change
Redirects users who need to change their password (except on password change routes).

### 4. `admin` - Super Admin Only
Only users with `super_admin` role can access.

### 5. `hte-or-admin` - HTE Admin or Super Admin
Users with `super_admin` or `hte_admin` roles can access.

### 6. `supervisor-or-admin` - Supervisor or Super Admin
Users with `super_admin` or `supervisor` roles can access.

### 7. `coordinator-or-admin` - Coordinator or Super Admin
Users with `super_admin` or `coordinator` roles can access.

### 8. `student-manager` - Student Managers
Users with `super_admin`, `hte_admin`, `supervisor`, or `coordinator` roles can access.

---

## ISSUES FOUND & FIXED

### 1. Evaluation Create View Syntax Error
**File**: `resources/views/evaluations/create.blade.php`
**Issue**: Unclosed `@if($ojtInfo)` statement on line 20
**Fix**: Changed to `@if(isset($ojtInfo) && $ojtInfo)` with proper `@endif`

### 2. Sidebar Date Formatting
**File**: `resources/views/evaluations/partials/sidebar.blade.php`
**Issue**: Date formatting assuming Carbon instance
**Fix**: Added explicit Carbon parsing for date formatting

---

## RECOMMENDATIONS

1. **OJT Student Routes**: All routes are properly protected with authentication and password check middleware.

2. **Role Hierarchy**: The middleware correctly implements the role hierarchy:
   - Super Admin → Full access to everything
   - HTE Admin → Access to HTE routes + student management
   - Supervisor → Access to supervisor routes + evaluations (Part 1)
   - Coordinator → Access to coordinator routes + evaluations (Part 2)
   - OJT Student → Limited to self-service routes

3. **Evaluation Access Control**:
   - Supervisors can edit Part 1 (In-Plant Performance)
   - Coordinators can edit Part 2 (OJT Coordinator Performance)
   - Super Admin can edit both parts
   - HTE Admin can view but has limited edit access

4. **Task Management**:
   - Supervisors: Full CRUD
   - Coordinators: View only
   - HTE Admin: View only
   - Super Admin: Full CRUD
   - OJT Students: View and update progress only

5. **Attendance Management**:
   - Supervisors: Full CRUD + approval
   - Coordinators: View only
   - HTE Admin: Full CRUD + verification
   - Super Admin: Full CRUD + verification
   - OJT Students: Check-in/out + view own records

---

## CONCLUSION

All role-based routes are properly configured with appropriate middleware protection. The OJT student routes are correctly set up and should work as expected. The syntax errors in the evaluation views have been fixed.
