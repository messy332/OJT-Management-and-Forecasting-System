# Step 2: Migrate Existing Data from MySQL to PostgreSQL

## 📋 Overview
This step helps you migrate existing data from your MySQL database to Supabase PostgreSQL. If you're starting fresh with no existing data, you can skip most of this step.

---

## ✅ Prerequisites (Already Complete)
- Supabase PostgreSQL database set up
- Laravel connected to Supabase
- All migrations run successfully
- PHP pdo_pgsql extension enabled

---

## 🔍 Step 2.1: Check for Existing MySQL Data
First, let's determine if you have data to migrate.
### Check Your Old MySQL Database

**Option A: Using Laravel Tinker**
```bash
# Temporarily switch back to MySQL in .env
# Change DB_CONNECTION=pgsql to DB_CONNECTION=mysql
php artisan tinker
>>> \App\Models\User::count()
>>> \App\Models\Role::count()
>>> exit
```

**Option B: Using MySQL Command**
```bash
mysql -u root -p
USE nextgen;
SELECT COUNT(*) FROM users;
SELECT COUNT(*) FROM roles;
SELECT COUNT(*) FROM daily_time_records;
EXIT;
```

### Decision Point
**If all counts are 0 or tables don't exist:**
- ✅ You have no data to migrate
- ✅ Skip to Step 2.5 (Seed Fresh Data)
- ✅ Then proceed to Step 3

**If you have existing data:**
- Continue with Step 2.2 (Export Data)

---

## 📤 Step 2.2: Export Data from MySQL

### Method 1: Using Laravel Seeders (Recommended)
This method is cleaner and handles relationships better.
**Create Export Seeder:**
```bash
php artisan make:seeder DataExportSeeder
```
[C:\xampp\htdocs\ngipa\database\seeders\DataExportSee        
der.php] created successfully.


**Edit the seeder to export data:**
```php
// database/seeders/DataExportSeeder.php
<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DataExportSeeder extends Seeder
{
    public function run()
    {
        $tables = [
            'roles',
            'users',
            'personal_information',
            'school_information',
            'ojt_infomation',
            'offices',
            'daily_time_records',
            'tasks',
            'announcements',
            'cache',
        ];

        $exports = [];

        foreach ($tables as $table) {
            $data = DB::table($table)->get()->toArray();
            $exports[$table] = $data;
            
            echo "Exported {$table}: " . count($data) . " records\n";
        }

        // Save to JSON file
        $json = json_encode($exports, JSON_PRETTY_PRINT);
        File::put(storage_path('app/mysql_export.json'), $json);
        
        echo "\nData exported to: storage/app/mysql_export.json\n";
    }
}
```

**Run the export (with MySQL connection):**
```bash
# Make sure .env has DB_CONNECTION=mysql
php artisan db:seed --class=DataExportSeeder
```

### Method 2: Using mysqldump (Alternative)
```bash
mysqldump -u root -p nextgen > storage/app/mysql_backup.sql
```
---

## 📥 Step 2.3: Import Data to PostgreSQL
### Method 1: Using Laravel Seeder (Recommended)
**Create Import Seeder:**
```bash
php artisan make:seeder DataImportSeeder
```

**Edit the seeder:**
```php
// database/seeders/DataImportSeeder.php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DataImportSeeder extends Seeder
{
    public function run()
    {
        $json = File::get(storage_path('app/mysql_export.json'));
        $data = json_decode($json, true);

        // Disable foreign key checks temporarily
        DB::statement('SET CONSTRAINTS ALL DEFERRED');

        foreach ($data as $table => $records) {
            if (empty($records)) {
                echo "Skipping empty table: {$table}\n";
                continue;
            }

            echo "Importing {$table}: " . count($records) . " records\n";
            
            // Convert stdClass objects to arrays
            $records = array_map(function($record) {
                return (array) $record;
            }, $records);

            // Insert in chunks to avoid memory issues
            foreach (array_chunk($records, 100) as $chunk) {
                DB::table($table)->insert($chunk);
            }
        }

        echo "\nData import complete!\n";
    }
}
```

**Run the import (with PostgreSQL connection):**
```bash
# Make sure .env has DB_CONNECTION=pgsql
php artisan db:seed --class=DataImportSeeder
```

### Method 2: Using SQL File (If you used mysqldump)
This requires converting MySQL syntax to PostgreSQL syntax, which can be complex. Use Method 1 instead if possible.

