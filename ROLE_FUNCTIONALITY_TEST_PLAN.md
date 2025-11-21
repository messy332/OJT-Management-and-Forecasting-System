# Role Functionality Test Plan
**Date:** November 22, 2025
**Purpose:** Comprehensive testing of all role functionalities

---

## Test Execution Summary

### Roles to Test
1. ✅ Super Admin
2. ✅ HTE Admin
3. ✅ Coordinator
4. ✅ Supervisor
5. ✅ OJT Student

---

## 1. SUPER ADMIN ROLE TESTS

### Access Control
- [ ] Can access `/admin/dashboard`
- [ ] Can access all admin routes
- [ ] Can access HTE routes (via hte-or-admin middleware)
- [ ] Can access Supervisor routes (via supervisor-or-admin middleware)
- [ ] Can access Coordinator routes (via coordinator-or-admin middleware)
- [ ] Can access student management routes

### User Management
- [ ] View all users at `/admin/users`
- [ ] Create user (any role) - POST `/admin/users`
- [ ] Edit user - GET `/admin/users/{user}/edit`
- [ ] Update user - PUT `/admin/users/{user}`
- [ ] Toggle user status - PATCH `/admin/users/{user}/toggle`
- [ ] Delete user - DELETE `/admin/users/{user}`

### Student Management
- [ ] View students - GET `/students/personal`
- [ ] Create student via StudentsController
- [ ] Edit student information
- [ ] Delete student
- [ ] Approve student for OJT

### Office Management
- [ ] View offices - GET `/admin/offices`
- [ ] Create office - POST `/admin/offices`
- [ ] Edit office - GET `/admin/offices/{office}/edit`
- [ ] Update office - PUT `/admin/offices/{office}`
- [ ] Delete office - DELETE `/admin/offices/{office}`

### Attendance Management
- [ ] View all attendance - GET `/admin/attendance`
- [ ] Export attendance - GET `/admin/attendance/export`
- [ ] Add manual attendance - POST `/admin/attendance/manual/store`
- [ ] Verify attendance - PATCH `/admin/attendance/{attendance}/verify`
- [ ] Edit DTR - GET `/admin/dtr/{dtr}/edit`
- [ ] Update DTR - PUT `/admin/dtr/{dtr}`
- [ ] Delete DTR - DELETE `/admin/dtr/{dtr}`

### Task Management
- [ ] View all tasks - GET `/admin/tasks`
- [ ] Create task - POST `/admin/tasks`
- [ ] Edit task - GET `/admin/tasks/{taskId}/edit`
- [ ] Update task - PUT `/admin/tasks/{taskId}`
- [ ] Delete task - DELETE `/admin/tasks/{taskId}`
- [ ] Update task status - POST `/admin/tasks/{taskId}/status`

### Announcements
- [ ] Create announcement - POST `/admin/announcements`
- [ ] Edit announcement - GET `/admin/announcements/{id}/edit`
- [ ] Update announcement - PUT `/admin/announcements/{id}`
- [ ] Delete announcement - DELETE `/admin/announcements/{id}`
- [ ] Archive announcement - POST `/admin/announcements/{id}/archive`

---

## 2. HTE ADMIN ROLE TESTS

### Access Control
- [ ] Can access `/hte/dashboard`
- [ ] Can access HTE routes
- [ ] CANNOT access pure admin routes (without hte-or-admin)
- [ ] CANNOT access supervisor routes (without permission)
- [ ] CANNOT access coordinator routes (without permission)

### User Management (Supervisors Only)
- [ ] View supervisors - GET `/hte/users` (filtered)
- [ ] Create supervisor - POST `/hte/users` (role_id must be supervisor)
- [ ] Edit supervisor - GET `/hte/users/{user}/edit`
- [ ] Update supervisor - PUT `/hte/users/{user}`
- [ ] Toggle supervisor status - PATCH `/hte/users/{user}/toggle`
- [ ] Delete supervisor - DELETE `/hte/users/{user}`
- [ ] CANNOT create coordinators
- [ ] CANNOT create other HTE admins

### Student Management (Assigned Only)
- [ ] View assigned students - GET `/students/personal` (filtered by created_by_hte_admin_id)
- [ ] View student details - GET `/hte/students/{student}`
- [ ] Approve student for OJT - POST `/hte/students/{student}/approve-ojt`
- [ ] View student attendance - GET `/hte/students/{student}/attendance`

### Office Management
- [ ] View offices - GET `/hte/offices`
- [ ] Create office - POST `/hte/offices`
- [ ] Edit office - GET `/hte/offices/{office}/edit`
- [ ] Update office - PUT `/hte/offices/{office}`
- [ ] Delete office - DELETE `/hte/offices/{office}`

