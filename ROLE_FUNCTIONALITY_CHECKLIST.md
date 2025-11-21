# OJT System - Role Functionality Checklist
**Date:** November 22, 2025
**Purpose:** Complete functionality verification before recreating OJT student

---

## 🎓 OJT STUDENT ROLE

### Dashboard & Profile
- [ ] View personal dashboard with OJT overview
- [ ] View/edit personal profile information
- [ ] Change password (first-time and regular)
- [ ] View OJT status and progress

### Attendance Management
- [ ] Check-in (AM/PM sessions)
- [ ] Check-out (AM/PM sessions)
- [ ] View attendance history
- [ ] View attendance detail page
- [ ] Submit attendance correction requests
- [ ] Print attendance records

### Task Management
- [ ] View assigned tasks
- [ ] Update task progress
- [ ] Mark tasks as complete
- [ ] Submit task completion

### Communication
- [ ] View announcements
- [ ] Submit requests to supervisor/coordinator
- [ ] View request status

### Reports
- [ ] View personal OJT reports
- [ ] View profile summary
- [ ] View OJT overview

---

## 👨‍💼 SUPERVISOR ROLE

### Dashboard
- [ ] View supervisor dashboard
- [ ] See assigned students metrics
- [ ] View pending approvals count
- [ ] View task statistics
- [ ] View evaluation statistics

### Student Management
- [ ] View assigned students (Personal tab)
- [ ] View assigned students (School tab)
- [ ] View assigned students (OJT tab)
- [ ] View student details
- [ ] View student attendance
- [ ] Search/filter students

### Attendance Management
- [ ] View all attendance records (assigned students)
- [ ] Approve/reject attendance
- [ ] Add manual attendance entries
- [ ] Edit DTR records
- [ ] Update DTR records
- [ ] Delete DTR records
- [ ] View student-specific attendance

### Task Management
- [ ] View all tasks (assigned students)
- [ ] Create new tasks
- [ ] Assign tasks to students
- [ ] Edit tasks
- [ ] Update task status
- [ ] Delete tasks
- [ ] View task details
- [ ] Provide supervisor feedback

### Evaluation Management (DISABLED - Coming Soon)
- [ ] View evaluations
- [ ] Create evaluations
- [ ] Edit evaluations
- [ ] Update evaluations

---

## 🎯 COORDINATOR ROLE

### Dashboard
- [ ] View coordinator dashboard
- [ ] See student metrics (total, ongoing, pending, completed)
- [ ] View active supervisors count
- [ ] View partner companies count
- [ ] View recent activities
- [ ] View attendance summary
- [ ] View skills statistics
- [ ] View office distribution
- [ ] View status distribution
- [ ] View task statistics
- [ ] View evaluation statistics

### Student Management (CRUD)
- [ ] View students (Personal tab)
- [ ] View students (School tab)
- [ ] View students (OJT tab)
- [ ] Create new students
- [ ] Assign students to HTE Admin
- [ ] Edit student information
- [ ] Update student OJT status
- [ ] Delete students
- [ ] View student details
- [ ] Search/filter students

