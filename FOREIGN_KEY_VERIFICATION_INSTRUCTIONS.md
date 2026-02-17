# Foreign Key Verification Instructions

**Task:** Verify that foreign keys are intact in PostgreSQL database  
**Date:** February 8, 2026  
**Status:** Manual verification required via Supabase SQL Editor

---

## Why Manual Verification?

The automated PHP script (`check_foreign_keys_pgsql.php`) cannot connect to Supabase due to network/DNS issues. Therefore, we'll verify foreign keys directly through the Supabase web interface.

---

## Step-by-Step Verification Process

### Step 1: Access Supabase SQL Editor

1. Open your web browser
2. Go to: **https://app.supabase.com**
3. Log in to your Supabase account
4. Select your project (the one with your OJT database)
5. Click on **"SQL Editor"** in the left sidebar

### Step 2: Verify Foreign Key Constraints Exist

Copy and paste this SQL query into the SQL Editor and click **"Run"**:

```sql
SELECT
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table_name,
    ccu.column_name AS foreign_column_name,
    tc.constraint_name,
    rc.update_rule,
    rc.delete_rule
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
    AND tc.table_schema = kcu.table_schema
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
    AND ccu.table_schema = tc.table_schema
JOIN information_schema.referential_constraints AS rc
    ON rc.constraint_name = tc.constraint_name
    AND rc.constraint_schema = tc.table_schema
WHERE tc.constraint_type = 'FOREIGN KEY'
    AND tc.table_schema = 'public'
ORDER BY tc.table_name, kcu.column_name;
```

**Expected Result:** You should see at least 5 rows showing these foreign key relationships:

| table_name | column_name | foreign_table_name | foreign_column_name | delete_rule |
|------------|-------------|-------------------|---------------------|-------------|
| daily_time_records | ojt_id | ojt_infomation | ojt_id | CASCADE |
| daily_time_records | student_id | personal_information | student_id | CASCADE |
| ojt_infomation | school_id | school_information | school_id | CASCADE |
| school_information | per_id | personal_information | per_id | CASCADE |
| users | role_id | roles | id | SET NULL |

**✅ If you see all 5 relationships:** Foreign keys are intact! Proceed to Step 3.

**❌ If you see fewer than 5 or none:** Foreign keys are missing. Jump to "Step 6: Add Missing Foreign Keys"

### Step 3: Check for Orphaned Records

Orphaned records are records that reference non-existent parent records. Run each query below:

#### Query 3.1: Check school_information orphans
```sql
SELECT COUNT(*) as orphaned_count
FROM school_information si
LEFT JOIN personal_information pi ON si.per_id = pi.per_id
WHERE pi.per_id IS NULL;
```
**Expected:** `orphaned_count = 0`

#### Query 3.2: Check ojt_infomation orphans
```sql
SELECT COUNT(*) as orphaned_count
FROM ojt_infomation oi
LEFT JOIN school_information si ON oi.school_id = si.school_id
WHERE si.school_id IS NULL;
```
**Expected:** `orphaned_count = 0`

#### Query 3.3: Check daily_time_records orphans (student_id)
```sql
SELECT COUNT(*) as orphaned_count
FROM daily_time_records dtr
LEFT JOIN personal_information pi ON dtr.student_id = pi.student_id
WHERE pi.student_id IS NULL;
```
**Expected:** `orphaned_count = 0`

#### Query 3.4: Check daily_time_records orphans (ojt_id)
```sql
SELECT COUNT(*) as orphaned_count
FROM daily_time_records dtr
LEFT JOIN ojt_infomation oi ON dtr.ojt_id = oi.ojt_id
WHERE dtr.ojt_id IS NOT NULL AND oi.ojt_id IS NULL;
```
**Expected:** `orphaned_count = 0`

#### Query 3.5: Check users orphans (role_id)
```sql
SELECT COUNT(*) as orphaned_count
FROM users u
LEFT JOIN roles r ON u.role_id = r.id
WHERE u.role_id IS NOT NULL AND r.id IS NULL;
```
**Expected:** `orphaned_count = 0`

