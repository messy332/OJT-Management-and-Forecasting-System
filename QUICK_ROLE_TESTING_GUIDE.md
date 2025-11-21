# Quick Role Testing Guide
**Fast reference for testing each role's functionality**

---

## 🚀 Quick Start

### Run Automated Tests
```bash
php test-role-functionality.php
```

### Check Routes
```bash
php artisan route:list --path=admin
php artisan route:list --path=hte
php artisan route:list --path=supervisor
php artisan route:list --path=coordinator
php artisan route:list --path=ojt
```

---

## 👑 SUPER ADMIN - Quick Test

**Login:** Use Super Admin credentials  
**Dashboard:** `/admin/dashboard`

### 5-Minute Test
1. ✅ Access admin dashboard
2. ✅ View all users at `/admin/users`
3. ✅ View all students at `/students/personal`
4. ✅ Access HTE dashboard at `/hte/dashboard` (should work)
5. ✅ Access supervisor dashboard at `/supervisor/dashboard` (should work)
6. ✅ Access coordinator dashboard at `/coordinator/dashboard` (should work)
7. ✅ Create a test user (any role)
8. ✅ View all attendance at `/admin/attendance`
9. ✅ View all tasks at `/admin/tasks`
10. ✅ Manage offices at `/admin/offices`

**Expected:** Full access to everything, no 403 errors

---

## 🏢 HTE ADMIN - Quick Test

**Login:** Use HTE Admin credentials  
**Dashboard:** `/hte/dashboard`

### 5-Minute Test
1. ✅ Access HTE dashboard
2. ✅ View supervisors at `/hte/users`
3. ✅ Try to create supervisor (should work)
4. ❌ Try to access `/admin/dashboard` (should get 403)
5. ✅ View assigned students at `/students/personal`
6. ✅ View attendance at `/hte/attendance` (only assigned students)
7. ✅ View tasks at `/hte/tasks` (only assigned students)
8. ✅ Manage offices at `/hte/offices`
9. ✅ Create announcement at `/hte/announcements/create`

**Expected:** 
- ✅ Can access HTE routes
- ❌ Cannot access pure admin routes
- ✅ See only assigned students

---

## 🎯 COORDINATOR - Quick Test

**Login:** Use Coordinator credentials  
**Dashboard:** `/coordinator/dashboard`

### 5-Minute Test
1. ✅ Access coordinator dashboard
2. ❌ Try to access `/admin/dashboard` (should get 403)
3. ❌ Try to access `/hte/dashboard` (should get 403)
4. ✅ View students at `/students/personal`
5. ✅ Create a test student
6. ✅ View tasks at `/coordinator/tasks` (VIEW ONLY)
7. ❌ Try to create task (should fail - no create button/route)
8. ✅ View attendance at `/coordinator/attendance` (VIEW ONLY)
9. ❌ Try to approve attendance (should fail - no approve button)
10. ✅ View offices at `/coordinator/offices` (VIEW ONLY)
11. ❌ Try to create office (should fail - no create button)

**Expected:**
- ✅ Can manage students (CRUD)
- ✅ Can VIEW tasks (no create/edit/delete)
- ✅ Can VIEW attendance (no approve/edit/delete)
- ✅ Can VIEW offices (no create/edit/delete)

---

## 👨‍💼 SUPERVISOR - Quick Test

**Login:** Use Supervisor credentials  
**Dashboard:** `/supervisor/dashboard`

### 5-Minute Test
1. ✅ Access supervisor dashboard
2. ❌ Try to access `/admin/dashboard` (should get 403)
3. ✅ View assigned students at `/supervisor/students`
4. ✅ View student details
5. ✅ View attendance at `/supervisor/attendance`
6. ✅ Add manual attendance
7. ✅ Approve an attendance record
8. ✅ Edit a DTR record
9. ✅ View tasks at `/supervisor/tasks`
10. ✅ Create a new task
11. ✅ Edit a task
12. ✅ Update task status
13. ✅ Delete a task

**Expected:**
- ✅ FULL attendance management
- ✅ FULL task management
- ✅ Can view assigned students
- ❌ Cannot access admin/HTE/coordinator routes

---

## 🎓 OJT STUDENT - Quick Test

**Login:** Use OJT Student credentials  
**Dashboard:** `/ojt/dashboard`

### 5-Minute Test
1. ✅ Access OJT dashboard
2. ❌ Try to access `/admin/dashboard` (should get 403)
3. ❌ Try to access `/hte/dashboard` (should get 403)
4. ❌ Try to access `/supervisor/dashboard` (should get 403)
5. ❌ Try to access `/coordinator/dashboard` (should get 403)
6. ✅ View own profile at `/ojt/profile`
7. ✅ Edit own profile at `/ojt/profile/edit`
8. ✅ View attendance at `/ojt/attendance`
9. ✅ Check-in at `/ojt/attendance/checkin`
10. ✅ Check-out (after check-in)
11. ✅ View tasks at `/ojt/tasks`
12. ✅ Update task progress
13. ✅ Complete a task
14. ✅ View announcements at `/announcements`
15. ✅ Submit a request at `/ojt/requests`