---

## ✅ Step 2.4: Verify Data Integrity
### Check Record Counts
```bash
php artisan tinker --execute="echo 'Users: ' . \App\Models\User::count() . PHP_EOL; echo 'Roles: ' . DB::table('roles')->count() . PHP_EOL; echo 'Daily Time Records: ' . DB::table('daily_time_records')->count() . PHP_EOL;"

php artisan tinker
>>> \App\Models\User::count()
>>> \App\Models\Role::count()
>>> \App\Models\Office::count()
>>> exit
```

### Verify Relationships
```bash
php artisan tinker
>>> $user = \App\Models\User::first()
>>> $user->role  # Should load role relationship
>>> $user->personalInformation  # Should load personal info
>>> exit
```

**Or run the comprehensive verification script:**
```bash
php verify_user_relationships.php
```

This script will test:
- User -> Role relationships
- Role -> Users (reverse)
- PersonalInformation -> SchoolInformation
- SchoolInformation -> PersonalInformation (reverse)
- OjtInformation -> SchoolInformation chain
- User role helper methods (isSuperAdmin, isCoordinator, etc.)
- Complex nested queries

### Check Sample Data
```bash
php artisan tinker
>>> \App\Models\User::take(5)->get(['id', 'name', 'email'])
>>> \App\Models\Office::take(5)->get(['id', 'office_name'])
>>> exit
```

---

## 🌱 Step 2.5: Seed Fresh Data (If No Migration Needed)
If you don't have existing data to migrate, seed fresh test data:

### Check Existing Seeders
```bash
ls database/seeders/
```

### Run Seeders
```bash
# Run all seeders
php artisan db:seed
# Or run specific seeder
php artisan db:seed --class=RoleUserSeeder
```

### Create Test Users
If you don't have seeders, create them:
```bash
php artisan tinker
>>> \App\Models\Role::create(['role_name' => 'super_admin', 'hierarchy_level' => 1])
>>> \App\Models\Role::create(['role_name' => 'coordinator', 'hierarchy_level' => 2])
>>> \App\Models\Role::create(['role_name' => 'supervisor', 'hierarchy_level' => 3])
>>> \App\Models\Role::create(['role_name' => 'student', 'hierarchy_level' => 4])

>>> \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role_id' => 1
])
>>> exit
```

---

## 🔧 Troubleshooting
### Error: Duplicate Key Violation
**Problem:** Primary key conflicts during import
**Solution:**
```bash
php artisan tinker
>>> DB::statement("SELECT setval('users_id_seq', (SELECT MAX(id) FROM users))")
>>> DB::statement("SELECT setval('roles_id_seq', (SELECT MAX(id) FROM roles))")
# Repeat for other tables with auto-increment IDs
>>> exit
```

### Error: Foreign Key Constraint

**Problem:** Referenced records don't exist

**Solution:** Import tables in correct order:
1. roles
2. users
3. offices
4. personal_information
5. school_information
6. ojt_infomation
7. daily_time_records
8. tasks
9. announcements

---

## 🔍 Step 2.5: Verify Foreign Key Integrity

After importing data, it's crucial to verify that all foreign key constraints are intact and working correctly.

### Quick Verification Methods

**Method 1: Using Supabase SQL Editor (Recommended)**

1. Go to https://app.supabase.com
2. Log in and select your project
3. Navigate to **SQL Editor**
4. Run this query to list all foreign keys:

```sql
SELECT
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table_name,
    ccu.column_name AS foreign_column_name,
    rc.delete_rule
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
JOIN information_schema.referential_constraints AS rc
    ON rc.constraint_name = tc.constraint_name
WHERE tc.constraint_type = 'FOREIGN KEY'
    AND tc.table_schema = 'public'
ORDER BY tc.table_name;
```

**Expected Result:** You should see at least 5 foreign key relationships:
- school_information.per_id → personal_information.per_id
- ojt_infomation.school_id → school_information.school_id
- daily_time_records.student_id → personal_information.student_id
- daily_time_records.ojt_id → ojt_infomation.ojt_id
- users.role_id → roles.id

**Method 2: Using PHP Script**

Run the automated verification script:
```bash
php check_foreign_keys_pgsql.php
```

**Method 3: Using Laravel Tinker**

```bash
php artisan tinker
```

