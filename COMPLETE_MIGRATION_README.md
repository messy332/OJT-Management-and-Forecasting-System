# Complete the Data Migration - Quick Guide

## Current Status: ✅ 50% Complete

You have successfully exported all MySQL data. Now you need to import it to PostgreSQL and verify the counts.

---

## 🎯 Goal

Verify that all tables have correct record counts after migrating from MySQL to PostgreSQL.

**Expected Result:** All 1,382 records migrated successfully with matching counts.

---

## 📋 Step-by-Step Instructions

### Step 1: Update .env File (2 minutes)

Open your `.env` file and make these changes:

```env
# CHANGE THIS LINE:
DB_CONNECTION=mysql

# TO THIS:
DB_CONNECTION=pgsql

# ADD THESE LINES (if not already present):
DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=Parminder#1010
DB_SSLMODE=require
```

**Save the file!**

### Step 2: Test PostgreSQL Connection (1 minute)

```bash
php artisan migrate:status
```

✅ If you see a list of migrations, connection is working!  
❌ If you see errors, check your .env credentials.

### Step 3: Import Data to PostgreSQL (3-5 minutes)

```bash
php complete_migration_verification.php
```

This will:
- Check if PostgreSQL has existing data
- Import all 1,382 records from MySQL export
- Show progress for each table
- Display verification results

**Follow the prompts** - if it asks about existing data, type `yes` to proceed.

### Step 4: Verify Record Counts (1 minute)

```bash
php final_verification.php
```

This will show a table comparing expected vs actual counts.

✅ **Success looks like this:**
```
Table                         Expected    Actual     Status
============================================================
roles                               6         6      ✓ PASS
users                               3         3      ✓ PASS
personal_information              103       103      ✓ PASS
school_information                103       103      ✓ PASS
ojt_infomation                    101       101      ✓ PASS
offices                             0         0      ✓ PASS
daily_time_records               1064      1064      ✓ PASS
tasks                               0         0      ✓ PASS
announcements                       0         0      ✓ PASS
cache                               2         2      ✓ PASS
============================================================
TOTAL                            1382      1382      ✓ PASS

✅ SUCCESS! All records migrated successfully!
```

---

## 🎉 When Complete

After seeing "✅ SUCCESS!" you have completed the task!

**What you accomplished:**
- ✅ Exported 1,382 records from MySQL
- ✅ Imported all records to PostgreSQL (Supabase)
- ✅ Verified all table counts match exactly
- ✅ Data migration is complete!

**Next steps:**
1. Mark task complete in `.kiro/specs/deployment-migration/step2-data-migration-guide.md`
2. Update `.kiro/specs/deployment-migration/PROGRESS.md`
3. Proceed to Step 3: Role-Based Access Control

---

## 🔧 Troubleshooting

### Problem: "Connection refused" or "Unknown host"

**Solution:**
- Check internet connection
- Verify Supabase credentials in .env
- Try using pooler connection instead

### Problem: "Duplicate key violation"

**Solution:**
- PostgreSQL already has data
- Either accept duplicates or clear tables first
- Run: `php artisan migrate:fresh` (⚠️ this deletes all PostgreSQL data)

### Problem: "pdo_pgsql extension not found"

**Solution:**
1. Open `php.ini`
2. Find `;extension=pdo_pgsql`
3. Remove the semicolon: `extension=pdo_pgsql`
4. Restart Apache/PHP

### Problem: Counts don't match

**Solution:**
1. Check Laravel logs: `storage/logs/laravel.log`
2. Re-export from MySQL: `php export_data_direct.php`
3. Re-import: `php complete_migration_verification.php`

---

## 📁 Files Reference

| File | Purpose |
|------|---------|
| `complete_migration_verification.php` | Main import tool |
| `final_verification.php` | Quick count check |
| `storage/app/mysql_export.json` | Your exported data |
| `MIGRATION_STATUS.md` | Detailed status report |
| `RECORD_COUNT_VERIFICATION_SUMMARY.md` | Full summary |

---

## ⏱️ Time Estimate

- Step 1 (Update .env): 2 minutes
- Step 2 (Test connection): 1 minute
- Step 3 (Import data): 3-5 minutes
- Step 4 (Verify): 1 minute

**Total: ~10 minutes**

---

## 💡 Quick Commands

```bash
# Check current database
php artisan tinker --execute="echo config('database.default');"

# Import and verify
php complete_migration_verification.php

# Quick verification
php final_verification.php

# View MySQL counts (switch .env back first)
php verify_counts_mysql.php
```

---

## 🆘 Need Help?

1. Check `MIGRATION_STATUS.md` for detailed information
2. Review `RECORD_COUNT_VERIFICATION_SUMMARY.md`
3. Check Laravel logs: `storage/logs/laravel.log`
4. Verify .env configuration

---

**You're almost done! Just 3 simple steps to complete the migration! 🚀**

