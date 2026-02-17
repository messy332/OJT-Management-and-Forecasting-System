# Manual Foreign Key Verification Guide

## Overview
This guide helps you verify that foreign key constraints are intact in your PostgreSQL database when direct connection from PHP is not available.

## Method 1: Using Supabase SQL Editor (Recommended)

### Step 1: Access Supabase Dashboard
1. Go to https://app.supabase.com
2. Log in to your account
3. Select your project: `ojt-attendance-system` (or your project name)
4. Click on **SQL Editor** in the left sidebar

### Step 2: Check Foreign Key Constraints

Copy and paste this SQL query into the SQL Editor:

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

### Step 3: Verify Expected Foreign Keys

You should see at least these 5 foreign key relationships:

| Table | Column | References Table | References Column | Description |
|-------|--------|------------------|-------------------|-------------|
| school_information | per_id | personal_information | per_id | School info → Personal info |
| ojt_infomation | school_id | school_information | school_id | OJT info → School info |
| daily_time_records | student_id | personal_information | student_id | Time records → Personal info |
| daily_time_records | ojt_id | ojt_infomation | ojt_id | Time records → OJT info |
| users | role_id | roles | id | Users → Roles |

**✅ If you see all 5 relationships, foreign keys are intact!**

**❌ If any are missing, you need to run the migrations.**

### Step 4: Check for Orphaned Records

Run these queries to check for orphaned records (records that reference non-existent parent records):

#### Check school_information orphans:
```sql
SELECT si.school_id, si.per_id
FROM school_information si
LEFT JOIN personal_information pi ON si.per_id = pi.per_id
WHERE pi.per_id IS NULL
LIMIT 5;
```

**Expected Result:** No rows (empty result set)

#### Check ojt_infomation orphans:
```sql
SELECT oi.ojt_id, oi.school_id
FROM ojt_infomation oi
LEFT JOIN school_information si ON oi.school_id = si.school_id
WHERE si.school_id IS NULL
LIMIT 5;
```

**Expected Result:** No rows (empty result set)

#### Check daily_time_records orphans (student_id):
```sql
SELECT dtr.id, dtr.student_id
FROM daily_time_records dtr
LEFT JOIN personal_information pi ON dtr.student_id = pi.student_id
WHERE pi.student_id IS NULL
LIMIT 5;
```

**Expected Result:** No rows (empty result set)

#### Check daily_time_records orphans (ojt_id):
```sql
SELECT dtr.id, dtr.ojt_id
FROM daily_time_records dtr
LEFT JOIN ojt_infomation oi ON dtr.ojt_id = oi.ojt_id
WHERE dtr.ojt_id IS NOT NULL AND oi.ojt_id IS NULL
LIMIT 5;
```

**Expected Result:** No rows (empty result set)

#### Check users orphans (role_id):
```sql
SELECT u.id, u.name, u.role_id
FROM users u
LEFT JOIN roles r ON u.role_id = r.id
WHERE u.role_id IS NOT NULL AND r.id IS NULL
LIMIT 5;
```

**Expected Result:** No rows (empty result set)

### Step 5: Check Table Record Counts

Verify that data has been migrated:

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

**Expected Results (based on MySQL export):**
- personal_information: 103
- school_information: 103
- ojt_infomation: 101
- daily_time_records: 1,064
- users: 3
- roles: 6

## Method 2: Using psql Command Line

If you have `psql` installed, you can connect directly:

```bash
psql "postgresql://postgres.pwwbocrcjkhlqzkxytks:Parminder#1010@db.pwwbocrcjkhlqzkxytks.supabase.co:5432/postgres"
```

Then run the same SQL queries from Method 1.

## Method 3: Using Laravel Tinker (If Connection Works)

If you can connect from Laravel:

```bash
php artisan tinker
```

Then run:

