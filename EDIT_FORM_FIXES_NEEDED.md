# Edit Form Fixes Needed

## Issues Found in `/students/{id}/edit` form:

1. **Gender field** - Still has "Other" option (should only be Male/Female like Add form)
2. **Age minimum** - Set to 16, should be 18
3. **Date of Birth** - Min age set to 16, should be 18
4. **Label "Supervisor Name"** - Should be "Company/Institution"
5. **Label "Gender"** - Should be "Sex"
6. **Missing JavaScript validation** - No real-time validation like Add form
7. **Special characters** - Not restricted like in Add form
8. **Capitalization** - Not enforced like in Add form
9. **Required OJT Hours** - Should be readonly at 486
10. **OJT End Date** - Should be auto-calculated and readonly
11. **Hours Rendered** - Should be readonly
12. **Missing error divs** - No error-message divs for real-time validation

## Files to Update:
- `resources/views/students/personal_edit.blade.php` - Main edit form
- Apply same validation script from `personal.blade.php`

## Key Changes Needed:
1. Change "Gender" to "Sex" and remove "Other" option
2. Update age minimum from 16 to 18
3. Change "Supervisor Name" label to "Company/Institution"
4. Add all the JavaScript validation from the Add form
5. Make Required OJT Hours readonly at 486
6. Make OJT End Date auto-calculated and readonly
7. Add error-message divs for each field
8. Add Alpine.js data for calculations
9. Restrict special characters
10. Enforce capitalization