**✅ If all counts are 0:** No orphaned records! Data integrity is good.

**❌ If any count > 0:** You have orphaned records. See "Troubleshooting" section.

### Step 4: Verify Record Counts

Run this query to check that data was imported correctly:

```sql
SELECT 
    'personal_information' as table_name, COUNT(*) as record_count FROM personal_information
UNION ALL
SELECT 'school_information', COUNT(*) FROM school_information
UNION ALL
SELECT 'ojt_infomation', COUNT(*) FROM ojt_infomation
UNION ALL
SELECT 'daily_time_records', COUNT(*) FROM daily_time_records
UNION ALL
SELECT 'users', COUNT(*) FROM users
UNION ALL
SELECT 'roles', COUNT(*) FROM roles
ORDER BY table_name;
```

**Expected Results (based on your MySQL export):**
- daily_time_records: 1,064
- ojt_infomation: 101
- personal_information: 103
- roles: 6
- school_information: 103
- users: 3

**Note:** If counts are 0 or very different, data may not have been imported yet.

### Step 5: Test Foreign Key Relationships

Run this query to test that relationships work correctly:

```sql
-- Test joining across foreign keys
SELECT 
    pi.student_id,
    pi.fname || ' ' || pi.lname as student_name,
    si.course,
    oi.assigned_office,
    COUNT(dtr.id) as attendance_count
FROM personal_information pi
LEFT JOIN school_information si ON pi.per_id = si.per_id
LEFT JOIN ojt_infomation oi ON si.school_id = oi.school_id
LEFT JOIN daily_time_records dtr ON pi.student_id = dtr.student_id
GROUP BY pi.student_id, pi.fname, pi.lname, si.course, oi.assigned_office
LIMIT 5;
```

**Expected:** Should return 5 rows with student data, courses, offices, and attendance counts.

**✅ If query runs successfully:** Relationships are working!

**❌ If query fails:** There may be data integrity issues.

---

## Step 6: Add Missing Foreign Keys (If Needed)

If Step 2 showed that foreign keys are missing, run this script in the SQL Editor:

```sql
-- Add missing foreign keys
BEGIN;

-- 1. school_information.per_id -> personal_information.per_id
ALTER TABLE school_information
ADD CONSTRAINT school_information_per_id_foreign
FOREIGN KEY (per_id) 
REFERENCES personal_information(per_id)
ON DELETE CASCADE;

-- 2. ojt_infomation.school_id -> school_information.school_id
ALTER TABLE ojt_infomation
ADD CONSTRAINT ojt_infomation_school_id_foreign
FOREIGN KEY (school_id) 
REFERENCES school_information(school_id)
ON DELETE CASCADE;

-- 3. daily_time_records.student_id -> personal_information.student_id
ALTER TABLE daily_time_records
ADD CONSTRAINT daily_time_records_student_id_foreign
FOREIGN KEY (student_id) 
REFERENCES personal_information(student_id)
ON DELETE CASCADE
ON UPDATE CASCADE;

-- 4. daily_time_records.ojt_id -> ojt_infomation.ojt_id
ALTER TABLE daily_time_records
ADD CONSTRAINT daily_time_records_ojt_id_foreign
FOREIGN KEY (ojt_id) 
REFERENCES ojt_infomation(ojt_id)
ON DELETE CASCADE
ON UPDATE CASCADE;

-- 5. users.role_id -> roles.id
ALTER TABLE users
ADD CONSTRAINT users_role_id_foreign
FOREIGN KEY (role_id) 
REFERENCES roles(id)
ON DELETE SET NULL;

COMMIT;
```

After running this, go back to Step 2 to verify the foreign keys were added.

---

## Verification Checklist

Use this checklist to track your verification:

### Foreign Key Constraints
- [ ] school_information.per_id → personal_information.per_id exists
- [ ] ojt_infomation.school_id → school_information.school_id exists
- [ ] daily_time_records.student_id → personal_information.student_id exists
- [ ] daily_time_records.ojt_id → ojt_infomation.ojt_id exists
- [ ] users.role_id → roles.id exists