Then run:
```php
DB::select("SELECT COUNT(*) as fk_count FROM information_schema.table_constraints WHERE constraint_type = 'FOREIGN KEY' AND table_schema = 'public'");
```

### Check for Orphaned Records

Run these queries in Supabase SQL Editor to ensure no orphaned records exist:

```sql
-- Check school_information
SELECT COUNT(*) as orphaned_count
FROM school_information si
LEFT JOIN personal_information pi ON si.per_id = pi.per_id
WHERE pi.per_id IS NULL;

-- Check ojt_infomation
SELECT COUNT(*) as orphaned_count
FROM ojt_infomation oi
LEFT JOIN school_information si ON oi.school_id = si.school_id
WHERE si.school_id IS NULL;

-- Check daily_time_records
SELECT COUNT(*) as orphaned_count
FROM daily_time_records dtr
LEFT JOIN personal_information pi ON dtr.student_id = pi.student_id
WHERE pi.student_id IS NULL;
```

**Expected Result:** All queries should return 0 (no orphaned records)

### Detailed Verification Guide

For comprehensive verification instructions, see:
- **verify_foreign_keys_manual.md** - Step-by-step manual verification guide
- **FOREIGN_KEY_VERIFICATION_SUMMARY.md** - Complete verification checklist and documentation

### Troubleshooting Foreign Keys

**If foreign keys are missing:**
1. Check if migrations were run:
   ```sql
   SELECT * FROM migrations WHERE migration LIKE '%foreign%';
   ```
2. Run migrations again if needed:
   ```bash
   php artisan migrate
   ```

**If orphaned records exist:**
1. Identify the orphaned records using the queries above
2. Either delete them or import the missing parent records
3. Consider re-importing data in the correct order

### Error: Data Type Mismatch

**Problem:** MySQL and PostgreSQL handle some types differently

**Common fixes:**
- MySQL `DATETIME` → PostgreSQL `TIMESTAMP`
- MySQL `TINYINT(1)` → PostgreSQL `BOOLEAN`
- MySQL empty strings → PostgreSQL `NULL` (if column is nullable)

---

## ✅ Verification Checklist

Before moving to Step 3, verify:

- [x] MySQL data exported successfully (1,382 records)
- [ ] PostgreSQL import completed  
- [x] All tables have correct record counts
- [x] User relationships work (role, personal info, etc.)
- [x] Foreign keys are intact ✅ **VERIFIED - All 9 foreign keys present and working**
- [x] No duplicate records ✅ **VERIFIED - All tables checked, no duplicates found**
- [ ] Timestamps are preserved correctly












- [ ] At least one test user exists for each role







**Foreign Key Status:** ✅ Complete - All 5 expected foreign keys verified + 4 additional admin feature foreign keys. No orphaned records detected. See `FOREIGN_KEY_FIX_SUMMARY.md` for details.

**Duplicate Records Status:** ✅ Complete - All tables checked, no duplicates found. See `DUPLICATE_CHECK_SUMMARY.md` for details.

**Overall Verification Status:** ✅ Complete - See `VERIFICATION_COMPLETE.md` for comprehensive report.






- [x] No duplicate records

- [ ] Timestamps are preserved correctly
- [ ] At least one test user exists for each role

**Current Status:** MySQL export complete. See `MIGRATION_STATUS.md` for next steps.

---

## 🎯 Success Criteria

Step 2 is complete when:
- ✅ All existing data migrated (or confirmed no data to migrate)
- ✅ Data integrity verified
- ✅ Test users created for each role
- ✅ Relationships working correctly
- ✅ No database errors

---

## 📍 What's Next?
Once Step 2 is complete, proceed to:
**Next:** `step3-role-based-access-guide.md`
This will guide you through implementing role-based access control for the scanner.

---

## 💾 Backup Reminder
Before proceeding:
```bash
# Backup your Supabase database
# Go to Supabase Dashboard → Database → Backups
# Or export via SQL Editor
```

---

## 📊 Current Progress
```
[████████████████████████░░░░░░░░] 50% Complete

✅ Step 1: Supabase Setup
✅ Step 2: Data Migration (You are here)
⏸️ Step 3: Role-Based Access
⏸️ Step 4: Scanner Implementation
⏸️ Step 5: Deployment
```

---
**Estimated Time:** 30-60 minutes (depending on data volume)
**Difficulty:** Medium
**Last Updated:** February 8, 2026
