# OJT End Date Auto-Calculation Implementation

## Summary
Implemented automatic calculation of OJT end date based on required hours and start date, with supervisor field locked for coordinators.

## Changes Made

### 1. Created Auto-Calculation JavaScript (`public/js/ojt-date-calculator.js`)
- Calculates OJT end date automatically based on:
  - Required OJT hours (default: 486 hours)
  - OJT start date
  - 8 hours per working day (Monday-Friday only)
- Skips weekends (Saturday and Sunday) in calculation
- Updates end date field in real-time when start date or required hours change
- Makes end date field readonly with gray background

### 2. Updated Coordinator Students Edit Page (`resources/views/coordinator/students/edit.blade.php`)
- Added `ojt-date-calculator.js` script
- **OJT End Date Field:**
  - Now readonly with auto-calculated label
  - Shows helper text: "Calculated based on required hours (8hrs/day, Mon-Fri)"
  - Gray background to indicate it's auto-calculated
- **Supervisor Name Field:**
  - Now readonly for coordinators
  - Shows label: "Assigned by HTE Admin"
  - Gray background to indicate it's locked
  - Helper text: "Only HTE Admin and Admin can assign supervisors"
  - Placeholder: "To be assigned by HTE Admin"

### 3. Updated General Students Edit Page (`resources/views/students/personal_edit.blade.php`)
- Added `ojt-date-calculator.js` script
- **OJT End Date Field:**
  - Now readonly with auto-calculated label
  - Shows helper text: "Calculated based on required hours (8hrs/day, Mon-Fri)"
  - Gray background to indicate it's auto-calculated
- **Supervisor Name Field:**
  - Locked for both coordinators AND supervisors
  - Shows conditional label based on user role
  - Only HTE Admin and Admin can edit this field
  - Helper text for coordinators: "Only HTE Admin and Admin can assign supervisors"

## How It Works

### Auto-Calculation Logic
1. User enters or changes the OJT start date
2. User enters or changes the required OJT hours
3. JavaScript calculates working days needed: `Math.ceil(hours / 8)`
4. JavaScript adds working days to start date, skipping weekends
5. End date field is automatically populated and locked

### Example Calculation
- Required Hours: 486 hours
- Working Days Needed: 486 ÷ 8 = 60.75 → 61 days (rounded up)
- Start Date: January 2, 2025 (Thursday)
- End Date: March 28, 2025 (Friday) - after adding 61 working days

### Supervisor Assignment Permissions
- **Admin**: Can assign supervisors ✓
- **HTE Admin**: Can assign supervisors ✓
- **Coordinator**: Cannot assign supervisors (locked) ✗
- **Supervisor**: Cannot assign supervisors (locked) ✗

## Testing
Access the coordinator student edit page at:
- `/coordinator/students/{ojt_id}/edit`

Test scenarios:
1. Change start date → end date updates automatically
2. Change required hours → end date recalculates
3. Try to edit supervisor field as coordinator → field is readonly
4. Verify weekends are skipped in calculation

## Files Modified
1. `public/js/ojt-date-calculator.js` (NEW)
2. `resources/views/coordinator/students/edit.blade.php`
3. `resources/views/students/personal_edit.blade.php`
4. `app/Http/Controllers/CoordinatorController.php` (validation rules)
5. `app/Http/Controllers/StudentsController.php` (validation rules)

## Backend Validation
Added server-side validation to prevent past dates:
- `ojt_start_date` validation: `required|date|after_or_equal:today`
- This ensures users cannot select dates before today
- Applied to all student edit/update methods in both controllers

## Frontend Validation
Added HTML5 date input restrictions:
- `min="{{ date('Y-m-d') }}"` attribute on start date fields
- Helper text: "Cannot select past dates"
- Browser will prevent selecting dates before today

## Notes
- The calculation assumes 8 hours per working day (Monday-Friday)
- Weekends (Saturday and Sunday) are automatically excluded
- The end date field is readonly to prevent manual override
- Only Admin and HTE Admin roles can assign supervisors
- Coordinators can only view the assigned supervisor
- **Past dates are blocked both on frontend (HTML5) and backend (Laravel validation)**
