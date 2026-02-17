# Step 3: Implement Role-Based Access Control

## 📋 Overview
This step implements role-based access control (RBAC) to ensure only authorized users (supervisors and super admins) can access the scanner functionality.

---

## ✅ Prerequisites (Already Complete)
- Supabase PostgreSQL database set up
- Data migrated or fresh data seeded
- User roles defined in database

---

## 🎯 What You'll Build

A middleware system that:
- Checks user roles before allowing access
- Restricts scanner to supervisors and super admins
- Validates office assignments
- Provides proper error messages

---

## 📝 Step 3.1: Create Role Checking Middleware

### Generate Middleware

```bash
php artisan make:middleware CheckRole
```

### Edit the Middleware

Open `app/Http/Middleware/CheckRole.php` and add:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to access this page.');
        }

        $user = auth()->user();

        // Check if user has a role
        if (!$user->role) {
            return redirect()->route('home')
                ->with('error', 'Your account does not have a role assigned.');
        }

        // Get the role name
        $userRole = $user->role->role_name;

        // Check if user's role is in the allowed roles
        if (!in_array($userRole, $roles)) {
            return redirect()->route('home')
                ->with('error', 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
```

### Register Middleware

Open `bootstrap/app.php` and add the middleware alias:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add role middleware alias
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

---

## 👤 Step 3.2: Update User Model

### Verify User-Role Relationship

Open `app/Models/User.php` and ensure the role relationship exists:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'assigned_office',
        'coordinator_id',
        'created_by_hte_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the office assigned to the user.
     */
    public function office()
    {
        return $this->belongsTo(Office::class, 'assigned_office');
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $roleName): bool
    {
        return $this->role && $this->role->role_name === $roleName;
    }

    /**
     * Check if user has any of the specified roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->role && in_array($this->role->role_name, $roles);
    }
}
```

---

## 🗄️ Step 3.3: Verify Role Model

Open `app/Models/Role.php` and ensure it exists:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'role_name',
        'hierarchy_level',
    ];

    /**
     * Get the users for the role.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
```

---

## 🌱 Step 3.4: Seed Test Users for Each Role

### Create or Update RoleUserSeeder

```bash
php artisan make:seeder RoleUserSeeder
```

Edit `database/seeders/RoleUserSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Office;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if they don't exist
        $superAdmin = Role::firstOrCreate(
            ['role_name' => 'super_admin'],
            ['hierarchy_level' => 1]
        );

        $coordinator = Role::firstOrCreate(
            ['role_name' => 'coordinator'],
            ['hierarchy_level' => 2]
        );

        $supervisor = Role::firstOrCreate(
            ['role_name' => 'supervisor'],
            ['hierarchy_level' => 3]
        );

        $hostEstablishment = Role::firstOrCreate(
            ['role_name' => 'host_establishment'],
            ['hierarchy_level' => 3]
        );

        $student = Role::firstOrCreate(
            ['role_name' => 'student'],
            ['hierarchy_level' => 4]
        );

        // Create test office
        $office = Office::firstOrCreate(
            ['office_name' => 'IT Department'],
            [
                'office_code' => 'IT-001',
                'supervisor_name' => 'John Supervisor',
            ]
        );

        // Create super admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role_id' => $superAdmin->id,
            ]
        );

        // Create coordinator user
        User::firstOrCreate(
            ['email' => 'coordinator@example.com'],
            [
                'name' => 'Coordinator User',
                'password' => Hash::make('password'),
                'role_id' => $coordinator->id,
            ]
        );

        // Create supervisor user
        User::firstOrCreate(
            ['email' => 'supervisor@example.com'],
            [
                'name' => 'Supervisor User',
                'password' => Hash::make('password'),
                'role_id' => $supervisor->id,
                'assigned_office' => $office->id,
            ]
        );

        // Create host establishment user
        User::firstOrCreate(
            ['email' => 'hte@example.com'],
            [
                'name' => 'HTE User',
                'password' => Hash::make('password'),
                'role_id' => $hostEstablishment->id,
                'assigned_office' => $office->id,
            ]
        );

        // Create student user
        User::firstOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Student User',
                'password' => Hash::make('password'),
                'role_id' => $student->id,
                'assigned_office' => $office->id,
            ]
        );

        $this->command->info('Test users created successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Super Admin: admin@example.com / password');
        $this->command->info('Coordinator: coordinator@example.com / password');
        $this->command->info('Supervisor: supervisor@example.com / password');
        $this->command->info('HTE: hte@example.com / password');
        $this->command->info('Student: student@example.com / password');
    }
}
```

### Run the Seeder

```bash
php artisan db:seed --class=RoleUserSeeder
```

---

## 🧪 Step 3.5: Test Role-Based Access

### Create Test Routes

Add these test routes to `routes/web.php`:

```php
// Test routes for role-based access
Route::middleware(['auth'])->group(function () {
    
    // Scanner route - only supervisors and super admins
    Route::get('/scanner', function () {
        return 'Scanner Page - Access Granted!';
    })->middleware('role:supervisor,super_admin,host_establishment');

    // Admin route - only super admins
    Route::get('/admin/test', function () {
        return 'Admin Page - Access Granted!';
    })->middleware('role:super_admin');

    // Coordinator route
    Route::get('/coordinator/test', function () {
        return 'Coordinator Page - Access Granted!';
    })->middleware('role:coordinator,super_admin');
});
```

### Test Each Role

**Test 1: Login as Super Admin**
```
Email: admin@example.com
Password: password

Try accessing:
- /scanner (should work ✓)
- /admin/test (should work ✓)
- /coordinator/test (should work ✓)
```

**Test 2: Login as Supervisor**
```
Email: supervisor@example.com
Password: password

Try accessing:
- /scanner (should work ✓)
- /admin/test (should be blocked ✗)
- /coordinator/test (should be blocked ✗)
```

**Test 3: Login as Coordinator**
```
Email: coordinator@example.com
Password: password

Try accessing:
- /scanner (should be blocked ✗)
- /admin/test (should be blocked ✗)
- /coordinator/test (should work ✓)
```

**Test 4: Login as Student**
```
Email: student@example.com
Password: password

Try accessing:
- /scanner (should be blocked ✗)
- /admin/test (should be blocked ✗)
- /coordinator/test (should be blocked ✗)
```

---

## 🔧 Troubleshooting

### Error: "Call to undefined relationship [role]"

**Solution:** Make sure User model has the role relationship:
```php
public function role()
{
    return $this->belongsTo(Role::class);
}
```

### Error: "Middleware not found"

**Solution:** Check `bootstrap/app.php` has the middleware alias registered.

### Users Can't Login

**Solution:** Verify users exist:
```bash
php artisan tinker
>>> \App\Models\User::with('role')->get(['id', 'name', 'email', 'role_id'])
>>> exit
```

### Role Check Not Working

**Solution:** Clear cache:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

## ✅ Verification Checklist

Before moving to Step 4, verify:

- [ ] CheckRole middleware created and registered
- [ ] User model has role relationship
- [ ] Test users created for all roles
- [ ] Super admin can access scanner
- [ ] Supervisor can access scanner
- [ ] Coordinator cannot access scanner
- [ ] Student cannot access scanner
- [ ] Proper error messages displayed

---

## 🎯 Success Criteria

Step 3 is complete when:
- ✅ Role-based middleware working
- ✅ Test users created for each role
- ✅ Access control tested and verified
- ✅ Only authorized roles can access protected routes

---

## 📍 What's Next?

Once Step 3 is complete, proceed to:

**Next:** `step4-scanner-implementation-guide.md`

This will guide you through building the web-based QR scanner.

---

## 📊 Current Progress

```
[████████████████████████████████░░] 75% Complete

✅ Step 1: Supabase Setup
✅ Step 2: Data Migration
✅ Step 3: Role-Based Access (You are here)
⏸️ Step 4: Scanner Implementation
⏸️ Step 5: Deployment
```

---

**Estimated Time:** 30-45 minutes
**Difficulty:** Medium
**Last Updated:** February 8, 2026
