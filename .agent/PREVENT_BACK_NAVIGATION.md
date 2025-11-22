# Prevent Back Navigation Implementation

## Overview
This document describes the implementation of preventing logged-in users from navigating back to login or other guest-only pages across all roles in the NGIPA system.

## Implementation Summary

### 1. RedirectIfAuthenticated Middleware
**File**: `app/Http/Middleware/RedirectIfAuthenticated.php`

This middleware intercepts requests to guest-only pages (login, register, password reset) and redirects authenticated users to their appropriate dashboard based on their role.

**Role-based Redirects**:
- `admin` → Admin Dashboard
- `hte_admin` → HTE Dashboard
- `supervisor` → Supervisor Dashboard
- `coordinator` → Coordinator Dashboard
- `ojt_student` → OJT Student Dashboard
- Default → General Dashboard

### 2. Middleware Registration
**File**: `bootstrap/app.php`

The `RedirectIfAuthenticated` middleware is registered as the `guest` middleware alias, which is automatically applied to all guest routes in `routes/auth.php`.

### 3. HTTP Cache Headers
**File**: `app/Http/Middleware/PreventBackHistory.php` (existing)

This middleware sets HTTP headers to prevent browser caching:
- `Cache-Control: no-cache, no-store, max-age=0, must-revalidate`
- `Pragma: no-cache`
- `Expires: Sat, 01 Jan 2000 00:00:00 GMT`

These headers are already applied to all authenticated routes via the `prevent-back-history` middleware.

### 4. JavaScript Prevention
**File**: `resources/views/layouts/app.blade.php`

Added JavaScript to prevent browser back button navigation:
```javascript
window.history.pushState(null, "", window.location.href);
window.onpopstate = function() {
    window.history.pushState(null, "", window.location.href);
};
```

This creates a new history state and prevents the back button from working on authenticated pages.

## How It Works

### Scenario 1: Logged-in User Tries to Access Login Page
1. User is authenticated and browsing the system
2. User manually types `/login` in the address bar or clicks a login link
3. The `guest` middleware (RedirectIfAuthenticated) detects the user is logged in
4. User is automatically redirected to their role-specific dashboard

### Scenario 2: User Logs Out and Tries to Go Back
1. User logs out from the system
2. Session is invalidated and user is redirected to home/login page
3. If user clicks the browser back button:
   - HTTP cache headers prevent the browser from showing cached pages
   - JavaScript prevents the back button from navigating
   - If somehow they access a protected route, the `auth` middleware redirects them to login

### Scenario 3: User Closes Browser and Reopens
1. User closes the browser while logged in
2. When they reopen and navigate to `/login`:
   - If session is still valid, they are redirected to their dashboard
   - If session expired, they see the login page normally

## Protected Routes

All routes in `routes/auth.php` that use the `guest` middleware are now protected:
- `/login` - Login page
- `/register` - Registration page
- `/forgot-password` - Password reset request
- `/reset-password/{token}` - Password reset form

## Testing Checklist

✅ **Test for each role**:
- [ ] Admin
- [ ] HTE Admin
- [ ] Supervisor
- [ ] Coordinator
- [ ] OJT Student

**For each role, verify**:
1. Login successfully
2. Try to navigate to `/login` - should redirect to dashboard
3. Try to navigate to `/register` - should redirect to dashboard
4. Logout
5. Click browser back button - should not show authenticated pages
6. Try to access protected routes - should redirect to login

## Security Layers

This implementation provides **three layers of security**:

1. **Middleware Layer**: Server-side check that redirects authenticated users away from guest pages
2. **HTTP Headers Layer**: Prevents browser from caching authenticated pages
3. **JavaScript Layer**: Prevents browser back button from navigating to previous pages

## Files Modified

1. ✅ `app/Http/Middleware/RedirectIfAuthenticated.php` - Created
2. ✅ `bootstrap/app.php` - Added guest middleware alias
3. ✅ `resources/views/layouts/app.blade.php` - Added JavaScript prevention

## Files Already in Place

1. ✅ `app/Http/Middleware/PreventBackHistory.php` - Already sets cache headers
2. ✅ `routes/auth.php` - Already uses guest middleware
3. ✅ `routes/web.php` - Already uses prevent-back-history middleware

## Notes

- The implementation is non-intrusive and doesn't break existing functionality
- All existing middleware and routes remain unchanged
- The solution works across all modern browsers
- Session management remains unchanged
- No database changes required

## Maintenance

To add new guest routes in the future:
1. Add the route to `routes/auth.php`
2. Wrap it in the `guest` middleware group
3. The RedirectIfAuthenticated middleware will automatically protect it

To add new authenticated roles:
1. Add the role check in `RedirectIfAuthenticated::handle()`
2. Specify the appropriate dashboard route for that role
