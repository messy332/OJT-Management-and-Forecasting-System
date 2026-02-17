# Verification Scripts

Run these to verify your migration is working:

## Foreign Keys
```bash
php check_foreign_keys_pgsql.php
```

## Relationships  
```bash
php test_relationships_quick.php
```

## Fix Missing Foreign Keys
```bash
psql -h [host] -U [user] -d postgres -f add_foreign_keys_manually.sql
```

See `VERIFY-FOREIGN-KEYS.md` for the full checklist.
