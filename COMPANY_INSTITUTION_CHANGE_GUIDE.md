# Company/Institution Field Change Guide

## Overview
Changed the "Supervisor Name" field to "Company/Institution" to better reflect that this field stores the company/institution name where the student is assigned, not the supervisor's personal name.

## Changes Made

### 1. Database Migration
**File:** `database/migrations/2025_11_20_000001_rename_supervisor_fname_to_company_institution.php`
- Created migration to rename column `supervisor_fname` to `company_institution`
- **Action Required:** Run `php artisan migrate` to apply this change

### 2. Form Label Updated
**File:** `resources/views/students/personal.blade.php`
- Changed label from "Supervisor Name" to "Company/Institution"
- Updated placeholder from "Full Name" to "Company/Institution Name"
- Field name remains `supervisor_fname` for now (will be updated after migration)

## Important Notes

### Database Column Name
The database column is being renamed from `supervisor_fname` to `company_institution`. However, the form field name (`name="supervisor_fname"`) should remain the same until you update the backend controllers to handle the new column name.

### Files That Reference `supervisor_fname`
The following files reference this field and may need updates:

#### Models:
- `app/Models/OjtInfomation.php` - Update fillable array
- `app/Models/User.php` - Update query

#### Controllers:
- `app/Http/Controllers/AdminController.php` - Multiple references
- `app/Http/Controllers/CoordinatorController.php` - Multiple references
- `app/Http/Controllers/StudentsController.php` - Multiple references
- `app/Http/Controllers/SupervisorController.php` - Multiple references

#### Views (Display):
- `resources/views/admin/students.blade.php`
- `resources/views/coordinator/students/index.blade.php`
- `resources/views/coordinator/students/edit.blade.php`
- `resources/views/students/personal_view.blade.php`
- And many other view files

## Recommended Approach

### Option 1: Keep Database Column Name (Easier)
- Keep the database column as `supervisor_fname`
- Only update the display labels in views to show "Company/Institution"
- No backend code changes needed
- **Delete the migration file** if choosing this option

### Option 2: Full Rename (More Work)
1. Run the migration to rename the database column
2. Update the Model's fillable array
3. Update all controller references from `supervisor_fname` to `company_institution`
4. Update all view files that display this field
5. Update all form field names from `supervisor_fname` to `company_institution`
6. Test thoroughly

## Current Status
- ✅ Form label updated to "Company/Institution"
- ✅ Migration file created
- ⏳ Migration not yet run
- ⏳ Backend code not yet updated
- ⏳ Other view files not yet updated

## Next Steps
1. Decide which approach to take (Option 1 or Option 2)
2. If Option 1: Delete the migration file and you're done
3. If Option 2: Run migration and update all references systematically
