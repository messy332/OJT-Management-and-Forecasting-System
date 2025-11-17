# Personal Information CRUD Implementation

## Overview
Implemented a hybrid CRUD system for OJT student personal information with role-based access control.

## Access Levels

### 1. Super Admin (Full CRUD)
- **Create**: Can add new students via `/students/personal/create`
- **Read**: Can view all students
- **Update**: Can edit any student via `/students/{perId}/edit`
- **Delete**: Can delete any student

### 2. Supervisor (View Only)
- **Read Only**: Can view students assigned to them
- **Access**: Limited to students where `ojt_infomation.supervisor_fname` matches their name
- **Actions Available**:
  - View student details (read-only)
  - Print DTR
  - Generate reports

### 3. Coordinator (View Only)
- **Read Only**: Can view students assigned to them
- **Access**: Limited to students where `ojt_infomation.coordinator_fname` matches their name
- **Actions Available**:
  - View student details (read-only)
  - Print DTR
  - Generate reports

## Implementation Details

### Routes Added
```php
// View route (accessible by all roles with permission checks)
Route::get('/students/{perId}/view', [StudentsController::class, 'view'])->name('students.view');
```

### Controller Methods

#### StudentsController::view($perId)
- Displays read-only student information
- Implements role-based access control:
  - Super Admin: Can view all students
  - Supervisor: Can only view their assigned students
  - Coordinator: Can only view their assigned students
- Returns 403 error if user doesn't have permission

### Views Created

#### resources/views/students/personal_view.blade.php
- Read-only display of student information
- Shows three sections:
  1. **Personal Information**: Name, contact, address, etc.
  2. **School Information**: School, course, year level, etc.
  3. **OJT Information**: Office, supervisor, hours, status, etc.
- Conditional "Edit" button (only for Super Admin)

### UI Changes

#### Supervisor/Coordinator Student List
- **View Button**: Opens read-only student details
- **Edit/Delete Buttons**: Hidden for Supervisor/Coordinator (only visible to Super Admin)
- **Add Student Button**: Hidden for Supervisor/Coordinator (only visible to Super Admin)

## Security Features

1. **Permission Checks**: View method validates user role and student assignment
2. **403 Forbidden**: Returns proper error if unauthorized access attempted
3. **Conditional UI**: Buttons only shown to authorized roles
4. **Database Validation**: Checks OJT assignments in database before granting access

## Database Relationships

The access control relies on these relationships:
```
personal_information
  └─ school_information
      └─ ojt_infomation (contains supervisor_fname and coordinator_fname)
```

## Usage Examples

### Super Admin
```php
// Can access all routes
GET /students/personal                    // List all students
GET /students/personal/create             // Create new student
GET /students/{perId}/view                // View any student
GET /students/{perId}/edit                // Edit any student
DELETE /students/{perId}                  // Delete any student
```

### Supervisor
```php
// Limited access
GET /supervisor/students/personal         // List assigned students only
GET /students/{perId}/view                // View assigned students only (403 if not assigned)
// Cannot access: create, edit, delete
```

### Coordinator
```php
// Limited access
GET /coordinator/students/personal        // List assigned students only
GET /students/{perId}/view                // View assigned students only (403 if not assigned)
// Cannot access: create, edit, delete
```

## Testing Checklist

- [x] Super Admin can view all students
- [x] Super Admin can edit/delete students
- [x] Supervisor can only view their assigned students
- [x] Supervisor cannot edit/delete students
- [x] Coordinator can only view their assigned students
- [x] Coordinator cannot edit/delete students
- [x] 403 error shown for unauthorized access
- [x] UI buttons conditionally displayed based on role

## Files Modified

1. `app/Http/Controllers/StudentsController.php` - Added view() method
2. `routes/web.php` - Added view route
3. `resources/views/students/personal_view.blade.php` - Created read-only view
4. `resources/views/supervisor/students/personal.blade.php` - Updated action buttons

## Notes

- The system uses the existing authentication and role middleware
- Access control is enforced at both the controller and view levels
- The view is fully responsive and matches the existing design system
- All existing functionality remains intact