### Attendance Management
- [ ] View attendance (assigned students) - GET `/hte/attendance`
- [ ] Export attendance - GET `/hte/attendance/export`
- [ ] Add manual attendance - POST `/hte/attendance/manual/store`
- [ ] Verify attendance - PATCH `/hte/attendance/{attendance}/verify`
- [ ] Edit DTR - GET `/hte/dtr/{dtr}/edit`
- [ ] Update DTR - PUT `/hte/dtr/{dtr}`
- [ ] Delete DTR - DELETE `/hte/dtr/{dtr}`

### Task Management
- [ ] View tasks (assigned students) - GET `/hte/tasks`
- [ ] Create task - POST `/hte/tasks`
- [ ] Edit task - GET `/hte/tasks/{taskId}/edit`
- [ ] Update task - PUT `/hte/tasks/{taskId}`
- [ ] Delete task - DELETE `/hte/tasks/{taskId}`

### Announcements
- [ ] Create announcement - POST `/hte/announcements`
- [ ] Edit announcement - GET `/hte/announcements/{id}/edit`
- [ ] Update announcement - PUT `/hte/announcements/{id}`
- [ ] Delete announcement - DELETE `/hte/announcements/{id}`

---

## 3. COORDINATOR ROLE TESTS

### Access Control
- [ ] Can access `/coordinator/dashboard`
- [ ] Can access coordinator routes
- [ ] CANNOT access admin routes
- [ ] CANNOT access HTE routes
- [ ] CANNOT access supervisor routes

### Student Management (CRUD)
- [ ] View students - GET `/students/personal`
- [ ] Create student - POST via StudentsController
- [ ] Edit student - GET `/coordinator/students/{student}/edit`
- [ ] Update student - PUT `/coordinator/students/{student}`
- [ ] Delete student - DELETE `/coordinator/students/{student}`
- [ ] View student details

### Task Management (VIEW ONLY)
- [ ] View tasks - GET `/coordinator/tasks`
- [ ] View student tasks
- [ ] Filter tasks
- [ ] CANNOT create tasks
- [ ] CANNOT edit tasks
- [ ] CANNOT delete tasks

### Attendance Management (VIEW ONLY)
- [ ] View attendance - GET `/coordinator/attendance`
- [ ] View attendance summary
- [ ] CANNOT approve attendance
- [ ] CANNOT edit attendance
- [ ] CANNOT delete attendance

### Office Management (VIEW ONLY)
- [ ] View offices - GET `/coordinator/offices`
- [ ] CANNOT create offices
- [ ] CANNOT edit offices
- [ ] CANNOT delete offices

---

## 4. SUPERVISOR ROLE TESTS

### Access Control
- [ ] Can access `/supervisor/dashboard`
- [ ] Can access supervisor routes
- [ ] CANNOT access admin routes
- [ ] CANNOT access HTE routes
- [ ] CANNOT access coordinator routes

### Student Management (Assigned Students)
- [ ] View assigned students - GET `/supervisor/students`
- [ ] View personal tab - GET `/supervisor/students/personal`
- [ ] View school tab - GET `/supervisor/students/school`
- [ ] View OJT tab - GET `/supervisor/students/ojt`
- [ ] View student details - GET `/supervisor/students/{ojtId}`
- [ ] View student attendance - GET `/supervisor/students/{ojtId}/attendance`

### Attendance Management (FULL ACCESS)
- [ ] View attendance - GET `/supervisor/attendance`
- [ ] Add manual attendance - POST `/supervisor/attendance/manual/store`
- [ ] Approve attendance - PATCH `/supervisor/attendance/{dtr}/approve`
- [ ] Edit DTR - GET `/supervisor/dtr/{dtr}/edit`
- [ ] Update DTR - PUT `/supervisor/dtr/{dtr}`
- [ ] Delete DTR - DELETE `/supervisor/dtr/{dtr}`

### Task Management (FULL ACCESS)
- [ ] View tasks - GET `/supervisor/tasks`
- [ ] Create task - POST `/supervisor/tasks`
- [ ] Edit task - GET `/supervisor/tasks/{taskId}/edit`
- [ ] Update task - PUT `/supervisor/tasks/{taskId}`
- [ ] Delete task - DELETE `/supervisor/tasks/{taskId}`
- [ ] Update task status - POST `/supervisor/tasks/{taskId}/status`

---

## 5. OJT STUDENT ROLE TESTS

### Access Control
- [ ] Can access `/ojt/dashboard`
- [ ] Can access OJT student routes
- [ ] CANNOT access admin routes
- [ ] CANNOT access HTE routes
- [ ] CANNOT access supervisor routes
- [ ] CANNOT access coordinator routes

