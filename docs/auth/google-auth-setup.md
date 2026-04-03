# Google Auth Setup

This guide explains how to set up Google Sign In and Google Sign Up for this Laravel project.

## What This Feature Does

- `Sign in with Google` logs in an existing user whose email is already in the system.
- `Sign Up with Google` creates a new user account using the selected role on the registration page.

## Requirements

Before starting, make sure you have:

- a Google account
- access to [Google Cloud Console](https://console.cloud.google.com/)
- this Laravel project running locally
- the `laravel/socialite` package installed

Install Socialite if it is not installed yet:

```bash
composer require laravel/socialite
```

## Step 1: Open Google Cloud Console

1. Go to `https://console.cloud.google.com/`
2. Sign in with your preferred Google account
3. Create a new project or select an existing project

You can use your own Gmail account for this setup.

## Step 2: Configure the OAuth Consent Screen

1. In Google Cloud Console, open `APIs & Services`
2. Click `OAuth consent screen`
3. Choose `External`
4. Click `Create`
5. Fill in the basic app details:
   - App name: your project name
   - User support email: your email
   - Developer contact email: your email
6. Save and continue

If Google asks for more setup pages, continue with the defaults unless you have a specific requirement.

## Step 3: Add Test Users

If your app is still in testing mode:

1. Go to the `Test users` section
2. Add the Gmail accounts you will use for testing

Example:

- your own Gmail
- a second Gmail for testing sign up

## Step 4: Create OAuth Client Credentials

1. Go to `APIs & Services`
2. Open `Credentials`
3. Click `Create Credentials`
4. Choose `OAuth client ID`
5. Select `Web application`
6. Give it a name, for example:
   - `NextGen Local Auth`

## Step 5: Add Authorized URLs

If your Laravel app runs on `http://127.0.0.1:8000`, use:

### Authorized JavaScript origins

```text
http://127.0.0.1:8000
```

### Authorized redirect URIs

```text
http://127.0.0.1:8000/auth/google/callback
```

If your app uses `http://localhost:8000` instead, then use `localhost` everywhere instead of `127.0.0.1`.

The redirect URI must exactly match what is in the Laravel `.env` file.

## Step 6: Copy the Client ID and Client Secret

After creating the OAuth client, Google will show:

- `Client ID`
- `Client Secret`

Copy those values into your `.env` file.

## Step 7: Update the `.env` File

Add these values:

```env
GOOGLE_CLIENT_ID=your-client-id-here
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

Example:

```env
GOOGLE_CLIENT_ID=1234567890-abcdefg.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxxxxxxxxxxxxxx
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

## Step 8: Clear Laravel Config Cache

After updating `.env`, run:

```bash
php artisan config:clear
php artisan cache:clear
```

## Step 9: Test Google Sign In

Use the login page:

1. Open the login page
2. Click `Sign in with Google`
3. Choose a Google account
4. Google redirects back to the app
5. The system logs in the user only if the email already exists in the database

If the email is not registered, the login will fail.

## Step 10: Test Google Sign Up

Use the registration page:

1. Open the register page
2. Fill in the form if needed
3. Select a valid role
4. Click the Google button under `Or Sign Up With`
5. Choose a Google account
6. Google redirects back to the app
7. The system creates a new user if the email does not already exist
8. The user is logged in automatically

## Important Notes

- On Google Sign Up, the selected role is required before clicking the Google button
- Google Sign Up is only allowed for the roles shown on the register page
- `super_admin` and `ojt_student` are not allowed through this registration flow
- If a Google email already exists in the system, the app redirects the user to sign in instead

## Troubleshooting

### Error: Google login is missing configuration

Check that these are set in `.env`:

- `GOOGLE_CLIENT_ID`
- `GOOGLE_CLIENT_SECRET`
- `GOOGLE_REDIRECT_URI`

Then run:

```bash
php artisan config:clear
php artisan cache:clear
```

### Error: Google login is not ready yet. Install the Socialite package first

Run:

```bash
composer require laravel/socialite
```

### Error: redirect_uri_mismatch

This means the redirect URI in Google Cloud Console does not exactly match the `.env` value.

Make sure both are exactly the same, including:

- `127.0.0.1` vs `localhost`
- port number
- `/auth/google/callback`

### Error: Please choose a valid role before signing up with Google

Go back to the registration page and select a role before clicking the Google button.

## Related Files

- `app/Http/Controllers/Auth/GoogleAuthenticatedSessionController.php`
- `routes/auth.php`
- `config/services.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
