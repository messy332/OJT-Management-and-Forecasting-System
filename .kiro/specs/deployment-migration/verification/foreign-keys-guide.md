# Foreign Key Verification Guide

This guide consolidates all foreign key verification steps and results for the data migration phase.

## Overview

After migrating data from MySQL to PostgreSQL, we need to verify that all foreign key relationships are intact and functioning correctly.

## Verification Steps

### Step 1: Check Foreign Key Constraints in Database

Run the PostgreSQL query to list all foreign key constraints:

```sql
-- Check all foreign key constraints
SELECT
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table_name,
    ccu.column_name AS foreign_column_name,
    tc.constraint_name
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
WHERE tc.constraint_type = 'FOREIGN KEY'
ORDER BY tc.table_name, kcu.column_name;
```

### Step 2: Run PHP Verification Script

Use the PHP script to check foreign key integrity programmatically:

```bash
php .kiro/specs/deployment-migration/verification/check_foreign_keys.php
```

### Step 3: Test Relationship Queries

Verify that Laravel relationships work correctly:

```bash
php .kiro/specs/deployment-migration/verification/test_relationships.php
```

### Step 4: Manual Verification Checklist

Go through each critical relationship manually:

- [ ] Users → Offices (assigned_office)
- [ ] Students → Offices (assigned_office)
- [ ] Students → Courses (course_id)
- [ ] Daily Time Records → Students (student_id)
- [ ] Daily Time Records → Users (recorded_by)
- [ ] Attendance Events → Students (student_id)
- [ ] Attendance Events → Users (recorded_by)

## Expected Foreign Keys

### Core Relationships

1. **students table**
   - `assigned_office` → `offices.id`
   - `course_id` → `courses.id`

2. **users table**
   - `assigned_office` → `offices.id`

3. **daily_time_records table**
   - `student_id` → `students.id`
   - `recorded_by` → `users.id`

4. **attendance_events table**
   - `student_id` → `students.id`
   - `recorded_by` → `users.id`

## Common Issues and Solutions

### Issue 1: Missing Foreign Key Constraints

**Symptom:** Query shows fewer constraints than expected

**Solution:** Run the manual foreign key creation script:
```bash
psql -h [host] -U [user] -d [database] -f .kiro/specs/deployment-migration/verification/add_foreign_keys.sql
```

### Issue 2: Orphaned Records

**Symptom:** Foreign key creation fails due to invalid references

**Solution:** 
1. Identify orphaned records
2. Either delete them or update with valid references
3. Re-run foreign key creation

### Issue 3: Constraint Name Conflicts

**Symptom:** Error about duplicate constraint names

**Solution:**
1. Drop existing constraint: `ALTER TABLE table_name DROP CONSTRAINT constraint_name;`
2. Recreate with correct definition

## Verification Results

### Last Verification: [Date]

**Status:** ✓ In Progress / ✗ Failed / ✓ Passed

**Summary:**
- Total foreign keys expected: [number]
- Total foreign keys found: [number]
- Missing constraints: [list]
- Orphaned records: [count]

**Action Items:**
1. [Action item 1]
2. [Action item 2]

## Next Steps

Once all foreign keys are verified:
1. Update task 2.4 status to complete
2. Document any data integrity issues found
3. Proceed to task 3: Role-based access control implementation

## Reference Files

- SQL verification: `check_migration_status.sql`
- PHP verification: `check_foreign_keys.php`
- Manual fixes: `add_foreign_keys_manually.sql`
- Relationship tests: `test_relationships.php`
