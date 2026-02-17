# Duplicate Check Quick Reference

Quick commands for checking and removing duplicate records in the database.

---

## Quick Commands

### Check for Duplicates
```bash
php check_duplicates.php
```
**What it does:** Scans all tables and reports any duplicate records found.  
**Safe:** Yes (read-only, no changes made)

### Check Roles Table
```bash
php check_roles_duplicates.php
```
**What it does:** Detailed check of the roles table specifically.  
**Safe:** Yes (read-only)

### Remove Duplicates (Dry Run)
```bash
php remove_duplicates.php
```
**What it does:** Shows what duplicates would be removed (no actual changes).  
**Safe:** Yes (dry-run mode by default)

### Remove Duplicates (Live)
```bash
# Edit remove_duplicates.php first:
# Change: $dryRun = true;
# To:     $dryRun = false;

php remove_duplicates.php
```
**What it does:** Actually removes duplicate records.  
**Safe:** No (makes permanent changes - use with caution)

### Comprehensive Verification
```bash
php run_all_verifications.php
```
**What it does:** Runs all database integrity checks including duplicates.  
**Safe:** Yes (read-only)

---

## Current Status

✅ **No duplicates found** (as of February 8, 2026)

All tables checked:
- users ✅
- roles ✅
- personal_information ✅
- school_information ✅
- ojt_infomation ✅
- offices ✅
- daily_time_records ✅
- tasks ✅

---

## When to Run These Checks

### Before Data Import
```bash
php check_duplicates.php
```

### After Data Import
```bash
php check_duplicates.php
```

### Weekly Maintenance
```bash
php check_duplicates.php
```

### Before Production Deployment
```bash
php run_all_verifications.php
```

---

## Understanding the Output

### ✅ No Duplicates
```
✅ NO DUPLICATES FOUND - All tables are clean!
```
**Meaning:** Database is healthy, no action needed.

### ❌ Duplicates Found
```
❌ Found duplicates in column 'email':
   - email = 'user@example.com' appears 2 times
     ID: 1 | Created: 2026-02-01 10:00:00
     ID: 5 | Created: 2026-02-05 14:30:00
```
**Meaning:** Duplicate records exist, review and decide which to keep.

---

## Duplicate Removal Strategy

### Keep Priority Rules

**For most tables (oldest record kept):**
- users
- roles
- personal_information
- school_information
- ojt_infomation
- offices

**For attendance (newest record kept):**
- daily_time_records

### How It Works

1. **Identifies duplicates** based on unique columns
2. **Sorts records** by created_at timestamp
3. **Keeps first record** based on priority
4. **Removes remaining** duplicate records
5. **Logs all actions** for audit trail

---

## Safety Features

### Dry Run Mode
- Default mode in `remove_duplicates.php`
- Shows what would be removed
- Makes no actual changes
- Safe to run anytime

### Backup Recommendation
Before removing duplicates in live mode:
```bash
# Export current data
php export_data_direct.php
```

---

## Troubleshooting

### "Column does not exist"
**Cause:** Table structure different than expected  
**Solution:** Check table schema, update script if needed

### "Table does not exist"
**Cause:** Table not created yet  
**Solution:** Run migrations first: `php artisan migrate`

### "Connection refused"
**Cause:** Database not accessible  
**Solution:** Check .env file and database connection

---

## Related Documentation

- **DUPLICATE_CHECK_SUMMARY.md** - Detailed verification results
- **VERIFICATION_COMPLETE.md** - Overall database status
- **MIGRATION_STATUS.md** - Migration progress
- **TASK_COMPLETION_DUPLICATE_CHECK.md** - Task completion report

---

## Support

If you encounter issues:

1. Check database connection: `php artisan tinker --execute="DB::connection()->getPdo();"`
2. Verify table exists: `php artisan tinker --execute="DB::table('table_name')->count();"`
3. Review error logs: `storage/logs/laravel.log`
4. Run comprehensive check: `php run_all_verifications.php`

---

**Last Updated:** February 8, 2026  
**Status:** All checks passing ✅
