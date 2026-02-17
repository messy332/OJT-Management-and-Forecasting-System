# Foreign Key Verification Checklist

## Quick Verification (5 minutes)

### 1. Run the check script
```bash
php check_foreign_keys_pgsql.php
```

### 2. Look for this output
- ✅ "ALL FOREIGN KEY INTEGRITY CHECKS PASSED" = You're done, move to next task
- ❌ "NO FOREIGN KEYS FOUND" = Run step 3
- ❌ "ORPHANED RECORDS DETECTED" = Run step 4

### 3. If foreign keys missing
```bash
# Add them manually
psql -h db.pwwbocrcjkhlqzkxytks.supabase.co -U postgres.pwwbocrcjkhlqzkxytks -d postgres -f add_foreign_keys_manually.sql
```

### 4. If orphaned records found
```bash
# Check which records are orphaned (script will show them)
# Delete or fix them in Supabase dashboard
# Re-run step 1
```

## Done?
- [ ] Script shows all checks passed
- [ ] No orphaned records
- [ ] Mark task 2.4 complete in tasks.md

## Files You Need
- `check_foreign_keys_pgsql.php` - Main verification script
- `add_foreign_keys_manually.sql` - Fix missing constraints

That's it. Don't overthink it.
