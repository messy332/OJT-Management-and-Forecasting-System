# OJT Required Hours Update - 486 Hours Standard

## Summary
All students must now render **486 hours** as the standard OJT requirement. This update ensures consistency across the system.

## Changes Made

### 1. Database Seeders
- **StudentsDataSeeder.php**: Changed from random hours (240, 360, 480) to fixed 486 hours
- **CEITSystemSeeder.php**: Changed from 240 hours to 486 hours

### 2. Forms (Default Values)
- **resources/views/students/personal_create.blade.php**: Default value set to 486
- **resources/views/students/personal_edit.blade.php**: Default value set to 486
- **resources/views/students/personal.blade.php**: Default value set to 486
- **resources/views/coordinator/students/edit.blade.php**: Default value set to 486

### 3. Controllers
- **app/Http/Controllers/AdminController.php**: Changed from 480 to 486 hours when creating OJT records

### 4. Database Migration
- **database/migrations/2025_11_17_000000_update_required_hours_to_486.php**: 
  - New migration to update all existing OJT records to 486 hours

## How to Apply Changes

### For Existing Database Records
Run the migration to update all existing records:
```bash
php artisan migrate
```

This will update all existing `ojt_infomation` records to have `required_ojt_hours = 486`.

### For New Records
All new student OJT records will automatically default to 486 hours in the forms.

## Notes
- Users can still manually adjust the hours if needed (the field remains editable)
- The standard is now clearly indicated with placeholder text: "486 hours (standard)"
- All progress calculations throughout the system will now be based on the 486-hour requirement
