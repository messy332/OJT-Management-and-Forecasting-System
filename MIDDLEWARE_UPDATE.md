# Student Manager Middleware Update

## Change Summary
Updated `StudentManagerMiddleware` to grant HTE Admins access to student management routes.

## File Changed
`app/Http/Middleware/StudentManagerMiddleware.php`

## What Changed

### Before
```php
// Allow Super Admins, Supervisors, and Coordinators to manage students
if ($user->role->slug === 'super_admin' || $user->role->slug === 'supervisor' || $user->role->slug === 'coordinator') {
    return $next($request);
}
```

### After
```php
// Allow Super Admins, HTE Admins, Supervisors, and Coordinators to manage students
$allowedRoles = ['super_admin', 'hte_admin', 'supervisor', 'coordinator'];

if (in_array($user->role->slug, $allowedRoles)) {
    return $next($request);
}
```

## Routes Now Accessible by HTE Admin

The following routes are now accessible to HTE Admins:

### Student Management Routes
- `GET /students/personal` - List all students (Personal Information)
- `GET /students/personal/create` - Create new student form
- `POST /students/personal` - Store new student
- `GET /students/personal/{perId}/edit` - Edit student form
- `PUT /students/personal/{perId}` - Update student
- `DELETE /students/personal/{perId}` - Delete student

### School Information Routes
- `GET /students/school` - List school information
- `GET /students/school/create` - Create school info form
- `POST /students/school` - Store school info
- `GET /students/school/{schoolId}/edit` - Edit school info
- `PUT /students/school/{schoolId}` - Update school info
- `DELETE /students/school/{schoolId}` - Delete school info

### OJT Information Routes
- `GET /students/ojt` - List OJT information
- `GET /students/ojt/create` - Create OJT info form
- `POST /students/ojt` - Store OJT info
- `GET /students/ojt/{ojtId}/edit` - Edit OJT info
- `PUT /students/ojt/{ojtId}` - Update OJT info
- `DELETE /students/ojt/{ojtId}` - Delete OJT info

## Impact

### Positive
✅ HTE Admins can now fully manage student records
✅ HTE Admins can create, edit, and delete students
✅ HTE Admins have access to the main student management interface
✅ Consistent with the requirement for full student access

### Security
✅ Still requires authentication
✅ Still requires valid role assignment
✅ Only specific roles can access (super_admin, hte_admin, supervisor, coordinator)
✅ OJT students and other roles are still blocked

## Testing

To verify the change works:

1. Login as HTE Admin
2. Navigate to `/students/personal`
3. Should see the student list (no "Unauthorized access" error)
4. Try creating a new student
5. Try editing an existing student
6. Try deleting a student
7. Verify all CRUD operations work correctly

## Error Messages

### Old Error
```
Unauthorized access. Only Super Admins, Supervisors, and Coordinators can manage students.
```

### New Error (if unauthorized)
```
Unauthorized access. Only Super Admins, HTE Admins, Supervisors, and Coordinators can manage students.
```