**Expected:**
- ✅ Self-service only
- ✅ Can manage own data
- ❌ Cannot access any admin/management routes
- ❌ Cannot view other students

---

## 🔒 Security Tests

### Test 1: Unauthorized Access
```
Login as OJT Student
Try to access: /admin/dashboard
Expected: 403 Forbidden
```

### Test 2: Role Escalation
```
Login as Supervisor
Try to access: /admin/users
Expected: 403 Forbidden
```

### Test 3: Data Isolation
```
Login as HTE Admin A
View students at /students/personal
Expected: See only students assigned to HTE Admin A
```

### Test 4: Password Change
```
Create new user with default password
Login with new user
Expected: Redirected to password change page
```

---

## 📊 Data Isolation Matrix

| Role | Can See |
|------|---------|
| Super Admin | ALL data |
| HTE Admin | Students assigned to them |
| Coordinator | Students assigned to them |
| Supervisor | Students assigned to them |
| OJT Student | Only own data |

---

## 🐛 Common Issues to Check

### Issue 1: Middleware Not Applied
**Symptom:** Can access routes that should be blocked  
**Check:** `php artisan route:list --path=admin`  
**Fix:** Ensure middleware is in route definition

### Issue 2: Role Not Assigned
**Symptom:** User has no role, gets errors  
**Check:** `SELECT * FROM users WHERE role_id IS NULL`  
**Fix:** Assign role to user

### Issue 3: Wrong Hierarchy Level
**Symptom:** Role permissions not working correctly  
**Check:** `SELECT * FROM roles`  
**Fix:** Update hierarchy_level in roles table

### Issue 4: Data Leakage
**Symptom:** User sees data they shouldn't  
**Check:** Controller query filters  
**Fix:** Add proper WHERE clauses for role filtering

---

## ✅ Quick Verification Commands

### Check Database
```bash
# Check roles
php artisan tinker
>>> App\Models\Role::all(['slug', 'hierarchy_level'])

# Check users
>>> App\Models\User::with('role')->get(['name', 'email', 'role_id'])

# Check Super Admin
>>> App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'super_admin'))->first()
```

### Check Routes
```bash
# Count routes by prefix
php artisan route:list --path=admin | Measure-Object -Line
php artisan route:list --path=hte | Measure-Object -Line
php artisan route:list --path=supervisor | Measure-Object -Line
php artisan route:list --path=coordinator | Measure-Object -Line
php artisan route:list --path=ojt | Measure-Object -Line
```

### Check Middleware
```bash
# List all middleware
php artisan route:list | Select-String "admin|hte|supervisor|coordinator"
```

---

## 📝 Test Results Template

```
Date: _______________
Tester: _______________

SUPER ADMIN
[ ] Dashboard loads
[ ] Can access all routes
[ ] Can manage all users
[ ] Can manage all students
Result: PASS / FAIL

HTE ADMIN
[ ] Dashboard loads
[ ] Can create supervisors
[ ] Cannot create coordinators
[ ] Sees only assigned students
Result: PASS / FAIL

COORDINATOR
[ ] Dashboard loads
[ ] Can manage students
[ ] Can VIEW tasks (no edit)
[ ] Can VIEW attendance (no approve)
Result: PASS / FAIL

SUPERVISOR
[ ] Dashboard loads
[ ] Can manage attendance
[ ] Can manage tasks
[ ] Sees only assigned students
Result: PASS / FAIL

OJT STUDENT
[ ] Dashboard loads
[ ] Can check-in/out
[ ] Can view own tasks
[ ] Cannot access admin routes
Result: PASS / FAIL

SECURITY
[ ] Unauthorized access blocked
[ ] Role escalation prevented
[ ] Data isolation working
[ ] Password change enforced
Result: PASS / FAIL
```

---

## 🎯 Priority Testing Order

1. **First:** Run automated tests (`php test-role-functionality.php`)
2. **Second:** Test Super Admin (should have full access)
3. **Third:** Test OJT Student (should have minimal access)
4. **Fourth:** Test Supervisor (full task/attendance management)
5. **Fifth:** Test Coordinator (VIEW ONLY for tasks/attendance)
6. **Sixth:** Test HTE Admin (assigned students only)
7. **Last:** Test security and data isolation

---

## 🚨 Red Flags

⚠️ **Stop testing if you see:**
- OJT Student can access `/admin/dashboard`
- Coordinator can create/edit tasks
- Supervisor can access `/admin/users`
- HTE Admin can see all students (not just assigned)
- Any user can access routes without authentication
- Password change not enforced for new users

---

## ✅ Success Criteria

**System is working correctly if:**
- ✅ All automated tests pass (40/40)
- ✅ Each role can access their designated routes
- ✅ Each role is blocked from unauthorized routes
- ✅ Data isolation is working (users see only their data)
- ✅ Password change is enforced for new users
- ✅ No 500 errors during normal operation
- ✅ Middleware is properly applied to all routes

---

**Quick Reference Created:** November 22, 2025  
**For Full Details:** See `ROLE_FUNCTIONALITY_VERIFICATION_REPORT.md`
