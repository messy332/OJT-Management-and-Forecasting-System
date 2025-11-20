# HTE Tasks View-Only Implementation

## Overview
Modified the HTE tasks management to show only students assigned to the HTE admin's office (based on `hte_name` field) and restrict actions to view-only mode.

## Changes Made

### 1. Controller Updates (`app/Http/Controllers/HteController.php`)

#### Modified `allTasks()` Method
- **Filtering by HTE Admin**: Added logic to filter students by `hte_name` matching the current HTE admin's name
- **Office Filtering**: Restricted office dropdown to only show offices where the HTE admin has assigned students
- **View-Only Flag**: Added `$viewOnly` variable passed to the view to control UI permissions

```php
// HTE Admin can only see students assigned to them (by hte_name)
if ($currentUser->isHteAdmin()) {
    $query->whereHas('schoolInformation.ojtInfomation', function ($q) use ($currentUser) {
        $q->where('hte_name', $currentUser->name);
    });
}
```

### 2. View Updates (`resources/views/hte/tasks.blade.php`)

#### Action Buttons (Table)
- **View Button**: Always visible for all users
- **Add Task Button**: Hidden when `$viewOnly` is true (HTE admins)
- **Delete All Tasks Button**: Hidden when `$viewOnly` is true (HTE admins)

```blade
@if(!isset($viewOnly) || !$viewOnly)
    <!-- Add and Delete buttons only shown for Super Admin -->
@endif
```

#### Modal Actions
- **Edit/Delete Buttons**: Conditionally rendered in the View Tasks modal based on `viewOnly` flag
- **JavaScript Updates**: All route URLs now dynamically use `/hte/` or `/admin/` prefix based on current URL

#### Route Handling
- Updated form action to use `route('hte.tasks')` instead of hardcoded admin route
- JavaScript functions now detect route prefix automatically:
  ```javascript
  const routePrefix = window.location.pathname.includes('/hte/') ? '/hte' : '/admin';
  ```

## User Experience

### For HTE Admins (e.g., CSUCC)
- **Can View**: All students assigned to their office (where `hte_name` matches their name)
- **Can View**: Task details for their assigned students
- **Cannot**: Add new tasks
- **Cannot**: Edit existing tasks
- **Cannot**: Delete tasks

### For Super Admins
- **Can View**: All students across all offices
- **Can**: Add, edit, and delete tasks for any student
- **Full Access**: All task management features

## Database Schema Reference

### `ojt_infomation` Table Fields Used
- `hte_name`: Stores the HTE office name (e.g., "CSUCC")
- `assigned_office`: The office where the student is assigned
- `student_id`: Links to the student's personal information

## Testing Checklist

- [ ] HTE admin can only see students assigned to their office
- [ ] HTE admin can view task details but cannot see edit/delete buttons
- [ ] HTE admin cannot access add task functionality
- [ ] Super admin can see all students and has full task management access
- [ ] Office filter dropdown only shows relevant offices for HTE admin
- [ ] Search functionality works correctly for filtered students
- [ ] Route URLs work correctly for both `/hte/tasks` and `/admin/tasks`

## Related Files
- `app/Http/Controllers/HteController.php` - Controller logic
- `resources/views/hte/tasks.blade.php` - View template
- `routes/web.php` - Route definitions (already configured)
- `app/Models/OjtInfomation.php` - Model with `hte_name` field

## Notes
- The `hte_name` field in the `ojt_infomation` table must match the HTE admin's `name` field in the `users` table
- Students without OJT records will not appear in the HTE admin's task list
- The view-only restriction is enforced at both the controller level (data filtering) and view level (UI hiding)
