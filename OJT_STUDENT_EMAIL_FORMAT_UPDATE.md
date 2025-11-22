# OJT Student Email Format Update

## Summary
Updated the default email format for OJT student accounts to use `firstname.lastname@gmail.com` (all lowercase).

## Changes Made

### 1. StudentsController.php
**Location:** `app/Http/Controllers/StudentsController.php`
**Method:** `createStudentUserAccount()`

**Before:**
```php
$username = $firstName . $lastName;
'email' => $student->email ?: $username . '@gmail.com',
```

**After:**
```php
$username = $firstName . $lastName;
// Email format: firstname.lastname@gmail.com (all lowercase)
$defaultEmail = strtolower($firstName . '.' . $lastName . '@gmail.com');
'email' => $student->email ?: $defaultEmail,
```

### 2. CoordinatorController.php
**Location:** `app/Http/Controllers/CoordinatorController.php`
**Method:** `storeStudent()`

**Before:**
```php
'email' => $validated['email'] ?: $username . '@gmail.com',
```

**After:**
```php
// Email format: firstname.lastname@gmail.com (all lowercase)
$defaultEmail = strtolower($firstName . '.' . $lastName . '@gmail.com');
'email' => $validated['email'] ?: $defaultEmail,
```

### 3. CreateLargeDatasetSeeder.php
**Location:** `database/seeders/CreateLargeDatasetSeeder.php`
**Method:** `createStudents()`

**Before:**
```php
$username = strtolower(preg_replace('/[^a-z0-9]/', '', $firstName . $lastName));
$email = $username . '@gmail.com';
```

**After:**
```php
$cleanFirstName = strtolower(preg_replace('/[^a-z0-9]/', '', $firstName));
$cleanLastName = strtolower(preg_replace('/[^a-z0-9]/', '', $lastName));
$username = $cleanFirstName . $cleanLastName;
// Email format: firstname.lastname@gmail.com (all lowercase)
$email = strtolower($cleanFirstName . '.' . $cleanLastName . '@gmail.com');
```

## Email Format Examples

| First Name | Last Name | Old Format | New Format |
|------------|-----------|------------|------------|
| Juan | Dela Cruz | juandelacruz@gmail.com | juan.delacruz@gmail.com |
| Maria | Santos | mariasantos@gmail.com | maria.santos@gmail.com |
| Pedro | Reyes | pedroreyes@gmail.com | pedro.reyes@gmail.com |

## Important Notes

1. **Username Format Unchanged:** The username format remains `firstnamelastname` (no spaces, no dots) for consistency with existing login system.

2. **Email Format:** The email format is now `firstname.lastname@gmail.com` (all lowercase with a dot separator).

3. **Special Characters:** Both first and last names are cleaned to remove special characters before generating the email.

4. **Duplicate Handling:** If an email already exists, a counter is appended (e.g., `juan.delacruz2@gmail.com`).

5. **Existing Students:** This change only affects NEW student accounts created after this update. Existing student accounts retain their current email addresses.

6. **Manual Email Entry:** If an email is manually provided during student creation, it will be used instead of the auto-generated format.

## Testing Recommendations

1. Create a new OJT student through the Coordinator interface
2. Create a new OJT student through the Admin interface
3. Run the seeder to verify bulk student creation
4. Verify login works with the new email format
5. Check that existing students can still log in with their old email format

## Default Credentials

- **Username:** firstnamelastname (e.g., juandelacruz)
- **Email:** firstname.lastname@gmail.com (e.g., juan.delacruz@gmail.com)
- **Password:** 12345678 (must be changed on first login)
