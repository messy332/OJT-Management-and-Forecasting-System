# Quick Guide: Verify Foreign Keys Are Intact

## 🎯 Goal
Verify that all foreign key constraints exist in your PostgreSQL database and that there are no orphaned records.

## ⚡ Quick Verification (5 minutes)

### Step 1: Access Supabase SQL Editor
1. Go to https://app.supabase.com
2. Log in to your account
3. Select your project: **ojt-attendance-system**
4. Click **SQL Editor** in the left sidebar

### Step 2: Run This Query

Copy and paste this into the SQL Editor and click **Run**:

```sql
SELECT
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table_name,
    ccu.column_name AS foreign_column_name
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
WHERE tc.constraint_type = 'FOREIGN KEY'
    AND tc.table_schema = 'public'
ORDER BY tc.table_name;
```

### Step 3: Check Results

You should see **at least 5 rows** with these relationships:

| table_name | column_name | foreign_table_name | foreign_column_name |
|------------|-------------|-------------------|---------------------|
| daily_time_records | ojt_id | ojt_infomation | ojt_id |
| daily_time_records | student_id | personal_information | student_id |
| ojt_infomation | school_id | school_information | school_id |
| school_information | per_id | personal_information | per_id |
| users | role_id | roles | id |

✅ **If you see all 5 relationships → Foreign keys are intact!**

❌ **If you see fewer than 5 → Foreign keys are missing!**

### Step 4: Check for Orphaned Records (Optional)

Run this query to check for orphaned records:

```sql
SELECT 
    'school_information' as table_name,
    COUNT(*) as orphaned_count
FROM school_information si
LEFT JOIN personal_information pi ON si.per_id = pi.per_id
WHERE pi.per_id IS NULL

UNION ALL

SELECT 
    'ojt_infomation',
    COUNT(*)
FROM ojt_infomation oi
LEFT JOIN school_information si ON oi.school_id = si.school_id
WHERE si.school_id IS NULL

UNION ALL

SELECT 
    'daily_time_records (student_id)',
    COUNT(*)
FROM daily_time_records dtr
LEFT JOIN personal_information pi ON dtr.student_id = pi.student_id
WHERE pi.student_id IS NULL

UNION ALL

SELECT 
    'daily_time_records (ojt_id)',
    COUNT(*)
FROM daily_time_records dtr
LEFT JOIN ojt_infomation oi ON dtr.ojt_id = oi.ojt_id
WHERE dtr.ojt_id IS NOT NULL AND oi.ojt_id IS NULL

UNION ALL

SELECT 
    'users (role_id)',
    COUNT(*)
FROM users u
LEFT JOIN roles r ON u.role_id = r.id
WHERE u.role_id IS NOT NULL AND r.id IS NULL;
```

✅ **All counts should be 0 (no orphaned records)**

## ✅ Mark Task Complete

If all checks pass:

1. Update `.kiro/specs/deployment-migration/step2-data-migration-guide.md`:
   ```markdown
   - [x] Foreign keys are intact
   ```

2. Document your results in `FOREIGN_KEY_VERIFICATION_SUMMARY.md`

3. Proceed to Step 3: Role-Based Access Control

## ❌ If Foreign Keys Are Missing

### Option 1: Run Migrations
```bash
# Make sure .env is set to PostgreSQL
php artisan migrate
```

### Option 2: Check Migration Status
```sql
SELECT * FROM migrations 
WHERE migration LIKE '%foreign%' 
ORDER BY batch DESC;
```

Look for these migrations:
- `2025_11_07_160250_add_foreign_keys_to_daily_time_records`
- `2025_10_30_122655_add_role_id_to_users_table`
- `2025_10_27_205100_create_school_information_table`
- `2025_10_27_205200_create_ojt_infomation_table`

## 📚 Additional Resources

- **Detailed Guide:** `verify_foreign_keys_manual.md`
- **Complete Summary:** `FOREIGN_KEY_VERIFICATION_SUMMARY.md`
- **Automated Script:** `check_foreign_keys_pgsql.php` (if connection works)

## 🆘 Need Help?

If you encounter issues:
1. Check that data has been imported to PostgreSQL
2. Verify migrations have been run
3. Check the troubleshooting section in `step2-data-migration-guide.md`

---

**Estimated Time:** 5-10 minutes  
**Difficulty:** Easy  
**Required:** Supabase account access