### Referential Integrity
- [ ] No orphaned records in school_information
- [ ] No orphaned records in ojt_infomation
- [ ] No orphaned records in daily_time_records (student_id)
- [ ] No orphaned records in daily_time_records (ojt_id)
- [ ] No orphaned records in users (role_id)

### Data Integrity
- [ ] All tables have expected record counts
- [ ] Relationships can be queried successfully

---

## Troubleshooting

### If Foreign Keys Are Missing

**Cause:** Migrations may not have been run on PostgreSQL

**Solution:**
1. Update your `.env` file to use PostgreSQL:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.pwwbocrcjkhlqzkxytks
   DB_PASSWORD=Parminder#1010
   ```

2. Run migrations:
   ```bash
   php artisan migrate
   ```

3. Or manually add foreign keys using the SQL script in Step 6

### If Orphaned Records Exist

**Cause:** Data was imported without proper parent records

**Solution Option 1 - Delete orphaned records:**
```sql
-- Example: Delete orphaned school_information records
DELETE FROM school_information si
WHERE NOT EXISTS (
    SELECT 1 FROM personal_information pi 
    WHERE pi.per_id = si.per_id
);
```

**Solution Option 2 - Re-import data:**
1. Export data from MySQL again
2. Import in correct order: roles → personal_information → school_information → ojt_infomation → daily_time_records → users

### If Record Counts Don't Match

**Cause:** Data may not have been imported yet

**Solution:**
1. Check if data import was completed
2. Run the data import seeder:
   ```bash
   php artisan db:seed --class=DataImportSeeder
   ```

---

## Success Criteria

✅ **Foreign keys are intact when ALL of the following are true:**

1. All 5 expected foreign key constraints exist in the database
2. No orphaned records found in any table (all counts = 0)
3. Record counts match or are close to the MySQL export
4. Relationship queries run successfully without errors

---

## After Verification

Once you've confirmed that foreign keys are intact:

### 1. Update the Step 2 Guide

Edit `.kiro/specs/deployment-migration/step2-data-migration-guide.md` and update the checklist:

```markdown
- [x] Foreign keys are intact ✅
```

### 2. Document Your Results

Create a file `FOREIGN_KEY_VERIFICATION_RESULTS.md` with your findings:

```markdown
# Foreign Key Verification Results

**Date:** [Today's Date]
**Verified By:** [Your Name]
**Method:** Supabase SQL Editor

## Results

### Foreign Keys Found: ✅
- ✅ school_information.per_id → personal_information.per_id
- ✅ ojt_infomation.school_id → school_information.school_id
- ✅ daily_time_records.student_id → personal_information.student_id
- ✅ daily_time_records.ojt_id → ojt_infomation.ojt_id
- ✅ users.role_id → roles.id

### Orphaned Records: ✅
- ✅ No orphaned records in school_information (count: 0)
- ✅ No orphaned records in ojt_infomation (count: 0)
- ✅ No orphaned records in daily_time_records (count: 0)
- ✅ No orphaned records in users (count: 0)

### Record Counts: ✅
- personal_information: [count]
- school_information: [count]
- ojt_infomation: [count]
- daily_time_records: [count]
- users: [count]
- roles: [count]

### Relationship Test: ✅
- Successfully queried across all foreign key relationships

## Conclusion

✅ All foreign keys are intact and referential integrity is maintained.
The PostgreSQL database is ready for the next phase of migration.
```

### 3. Proceed to Next Step

Once verified, you can proceed to:
- **Step 3:** Role-Based Access Control
- File: `.kiro/specs/deployment-migration/step3-role-based-access-guide.md`

---

## Quick Reference

**Supabase Dashboard:** https://app.supabase.com  
**SQL Editor Location:** Left sidebar → SQL Editor  
**Expected Foreign Keys:** 5 total  
**Expected Orphaned Records:** 0 in all tables  

---

**Last Updated:** February 8, 2026  
**Status:** Ready for manual verification
