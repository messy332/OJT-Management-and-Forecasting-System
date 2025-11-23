# Coordinator Student Visibility Issue

## Problem
When searching for "Parminder" at `/coordinator/students/personal?q=Parminder`, no records are found.

## How Coordinator Filtering Works

Coordinators can only see students where:
```php
ojt_infomation.coordinator_fname = [Logged-in Coordinator's Name]
```

This is enforced in the `personalIndex` method:
```php
$people = PersonalInformation::with(['schoolInformation.ojtInfomation'])
    ->whereHas('schoolInformation.ojtInfomation', function($query) use ($coordinatorName) {
        $query->where('coordinator_fname', $coordinatorName);
    })
```

## Possible Reasons for "No Records Found"

### 1. Student Doesn't Exist
The student "Parminder" may not exist in the database at all.

### 2. Student Has No OJT Record
The student exists in `personal_information` but has no corresponding record in `ojt_infomation` table.

### 3. Student Assigned to Different Coordinator
The student exists and has an OJT record, but `coordinator_fname` is set to a different coordinator's name.

### 4. Name Mismatch
The logged-in coordinator's name doesn't exactly match the `coordinator_fname` in the database (case-sensitive, extra spaces, etc.).

## How to Diagnose

### Step 1: Check Logged-in Coordinator Name
Navigate to `/coordinator/dashboard` and check the top-right corner to see the exact name of the logged-in coordinator.

### Step 2: Search in Database
Run this SQL query to find the student:
```sql
SELECT 
    pi.student_id,
    pi.fname,
    pi.lname,
    oi.coordinator_fname,
    oi.hte_admin_fname,
    oi.ojt_status
FROM personal_information pi
LEFT JOIN school_information si ON pi.student_id = si.student_id
LEFT JOIN ojt_infomation oi ON si.school_id = oi.school_id
WHERE pi.fname LIKE '%Parminder%' 
   OR pi.lname LIKE '%Parminder%';
```

### Step 3: Check Coordinator Assignment
If the student exists, check who they're assigned to:
```sql
SELECT coordinator_fname, COUNT(*) as student_count
FROM ojt_infomation
GROUP BY coordinator_fname;
```

## Solutions

### Solution 1: Student Doesn't Exist
Add the student using the "Add Student" button on the coordinator's student management page.

### Solution 2: Student Has No OJT Record
The student needs an OJT record created. This should be done through the proper workflow:
1. Admin/Coordinator adds student with complete information
2. OJT record is automatically created during student creation

### Solution 3: Student Assigned to Different Coordinator
If the student should be visible to this coordinator, update the `coordinator_fname` in the `ojt_infomation` table:
```sql
UPDATE ojt_infomation 
SET coordinator_fname = '[Current Coordinator Name]'
WHERE student_id = '[Parminder Student ID]';
```

Or use the edit student form to reassign the coordinator.

### Solution 4: Name Mismatch
Ensure the coordinator's name in the `users` table exactly matches the `coordinator_fname` values in `ojt_infomation`:
```sql
-- Check coordinator name in users table
SELECT name FROM users WHERE role_id = (SELECT id FROM roles WHERE slug = 'coordinator');

-- Check coordinator names in ojt_infomation
SELECT DISTINCT coordinator_fname FROM ojt_infomation;
```

## Quick Fix Commands

### Find all students without OJT records:
```sql
SELECT pi.student_id, pi.fname, pi.lname
FROM personal_information pi
LEFT JOIN school_information si ON pi.student_id = si.student_id
LEFT JOIN ojt_infomation oi ON si.school_id = oi.school_id
WHERE oi.ojt_id IS NULL;
```

### Assign orphaned students to a coordinator:
```sql
-- First, find students with OJT records but NULL coordinator
SELECT student_id, coordinator_fname 
FROM ojt_infomation 
WHERE coordinator_fname IS NULL OR coordinator_fname = '';

-- Then update them (replace 'Coordinator Name' with actual name)
UPDATE ojt_infomation 
SET coordinator_fname = 'Coordinator Name'
WHERE coordinator_fname IS NULL OR coordinator_fname = '';
```

## Prevention

When adding new students:
1. Always use the "Add Student" form which creates all three records (Personal, School, OJT)
2. Ensure the coordinator field is properly filled
3. For coordinators, the form automatically sets their name as the coordinator

## Testing the Fix

1. Log in as the coordinator
2. Note the exact name shown in the top-right corner
3. Go to `/coordinator/students/personal`
4. Search for "Parminder"
5. If still not found, check the database using the SQL queries above
6. Verify the `coordinator_fname` matches the logged-in coordinator's name exactly
