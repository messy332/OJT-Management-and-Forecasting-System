# 🚀 Quick Setup Instructions

## Your Situation
- ✅ Supabase project exists: https://pwwbocrcjkhlqzkxytks.supabase.co
- ❌ No tables created yet (empty database)
- ❌ Local machine can't connect due to DNS issues

## Solution: Manual Setup via Supabase Dashboard

### Step 1: Open Supabase SQL Editor (2 minutes)

1. Go to https://app.supabase.com
2. Log in to your account
3. Click on your project: **pwwbocrcjkhlqzkxytks**
4. Click **SQL Editor** in the left sidebar
5. Click **New Query** button

### Step 2: Run Setup Script (1 minute)

1. Open the file: **`supabase_complete_setup.sql`**
2. Copy the ENTIRE contents (Ctrl+A, Ctrl+C)
3. Paste into the Supabase SQL Editor
4. Click **Run** button (or press Ctrl+Enter)
5. Wait for it to complete (~10-30 seconds)

### Step 3: Verify Setup (1 minute)

After running the script, you should see results showing:

```
Tables Created: 13
Foreign Keys Created: 5
Roles Inserted: 6
```

You should also see a list of all tables and foreign keys.

### Step 4: Verify Foreign Keys

Run this query in the SQL Editor:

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

**Expected Result:** 5 rows showing:
- daily_time_records.ojt_id → ojt_infomation.ojt_id
- daily_time_records.student_id → personal_information.student_id
- ojt_infomation.school_id → school_information.school_id
- school_information.per_id → personal_information.per_id
- users.role_id → roles.id

✅ **If you see all 5 foreign keys, you're done!**

### Step 5: Mark Task Complete

Update `.kiro/specs/deployment-migration/step2-data-migration-guide.md`:

```markdown
- [x] Foreign keys are intact
```

## What This Script Does

1. ✅ Creates 13 tables (users, roles, personal_information, school_information, ojt_infomation, daily_time_records, etc.)
2. ✅ Creates all necessary indexes
3. ✅ Adds 5 foreign key constraints
4. ✅ Inserts 6 initial roles (Super Admin, Admin, HTE Admin, Coordinator, Supervisor, Student)
5. ✅ Runs verification queries

## Next Steps

After setup is complete:

1. **Fix DNS Issue** (optional, for local development):
   - Try changing DNS to Google DNS (8.8.8.8)
   - Check firewall settings
   - Try using a VPN
   - See `SUPABASE_MANUAL_SETUP_GUIDE.md` for detailed troubleshooting

2. **Import Your Data** (if you have existing MySQL data):
   - Once DNS is fixed, run: `php complete_migration_verification.php`
   - Or manually import via Supabase dashboard

3. **Proceed to Next Step**:
   - Open: `.kiro/specs/deployment-migration/step3-role-based-access-guide.md`
   - Continue with Role-Based Access Control implementation

## Troubleshooting

### If Script Fails

**Error: "relation already exists"**
- This is OK! It means some tables were already created
- The script will skip existing tables and continue

**Error: "foreign key constraint"**
- Make sure all tables are created first
- Try running just the foreign key section again

### If Foreign Keys Are Missing

Run this separately in SQL Editor:

```sql
ALTER TABLE school_information
ADD CONSTRAINT school_information_per_id_foreign
FOREIGN KEY (per_id) REFERENCES personal_information(per_id) ON DELETE CASCADE;

ALTER TABLE ojt_infomation
ADD CONSTRAINT ojt_infomation_school_id_foreign
FOREIGN KEY (school_id) REFERENCES school_information(school_id) ON DELETE CASCADE;

ALTER TABLE daily_time_records
ADD CONSTRAINT daily_time_records_student_id_foreign
FOREIGN KEY (student_id) REFERENCES personal_information(student_id) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE daily_time_records
ADD CONSTRAINT daily_time_records_ojt_id_foreign
FOREIGN KEY (ojt_id) REFERENCES ojt_infomation(ojt_id) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE users
ADD CONSTRAINT users_role_id_foreign
FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL;
```

## Files Reference

- **supabase_complete_setup.sql** - Complete setup script (run this!)
- **SUPABASE_MANUAL_SETUP_GUIDE.md** - Detailed guide with troubleshooting
- **VERIFY_FOREIGN_KEYS_INSTRUCTIONS.md** - Quick verification guide
- **FOREIGN_KEY_VERIFICATION_SUMMARY.md** - Complete documentation

## Summary

**Total Time:** ~5 minutes

1. Open Supabase SQL Editor
2. Copy and paste `supabase_complete_setup.sql`
3. Click Run
4. Verify 5 foreign keys exist
5. Mark task complete

That's it! Your database will be fully set up with all tables, indexes, and foreign keys.

