# Scripts Directory

This directory contains utility scripts used during development and migration processes.

## Directory Structure

### `/migration`
Contains scripts used for database migration from MySQL to Supabase PostgreSQL:
- `add_missing_foreign_keys.php` - Adds missing foreign key constraints
- `setup_supabase_database.php` - Initial Supabase database setup
- `export_data_direct.php` - Direct data export utility
- `fix_contacts.php` - Fixes contact data issues
- `fix_hours_calculation.php` - Corrects hours calculation logic
- `remove_duplicates.php` - Removes duplicate records

### `/verification`
Contains scripts for verifying data integrity and migration success:
- `check_duplicates.php` - Checks for duplicate records
- `check_foreign_keys_pgsql.php` - Verifies foreign key constraints in PostgreSQL
- `check_record_counts.php` - Compares record counts between databases
- `check_roles_duplicates.php` - Checks for duplicate roles
- `check_table_structure.php` - Verifies table structure
- `check_test_users.php` - Validates test user accounts
- `complete_migration_verification.php` - Comprehensive migration verification
- `create_test_users.php` - Creates test users for testing
- `debug_student.php` - Debug utility for student records
- `final_verification.php` - Final verification before go-live
- `run_all_verifications.php` - Runs all verification scripts
- `test_relationships_quick.php` - Quick relationship testing
- `test-role-functionality.php` - Tests role-based functionality
- `verify_counts_mysql.php` - Verifies MySQL record counts
- `verify_foreign_keys.php` - General foreign key verification
- `verify_timestamps.php` - Verifies timestamp data
- `verify_user_relationships.php` - Verifies user relationship integrity

### `/sql`
Contains SQL scripts for database operations:
- `add_foreign_keys_manually.sql` - Manual foreign key addition script
- `check_migration_status.sql` - SQL queries to check migration status
- `supabase_complete_setup.sql` - Complete Supabase database setup script
- `nextgen.sql` - MySQL database dump/backup

## Usage

These scripts are primarily used during the migration process and for ongoing database maintenance. Most scripts can be run directly via PHP CLI:

```bash
php scripts/verification/run_all_verifications.php
```

For SQL scripts, execute them through your database client or psql:

```bash
psql -h your-host -U your-user -d your-database -f scripts/sql/supabase_complete_setup.sql
```

## Note

These scripts are development/migration utilities and should not be deployed to production environments.
