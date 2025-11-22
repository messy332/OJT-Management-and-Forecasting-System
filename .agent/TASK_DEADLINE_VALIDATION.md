# Task Deadline Validation - Prevent Past Dates

## Overview
This document describes the implementation of validation to prevent users from setting task deadlines to past dates when editing tasks. The validation is implemented at multiple levels for comprehensive protection.

## Implementation Summary

### 1. Server-Side Validation (Backend)

Added `after_or_equal:today` validation rule to the deadline field in the task update methods across all controllers that handle task editing.

#### Files Modified:
- **SupervisorController.php** (Line 775)
- **AdminController.php** (Line 1680)
- **HteController.php** (Line 1998)

#### Validation Rule:
```php
'deadline' => 'required|date|after_or_equal:today',
```

This ensures that even if client-side validation is bypassed, the server will reject any attempts to set a deadline to a previous date.

### 2. Client-Side Validation (Frontend)

#### HTML5 Validation
Added the `min` attribute to all deadline date input fields to leverage browser-built validation:

```html
<input type="date" 
       name="deadline" 
       id="deadline" 
       min="{{ date('Y-m-d') }}"
       ...>
```

#### Files Modified:
- **resources/views/supervisor/task_edit.blade.php** (Line 113)
- **resources/views/admin/task_edit.blade.php** (Line 126 - already had it)
- **resources/views/hte/task_edit.blade.php** (Line 126)

#### JavaScript Validation
Added custom JavaScript validation that:
1. Validates the deadline when the date input changes
2. Displays a user-friendly error message
3. Prevents form submission if the deadline is invalid
4. Provides visual feedback with red border on invalid input

#### Files Modified:
- **resources/views/supervisor/task_edit.blade.php** (Lines 187-221)
- **resources/views/admin/task_edit.blade.php** (Lines 207-253)
- **resources/views/hte/task_edit.blade.php** (Lines 221-269)

#### JavaScript Implementation:
```javascript
function validateDeadline() {
    const selectedDate = new Date(deadlineInput.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Reset time to start of day
    
    if (selectedDate < today) {
        deadlineInput.classList.add('border-red-500');
        deadlineError.textContent = 'Deadline cannot be a previous date. Please select today or a future date.';
        deadlineError.classList.remove('hidden');
        return false;
    } else {
        deadlineInput.classList.remove('border-red-500');
        deadlineError.textContent = '';
        deadlineError.classList.add('hidden');
        return true;
    }
}
```

## User Experience

### When User Tries to Select a Past Date:

1. **Browser Level**: Modern browsers will prevent selecting dates before today's date in the date picker
2. **On Change**: JavaScript immediately validates and shows error message
3. **On Submit**: Form submission is prevented with focus on the invalid field
4. **Server Level**: If somehow bypassed, server returns validation error

### Error Messages:
- **Client-side**: "Deadline cannot be a previous date. Please select today or a future date."
- **Server-side**: Laravel's default validation message for `after_or_equal:today`

## Testing

To test this feature:

1. **Valid Case**: Select today's date or a future date - should work normally
2. **Invalid Case (if browser allows)**: Try to manually enter a past date - should show error and prevent submission
3. **API/Direct POST**: Try to submit a past date via API - should be rejected by server validation

## Security Considerations

- **Multi-layer validation**: Client-side for UX, server-side for security
- **No bypass possible**: Even if JavaScript is disabled or manipulated, server validation catches it
- **Consistent across roles**: All user roles (Supervisor, Admin, HTE) have the same validation

## Roles Affected

- **Supervisor**: Can edit tasks for their assigned students
- **Admin**: Can edit all tasks
- **HTE Admin**: Can edit tasks for their organization
- **Coordinator**: View-only, no task editing capability

## Related Files

### Controllers:
- `/app/Http/Controllers/SupervisorController.php`
- `/app/Http/Controllers/AdminController.php`
- `/app/Http/Controllers/HteController.php`

### Views:
- `/resources/views/supervisor/task_edit.blade.php`
- `/resources/views/admin/task_edit.blade.php`
- `/resources/views/hte/task_edit.blade.php`

## Future Enhancements

Potential improvements that could be added:
1. Add validation for task creation (not just editing)
2. Consider timezone handling for international users
3. Add warning for deadlines that are very close (e.g., within 24 hours)
4. Implement business day validation (skip weekends/holidays)

## Notes

- The validation uses `after_or_equal:today` which allows setting the deadline to today's date
- Time component is handled separately and is not validated for past times on the current date
- The validation is consistent with the task creation validation which uses `after:today`