### Profile Management
- [ ] View profile - GET `/ojt/profile`
- [ ] Edit profile - GET `/ojt/profile/edit`
- [ ] Update profile - PUT `/ojt/profile/update`
- [ ] Change password - POST `/students/password/change`

### Attendance Management (Self-Service)
- [ ] View attendance - GET `/ojt/attendance`
- [ ] View attendance list - GET `/ojt/attendance/list`
- [ ] Check-in - GET `/ojt/attendance/checkin`
- [ ] Store check-in - POST `/ojt/attendance/checkin`
- [ ] Store check-out - POST `/ojt/attendance/checkout`
- [ ] Submit attendance request - POST `/ojt/attendance/request`
- [ ] Print attendance - GET `/ojt/attendance/print`

### Task Management (View & Update)
- [ ] View tasks - GET `/ojt/tasks`
- [ ] Update task - POST `/ojt/tasks/{taskId}/update`
- [ ] Complete task - POST `/ojt/tasks/{taskId}/complete`

### Communication
- [ ] View announcements - GET `/announcements`
- [ ] View announcement details - GET `/announcements/{id}`
- [ ] View requests - GET `/ojt/requests`
- [ ] Submit request - POST `/ojt/requests`
- [ ] View request details - GET `/ojt/requests/{requestId}`

---

## 6. MIDDLEWARE TESTS

### AdminMiddleware
- [ ] Allows super_admin role
- [ ] Blocks all other roles
- [ ] Returns 403 for unauthorized access

### HteOrAdminMiddleware
- [ ] Allows super_admin role
- [ ] Allows hte_admin role
- [ ] Blocks all other roles

### SupervisorOrAdminMiddleware
- [ ] Allows super_admin role
- [ ] Allows supervisor role
- [ ] Blocks all other roles

### CoordinatorOrAdminMiddleware
- [ ] Allows super_admin role
- [ ] Allows coordinator role
- [ ] Blocks all other roles

### StudentManagerMiddleware
- [ ] Allows super_admin role
- [ ] Allows hte_admin role
- [ ] Allows supervisor role
- [ ] Allows coordinator role
- [ ] Blocks ojt_student role

### CheckPasswordChange
- [ ] Redirects to password change if must_change_password = true
- [ ] Redirects to password change if is_default_password = true
- [ ] Allows access if password changed

### PreventBackHistory
- [ ] Sets cache control headers
- [ ] Prevents browser back button after logout

---

## 7. DATABASE RELATIONSHIP TESTS

### User Model
- [ ] belongsTo Role
- [ ] belongsTo HTE Admin (created_by_hte_admin_id)
- [ ] belongsTo Coordinator (coordinator_id)
- [ ] hasMany Supervisors (for HTE Admin)
- [ ] hasMany HTE Admins (for Coordinator)
- [ ] Helper methods work (isSuperAdmin, isHteAdmin, etc.)

### Personal Information
- [ ] hasOne School Information
- [ ] Cascade delete works

### School Information
- [ ] belongsTo Personal Information
- [ ] hasOne OJT Information
- [ ] Cascade delete works

### OJT Information
- [ ] belongsTo School Information
- [ ] hasMany Daily Time Records
- [ ] hasMany Tasks
- [ ] Cascade delete works

### Daily Time Record
- [ ] belongsTo OJT Information
- [ ] Stores check-in/check-out times
- [ ] Calculates hours worked

### Task
- [ ] belongsTo Student (via student_id)
- [ ] Tracks status (pending, in_progress, completed)
- [ ] Stores supervisor feedback

---

## 8. CONTROLLER METHOD TESTS

### AdminController
- [ ] dashboard() - Shows admin dashboard
- [ ] manageUsers() - Lists all users
- [ ] createUser() - Creates new user
- [ ] updateUser() - Updates user
- [ ] deleteUser() - Deletes user
- [ ] manageOffices() - Lists offices
- [ ] attendanceRecords() - Shows all attendance
- [ ] allTasks() - Shows all tasks

### HteController
- [ ] dashboard() - Shows HTE dashboard
- [ ] manageUsers() - Lists supervisors only
- [ ] createUser() - Creates supervisor only
- [ ] attendanceRecords() - Shows assigned students attendance
- [ ] allTasks() - Shows assigned students tasks

### CoordinatorController
- [ ] dashboard() - Shows coordinator dashboard
- [ ] students() - Lists assigned students
- [ ] tasks() - Shows tasks (VIEW ONLY)
- [ ] attendance() - Shows attendance (VIEW ONLY)
- [ ] offices() - Shows offices (VIEW ONLY)

### SupervisorController
- [ ] dashboard() - Shows supervisor dashboard
- [ ] students() - Lists assigned students
- [ ] attendanceRecords() - Full attendance management
- [ ] tasks() - Full task management
- [ ] storeManualAttendance() - Adds manual attendance
- [ ] approveAttendance() - Approves attendance

