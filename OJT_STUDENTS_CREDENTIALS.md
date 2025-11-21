# OJT Students - Login Credentials

**Created:** November 22, 2025  
**Total Students:** 5

---

## 🔐 Default Credential Format

**Username Format:** `fname+lname` (no spaces, no dots, all lowercase)  
**Password:** `12345678` (for all students)  
**Note:** Students must change password on first login

---

## 👥 Student Accounts

### 1. Juan Dela Cruz (2021-0001)
- **Username:** `juandelacruz`
- **Email:** `juan.delacruz@student.edu`
- **Password:** `12345678`
- **Department:** IT Department
- **Status:** Ongoing
- **Supervisor:** Supervisor
- **Coordinator:** Coordinator
- **HTE Admin:** CSUCC

### 2. Maria Santos (2021-0002)
- **Username:** `mariasantos`
- **Email:** `maria.santos@student.edu`
- **Password:** `12345678`
- **Department:** Software Development
- **Status:** Ongoing
- **Supervisor:** Supervisor
- **Coordinator:** Coordinator
- **HTE Admin:** HTE Admin

### 3. Pedro Reyes (2021-0003)
- **Username:** `pedroreyes`
- **Email:** `pedro.reyes@student.edu`
- **Password:** `12345678`
- **Department:** Network Administration
- **Status:** Ongoing
- **Supervisor:** Supervisor
- **Coordinator:** Coordinator
- **HTE Admin:** CSUCC

### 4. Ana Garcia (2021-0004)
- **Username:** `anagarcia`
- **Email:** `ana.garcia@student.edu`
- **Password:** `12345678`
- **Department:** IT Support
- **Status:** Pending
- **Supervisor:** Supervisor
- **Coordinator:** Coordinator
- **HTE Admin:** HTE Admin

### 5. Carlos Mendoza (2021-0005)
- **Username:** `carlosmendoza`
- **Email:** `carlos.mendoza@student.edu`
- **Password:** `12345678`
- **Department:** Data Analytics
- **Status:** Ongoing
- **Supervisor:** Supervisor
- **Coordinator:** Coordinator
- **HTE Admin:** CSUCC

---

## 📝 Important Notes

### Username Generation Rules
- Format: `firstname + lastname` (concatenated, no separators)
- All lowercase
- Special characters and spaces removed
- Example: "Juan Dela Cruz" → `juandelacruz`

### Password Policy
- Default password: `12345678`
- Must be changed on first login
- Minimum 8 characters required

### Login Methods
Students can login using either:
1. **Username:** `juandelacruz` + Password: `12345678`
2. **Email:** `juan.delacruz@student.edu` + Password: `12345678`

---

## ✅ System Configuration

### Admin Accounts Preserved
- ✓ Super Admin: 1 account
- ✓ HTE Admin: 2 accounts (CSUCC, HTE Admin)
- ✓ Coordinator: 1 account
- ✓ Supervisor: 1 account

### Student Distribution
- **CSUCC (HTE Admin):** 3 students (Juan, Pedro, Carlos)
- **HTE Admin:** 2 students (Maria, Ana)

### OJT Status Distribution
- **Ongoing:** 4 students
- **Pending:** 1 student (Ana Garcia)

---

## 🧪 Testing Checklist

### Test Student Login
```
Username: juandelacruz
Password: 12345678
```

### Verify Features
- [ ] Login successful
- [ ] Dashboard loads
- [ ] Profile information correct
- [ ] Password change prompt appears
- [ ] Attendance check-in/out works
- [ ] Tasks visible
- [ ] Announcements display

### Verify Admin Access
- [ ] Supervisor can see all 5 students
- [ ] Coordinator can see all 5 students
- [ ] CSUCC can see 3 assigned students
- [ ] HTE Admin can see 2 assigned students
- [ ] Super Admin can see all students

---

## 🔧 For Future Student Creation

When creating new OJT students through the system:

1. **Via Coordinator Interface:**
   - Username automatically generated as `fname+lname`
   - Default password set to `12345678`
   - User account created automatically
   - Student must change password on first login

2. **Via Admin Interface:**
   - Same username format applies
   - Same default password
   - User account created via `createStudentUserAccount()` method

3. **Via Seeder:**
   - Use `RecreateOjtStudents` seeder as template
   - Follow same username/password format

---

## 📞 Support Information

If students have login issues:
1. Verify username format (no spaces, no dots)
2. Confirm password is `12345678`
3. Check if account is active
4. Verify email is correct
5. Check role assignment (should be 'ojt_student')

---

**Last Updated:** November 22, 2025  
**System Status:** ✅ All students created successfully
