# Reset Password Setup

This guide explains how the reset-password feature works in this Laravel project and how to configure email delivery so password reset links are actually sent.

## What The Feature Does

When a user submits their email on the forgot-password page:

1. Laravel validates the email address
2. Laravel generates a password reset token
3. Laravel attempts to send a reset link email
4. The user clicks the link from their email
5. The user is taken to the reset-password page to set a new password

## Related Files

- `resources/views/auth/forgot-password.blade.php`
- `resources/views/auth/reset-password.blade.php`
- `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- `app/Http/Controllers/Auth/NewPasswordController.php`
- `config/mail.php`
- `.env`

## Important Note

If your `.env` has:

```env
MAIL_MAILER=log
```

Laravel will not send a real email.

Instead, it will write the email content to:

```text
storage/logs/laravel.log
```

This is useful for testing, but users will not receive anything in their inbox.

## How To Make Reset Password Send Real Emails

You need to configure SMTP in `.env`.

## Gmail SMTP Example

Use this in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourgmail@gmail.com
MAIL_PASSWORD=your_google_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=yourgmail@gmail.com
MAIL_FROM_NAME="NextGen"
```

## What Each Setting Means

- `MAIL_MAILER=smtp`: use real mail delivery
- `MAIL_HOST=smtp.gmail.com`: Gmail SMTP server
- `MAIL_PORT=587`: TLS SMTP port
- `MAIL_USERNAME`: your Gmail address
- `MAIL_PASSWORD`: your Google App Password
- `MAIL_ENCRYPTION=tls`: secure SMTP connection
- `MAIL_FROM_ADDRESS`: sender address shown in the email
- `MAIL_FROM_NAME`: sender name shown in the email

## Important: Use Google App Password

Do not use your normal Gmail password.

For Gmail SMTP, use a Google App Password.

### How To Get A Google App Password

1. Sign in to your Google account
2. Open `Google Account`
3. Go to `Security`
4. Turn on `2-Step Verification`
5. Search for `App passwords`
6. Create a new app password for mail
7. Copy the generated password
8. Paste it into:

```env
MAIL_PASSWORD=your_google_app_password
```

## After Updating `.env`

Run these commands:

```bash
php artisan config:clear
php artisan cache:clear
```

This makes Laravel reload the new mail settings.

## How To Test The Reset Password Feature

1. Start the Laravel app
2. Open the forgot-password page
3. Enter the email of an existing user
4. Click `Send Reset Link`
5. Check the email inbox of that user
6. Open the reset link
7. Enter the new password
8. Submit the reset form

## If You Still Use `MAIL_MAILER=log`

You can still test the reset feature by opening:

```text
storage/logs/laravel.log
```

Laravel will place the reset email content there, including the reset link.

## Common Problems

### Problem: Success message appears, but no email arrives

Possible causes:

- `MAIL_MAILER=log`
- wrong SMTP username or password
- missing Google App Password
- wrong sender address
- email went to spam folder

### Problem: Gmail rejects the login

Possible causes:

- using normal Gmail password instead of App Password
- 2-Step Verification is not enabled

### Problem: Reset link opens wrong URL

Check:

```env
APP_URL=http://127.0.0.1:8000
```

Make sure `APP_URL` matches the URL where your Laravel app is running.

## Development Alternatives

If you do not want to send real email while developing, you can use:

- Mailtrap
- Mailhog
- Papercut SMTP

These tools catch emails safely for testing.

## Summary

- `MAIL_MAILER=log` means email is logged, not sent
- use SMTP to send real reset emails
- Gmail SMTP works with an App Password
- clear config cache after changing `.env`