```php
// Check foreign keys
DB::select("SELECT tc.table_name, kcu.column_name, ccu.table_name AS foreign_table_name 
FROM information_schema.table_constraints AS tc 
JOIN information_schema.key_column_usage AS kcu ON tc.constraint_name = kcu.constraint_name 
JOIN information_schema.constraint_column_usage AS ccu ON ccu.constraint_name = tc.constraint_name 
WHERE tc.constraint_type = 'FOREIGN KEY' AND tc.table_schema = 'public'");

// Check for orphaned records
DB::select("SELECT si.school_id, si.per_id FROM school_information si LEFT JOIN personal_information pi ON si.per_id = pi.per_id WHERE pi.per_id IS NULL LIMIT 5");
```

## Verification Checklist

Use this checklist to confirm foreign key integrity:

- [ ] **Foreign Key Constraints Exist**
  - [ ] school_information.per_id → personal_information.per_id
  - [ ] ojt_infomation.school_id → school_information.school_id
  - [ ] daily_time_records.student_id → personal_information.student_id
  - [ ] daily_time_records.ojt_id → ojt_infomation.ojt_id
  - [ ] users.role_id → roles.id

- [ ] **No Orphaned Records**
  - [ ] No orphaned records in school_information
  - [ ] No orphaned records in ojt_infomation
  - [ ] No orphaned records in daily_time_records (student_id)
  - [ ] No orphaned records in daily_time_records (ojt_id)
  - [ ] No orphaned records in users (role_id)

- [ ] **Data Integrity**
  - [ ] All expected tables have data
  - [ ] Record counts match MySQL export
  - [ ] Relationships can be queried successfully

## Troubleshooting

### If Foreign Keys Are Missing

1. **Check if migrations were run:**
   ```sql
   SELECT * FROM migrations ORDER BY batch DESC LIMIT 10;
   ```

2. **Run migrations from Laravel:**
   ```bash
   # Update .env to use PostgreSQL
   DB_CONNECTION=pgsql
   DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co
   
   # Run migrations
   php artisan migrate
   ```

3. **Check specific foreign key migration:**
   Look for migration file: `2025_11_07_160250_add_foreign_keys_to_daily_time_records.php`

### If Orphaned Records Exist

1. **Identify the orphaned records** using the queries above
2. **Clean up orphaned records:**
   ```sql
   -- Example: Delete orphaned school_information records
   DELETE FROM school_information si
   WHERE NOT EXISTS (
       SELECT 1 FROM personal_information pi 
       WHERE pi.per_id = si.per_id
   );
   ```

3. **Re-import data** if necessary

### If Connection Fails

1. **Check internet connection**
2. **Verify Supabase project is active** (check dashboard)
3. **Verify credentials** in .env file
4. **Check PHP pdo_pgsql extension:**
   ```bash
   php -m | grep pdo_pgsql
   ```

## Success Criteria

✅ **Foreign keys are intact when:**
1. All 5 expected foreign key constraints exist
2. No orphaned records found in any table
3. Data counts match the MySQL export
4. Relationships can be queried without errors

## Next Steps

Once you've verified that foreign keys are intact:

1. ✅ Mark the task as complete in `step2-data-migration-guide.md`
2. ✅ Update the checklist:
   ```markdown
   - [x] Foreign keys are intact
   ```
3. ➡️ Proceed to Step 3: Role-Based Access Control
4. ➡️ Continue with `step3-role-based-access-guide.md`

## Documentation

After verification, document your findings:

```markdown
## Foreign Key Verification Results

**Date:** [Current Date]
**Method Used:** [Supabase SQL Editor / psql / Laravel Tinker]

### Foreign Keys Found:
- ✅ school_information.per_id → personal_information.per_id
- ✅ ojt_infomation.school_id → school_information.school_id
- ✅ daily_time_records.student_id → personal_information.student_id
- ✅ daily_time_records.ojt_id → ojt_infomation.ojt_id
- ✅ users.role_id → roles.id

### Orphaned Records:
- ✅ No orphaned records found

### Conclusion:
✅ All foreign keys are intact and referential integrity is maintained.
```

---

**Last Updated:** February 8, 2026
**Status:** Ready for verification
