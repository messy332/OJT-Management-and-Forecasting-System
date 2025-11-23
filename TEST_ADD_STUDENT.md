# Test Add Student Form

## Steps to Test

1. **Clear the log file first:**
```bash
# On Windows
echo. > storage/logs/laravel.log

# Or just delete and recreate it
del storage\logs\laravel.log
type nul > storage\logs\laravel.log
```

2. **Log in as "the Coordinator"**

3. **Go to** `/coordinator/students/personal`

4. **Click "Add Student" button**

5. **Fill out the form with test data:**

### Personal Information
- Student ID: `2024-9999`
- First Name: `Test`
- Last Name: `Student`
- Date of Birth: Select a date (e.g., `2000-01-01`)
- Age: Will auto-calculate
- Sex: `Male` or `Female`
- Address: `123 Test Street`
- Contact Number: `09123456789`
- Email: `test.student@gmail.com`
- Person to Contact: `Test Parent`
- Person Contact Number: `09987654321`

### School Information
- School Name: `Test University`
- Department: `IT Department`
- Course: `BSIT`
- Year Level: `4th Year`
- Semester: `1st Sem`
- Section: `A`
- Student Type: `Regular`
- Academic Year: `2024-2025`

### OJT Information
- Assigned Office: Select any office (e.g., `IT Department`)
- Skills Specialization: `Web Development`
- Required OJT Hours: `486` (default)
- Hours Rendered: `0` (default)
- OJT Start Date: Select today's date
- OJT End Date: Will auto-calculate
- HTE: `Test HTE`
- **Assign to HTE Admin**: **SELECT AN HTE ADMIN** (this is critical!)
- Supervisor Name: `To be assigned by HTE` (auto-filled)
- Coordinator Name: `the Coordinator` (auto-filled)
- Coordinator Contact: `09111111111`
- OJT Status: `Pending` (default)

6. **Click "Add Student"**

7. **Check the log file:**
```bash
# View the log
Get-Content storage/logs/laravel.log

# Or watch it in real-time
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

## What to Look For in Logs

### If the method is called:
```
=== COORDINATOR ADD STUDENT START ===
Coordinator attempting to add student
```

### If HTE Admin is missing:
```
HTE Admin field is missing from request!
```

### If validation fails:
You'll see validation error messages in the browser (red error box in modal)

### If student is created successfully:
```
=== STUDENT CREATED SUCCESSFULLY ===
```

### If there's an error:
```
Failed to create student
```

## Common Issues

### Issue 1: No HTE Admin in Dropdown
**Symptom**: The "Assign to HTE Admin" dropdown is empty

**Solution**: Create an HTE Admin user first
```sql
-- Check if HTE Admin role exists
SELECT * FROM roles WHERE slug = 'hte_admin';

-- Check if there are any HTE Admin users
SELECT u.* FROM users u
JOIN roles r ON u.role_id = r.id
WHERE r.slug = 'hte_admin' AND u.is_active = 1;
```

### Issue 2: Form Doesn't Submit
**Symptom**: Clicking "Add Student" does nothing

**Check**:
1. Open browser console (F12) and look for JavaScript errors
2. Check Network tab to see if request is being sent
3. Verify the form action URL is correct

### Issue 3: Validation Errors
**Symptom**: Red error box appears with validation messages

**Solution**: Read the error messages and fix the fields mentioned

### Issue 4: Student Not Visible After Creation
**Symptom**: Success message appears but student not in list

**Possible Causes**:
1. Student was created but assigned to different coordinator
2. Database transaction rolled back
3. Redirect went to wrong page

**Check**:
```sql
-- Check if student was created
SELECT * FROM personal_information 
WHERE student_id = '2024-9999';

-- Check OJT record
SELECT * FROM ojt_infomation 
WHERE student_id = '2024-9999';
```

## Debug Checklist

- [ ] Log file shows "=== COORDINATOR ADD STUDENT START ==="
- [ ] HTE Admin field has a value in the log
- [ ] No validation errors appear
- [ ] Log shows "=== STUDENT CREATED SUCCESSFULLY ==="
- [ ] Student appears in database
- [ ] Student appears in coordinator's student list
- [ ] Student can log in with password `12345678`

## If Still Not Working

1. **Share the log output** - Copy everything from the log file
2. **Share any error messages** - Screenshot the red error box if it appears
3. **Check browser console** - Share any JavaScript errors
4. **Check network tab** - See if the POST request is being sent and what the response is