### StudentsController
- [ ] studentDashboard() - OJT student dashboard
- [ ] showOjtProfile() - Shows profile
- [ ] updateOjtProfile() - Updates profile
- [ ] studentAttendance() - Shows attendance
- [ ] storeCheckin() - Records check-in
- [ ] storeCheckout() - Records check-out
- [ ] studentTasks() - Shows tasks
- [ ] updateStudentTask() - Updates task
- [ ] completeTask() - Marks task complete

---

## 9. VIEW TESTS

### Admin Views
- [ ] admin.dashboard
- [ ] admin.users.index
- [ ] admin.offices.index
- [ ] admin.attendance.index
- [ ] admin.tasks.index

### HTE Views
- [ ] hte.dashboard
- [ ] hte.users.index
- [ ] hte.attendance.index
- [ ] hte.tasks.index

### Coordinator Views
- [ ] coordinator.dashboard
- [ ] coordinator.students.index
- [ ] coordinator.tasks
- [ ] coordinator.attendance.index
- [ ] coordinator.offices

### Supervisor Views
- [ ] supervisor.dashboard
- [ ] supervisor.students.personal
- [ ] supervisor.students.school
- [ ] supervisor.students.ojt
- [ ] supervisor.attendance.index
- [ ] supervisor.tasks

### OJT Student Views
- [ ] ojt.dashboard (students.dashboard)
- [ ] ojt.profile.show
- [ ] ojt.profile.edit
- [ ] ojt.attendance.index
- [ ] ojt.attendance.detail
- [ ] ojt.tasks

---

## 10. SECURITY TESTS

### Authentication
- [ ] Unauthenticated users redirected to login
- [ ] Authenticated users can access allowed routes
- [ ] Session management works correctly

### Authorization
- [ ] Role-based access control enforced
- [ ] Middleware blocks unauthorized access
- [ ] 403 errors for forbidden routes

### Password Security
- [ ] Passwords hashed with bcrypt
- [ ] Default password forces change
- [ ] Password change validation works
- [ ] Password history tracked

### Data Isolation
- [ ] HTE Admin sees only assigned students
- [ ] Supervisor sees only assigned students
- [ ] Coordinator sees only assigned students
- [ ] Students see only own data

---

## 11. INTEGRATION TESTS

### Student Creation Flow
1. [ ] Create personal information
2. [ ] Create school information
3. [ ] Create OJT information
4. [ ] Create user account
5. [ ] Assign role
6. [ ] Set default password
7. [ ] Link relationships

### Attendance Flow
1. [ ] Student checks in
2. [ ] System records time
3. [ ] Student checks out
4. [ ] System calculates hours
5. [ ] Supervisor approves
6. [ ] Record finalized

### Task Flow
1. [ ] Supervisor creates task
2. [ ] Task assigned to student
3. [ ] Student views task
4. [ ] Student updates progress
5. [ ] Student completes task
6. [ ] Supervisor reviews

---

## 12. PERFORMANCE TESTS

### Database Queries
- [ ] N+1 query problems identified
- [ ] Eager loading used where appropriate
- [ ] Indexes on foreign keys
- [ ] Query optimization

### Page Load Times
- [ ] Dashboard loads < 2 seconds
- [ ] Student list loads < 3 seconds
- [ ] Attendance records load < 3 seconds
- [ ] Task list loads < 2 seconds

---

## Test Execution Commands

```bash
# Run all tests
php artisan test

# Test specific feature
php artisan test --filter=RoleTest

# Test with coverage
php artisan test --coverage

# Check routes
php artisan route:list

# Check middleware
php artisan route:list --columns=uri,name,middleware

# Verify database
php artisan db:show
php artisan migrate:status
```

---

## Expected Results

### All Roles Should:
✅ Access their designated routes
✅ See appropriate dashboard
✅ Perform allowed actions
✅ Be blocked from unauthorized routes
✅ See filtered data based on permissions

### System Should:
✅ Enforce role-based access control
✅ Maintain data integrity
✅ Prevent unauthorized access
✅ Log important actions
✅ Handle errors gracefully

---

## Issues to Watch For

⚠️ **Common Problems:**
- Middleware not registered in bootstrap/app.php
- Routes not protected by middleware
- Missing role checks in controllers
- Data leakage between roles
- Broken relationships
- Missing validation
- SQL injection vulnerabilities
- XSS vulnerabilities

---

## Next Steps

1. ✅ Review this test plan
2. ⏳ Run automated tests
3. ⏳ Perform manual testing
4. ⏳ Document findings
5. ⏳ Fix identified issues
6. ⏳ Re-test after fixes
7. ⏳ Mark checklist complete

---

**Test Status:** Ready for Execution
**Last Updated:** November 22, 2025