### Task Management (VIEW ONLY)
- [ ] View all tasks (coordinator's students)
- [ ] View student-specific tasks
- [ ] Filter tasks by status/office
- [ ] Search tasks
- [ ] **CANNOT** create tasks
- [ ] **CANNOT** edit tasks
- [ ] **CANNOT** delete tasks

### Attendance Management (VIEW ONLY)
- [ ] View attendance records (coordinator's students)
- [ ] View attendance summary
- [ ] View weekly attendance rate
- [ ] **CANNOT** approve attendance
- [ ] **CANNOT** edit attendance
- [ ] **CANNOT** delete attendance

### Office Management
- [ ] View offices
- [ ] View office distribution

---

## 🏢 HTE ADMIN ROLE

### Dashboard
- [ ] View HTE dashboard
- [ ] See assigned students metrics
- [ ] View active OJTs count
- [ ] View supervisors count
- [ ] View coordinator count
- [ ] View pending requests
- [ ] View task statistics
- [ ] View evaluation statistics
- [ ] View recent activities
- [ ] View analytics charts
- [ ] View attendance heatmap

### User Management (Supervisors Only)
- [ ] View supervisors (created by HTE Admin)
- [ ] Create new supervisors
- [ ] Edit supervisors
- [ ] Update supervisor information
- [ ] Toggle supervisor status (active/inactive)
- [ ] Delete supervisors
- [ ] Search/filter supervisors
- [ ] **CANNOT** create coordinators
- [ ] **CANNOT** create other HTE admins

### Student Management
- [ ] View assigned students (Personal tab)
- [ ] View assigned students (School tab)
- [ ] View assigned students (OJT tab)
- [ ] View student details
- [ ] Approve students for OJT
- [ ] Assign students to supervisors
- [ ] View student attendance
- [ ] View student reports
- [ ] View student evaluations
- [ ] Search/filter students

### Office Management
- [ ] View offices
- [ ] Create offices
- [ ] Edit offices
- [ ] Update offices
- [ ] Delete offices
- [ ] View office details

### Attendance Management
- [ ] View attendance records (assigned students)
- [ ] Export attendance
- [ ] Add manual attendance
- [ ] Verify attendance
- [ ] Edit DTR records
- [ ] Update DTR records
- [ ] Delete DTR records
- [ ] View attendance heatmap

### Task Management
- [ ] View all tasks (assigned students)
- [ ] Create tasks
- [ ] Assign tasks to students
- [ ] Edit tasks
- [ ] Update task status
- [ ] Delete tasks
- [ ] View student tasks
- [ ] Delete all student tasks

### Announcements
- [ ] Create announcements
- [ ] Edit announcements
- [ ] Update announcements
- [ ] Delete announcements
- [ ] Archive announcements

---

## 👑 SUPER ADMIN ROLE

### Dashboard
- [ ] View admin dashboard
- [ ] See all system metrics
- [ ] View all users count
- [ ] View all students count
- [ ] View all active OJTs
- [ ] View all supervisors count
- [ ] View all coordinators count
- [ ] View pending requests
- [ ] View task statistics
- [ ] View evaluation statistics
- [ ] View recent activities
- [ ] View analytics charts
- [ ] View attendance heatmap

### User Management (All Roles)
- [ ] View all users
- [ ] Create users (any role)
- [ ] Edit users (any role)
- [ ] Update user information
- [ ] Toggle user status
- [ ] Delete users
- [ ] View user details
- [ ] Search/filter users

### Student Management (All Students)
- [ ] View all students (Personal tab)
- [ ] View all students (School tab)
- [ ] View all students (OJT tab)
- [ ] Create students
- [ ] Edit students
- [ ] Update students
- [ ] Delete students
- [ ] Approve students for OJT
- [ ] View student attendance
- [ ] View student reports
- [ ] View student evaluations
- [ ] Search/filter students

### Office Management
- [ ] View all offices
- [ ] Create offices
- [ ] Edit offices
- [ ] Update offices
- [ ] Delete offices
- [ ] View office details

### Attendance Management (All Records)
- [ ] View all attendance records
- [ ] Export attendance
- [ ] Add manual attendance
- [ ] Verify attendance
- [ ] Edit DTR records
- [ ] Update DTR records
- [ ] Delete DTR records
- [ ] View attendance heatmap

### Task Management (All Tasks)
- [ ] View all tasks
- [ ] Create tasks
- [ ] Assign tasks to any student
- [ ] Edit tasks
- [ ] Update task status
- [ ] Delete tasks
- [ ] View student tasks
- [ ] Delete all student tasks

### Announcements Management
- [ ] View all announcements
- [ ] Create announcements
- [ ] Edit announcements
- [ ] Update announcements
- [ ] Delete announcements
- [ ] Archive announcements

### System Administration
- [ ] View role hierarchy
- [ ] Admin override system
- [ ] View override history
- [ ] Access all features
- [ ] Override any role actions

---

## 🔒 MIDDLEWARE & SECURITY

### Authentication
- [ ] Login functionality
- [ ] Logout functionality
- [ ] Email verification
- [ ] Password reset

### Authorization
- [ ] Role-based access control
- [ ] Admin middleware
- [ ] HTE or Admin middleware
- [ ] Supervisor or Admin middleware
- [ ] Student manager middleware
- [ ] Prevent back history

### Password Management
- [ ] Force password change on first login
- [ ] Password change form
- [ ] Password update functionality
- [ ] Password validation

---

## 📊 SHARED FEATURES (All Roles)

### Profile Management
- [ ] View profile
- [ ] Edit profile
- [ ] Update profile
- [ ] Change password

### Announcements
- [ ] View announcements list
- [ ] View announcement details

### Help & Support
- [ ] Access help page

### Reports
- [ ] View profile reports
- [ ] View OJT reports
- [ ] View overview reports

---

## ⚠️ TEMPORARILY DISABLED FEATURES

### Evaluation System (Coming Soon)
- [ ] Student evaluation view
- [ ] Student evaluation feedback form
- [ ] OJT feedback management
- [ ] Supervisor evaluations
- [ ] Coordinator evaluations
- [ ] HTE evaluations
- [ ] Admin evaluations

---

## 🔍 TESTING CHECKLIST FOR NEW OJT STUDENT

### Before Creating Student
1. [ ] Verify all routes are accessible
2. [ ] Check middleware is working
3. [ ] Verify database connections
4. [ ] Check role assignments

### After Creating Student
1. [ ] Login with student credentials
2. [ ] Verify dashboard loads
3. [ ] Test profile view/edit
4. [ ] Test attendance check-in/out
5. [ ] Test task viewing
6. [ ] Test announcement viewing
7. [ ] Verify supervisor can see student
8. [ ] Verify coordinator can see student
9. [ ] Verify HTE admin can see student (if assigned)
10. [ ] Verify admin can see student

### Data Integrity
1. [ ] Personal information saved correctly
2. [ ] School information linked properly
3. [ ] OJT information created
4. [ ] User account created
5. [ ] Default password set
6. [ ] Role assigned correctly
7. [ ] Relationships working (personal -> school -> ojt)

---

## 📝 NOTES

### Role Hierarchy
```
Super Admin (Full Access)
    ↓
HTE Admin (Assigned Students + Supervisors)
    ↓
Coordinator (Assigned Students - VIEW tasks/attendance)
    ↓
Supervisor (Assigned Students - FULL tasks/attendance)
    ↓
OJT Student (Self-service)
```

### Key Relationships
- **Personal Information** → **School Information** (per_id)
- **School Information** → **OJT Information** (school_id)
- **OJT Information** → **Daily Time Records** (ojt_id)
- **OJT Information** → **Tasks** (student_id)
- **User** → **Role** (role_id)
- **User** → **HTE Admin** (created_by_hte_admin_id)
- **User** → **Coordinator** (coordinator_id)

### Important Fields
- **student_id**: Unique identifier (format: YYYY-XXXX)
- **per_id**: Personal information ID
- **school_id**: School information ID
- **ojt_id**: OJT information ID
- **role_id**: User role ID
- **created_by_hte_admin_id**: HTE Admin who created the user
- **coordinator_id**: Coordinator assigned to HTE Admin

---

## ✅ VERIFICATION STATUS

**Last Updated:** November 22, 2025

### System Status
- [ ] All routes verified
- [ ] All controllers verified
- [ ] All models verified
- [ ] All views verified
- [ ] All middleware verified
- [ ] Database migrations verified
- [ ] Seeders verified

### Ready for Student Creation
- [ ] All role functionalities documented
- [ ] All relationships verified
- [ ] All permissions checked
- [ ] All routes accessible
- [ ] All features tested

---

**Next Steps:**
1. Review this checklist
2. Test each functionality manually
3. Create new OJT student
4. Verify student can access all features
5. Verify other roles can interact with student
6. Document any issues found
