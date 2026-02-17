# Supabase PostgreSQL Database Setup Guide

## Objectives
This guide walks you through setting up a free PostgreSQL database on Supabase for the OJT Attendance System migration.

## Step 1: Create Supabase Account
1. Go to [https://supabase.com](https://supabase.com)
2. Click "Start your project" or "Sign Up"
3. Sign up using:
   - GitHub account (recommended)
   - Google account
   - Email and password

## Step 2: Create New Project
1. After logging in, click "New Project"
2. Fill in the project details:
   - **Project Name**: ojt-attendance-system
   - **Database Password**: Parminder#1010
   - **Region**: Choose the closest region to Philippines (e.g., Singapore, Tokyo, or Sydney)
   - **Pricing Plan**: Select "Free" tier
3. Click "Create new project"
4. Wait 2-3 minutes for the project to be provisioned

## Step 3: Get Database Connection Details
Once your project is ready:
1. Go to **Project Settings** (gear icon in sidebar)
2. Click on **Database** in the left menu
3. You'll see the connection details:

### Connection Info
```
Host: https://pwwbocrcjkhlqzkxytks.supabase.co
Database name: postgres
Port: 5432
User: postgres
Password: Parminder#1010
```

### Connection String
You'll also see a connection string that looks like:
```
postgresql://postgres:[YOUR-PASSWORD]@db.[your-project-ref].supabase.co:5432/postgres
```

## Step 4: Test Connection (Optional but Recommended)
### Using psql (if installed):
```bash
psql "postgresql://postgres:[YOUR-PASSWORD]@db.[your-project-ref].supabase.co:5432/postgres"
```
#php artisan migrate:status


### Using Supabase SQL Editor:
1. Go to **SQL Editor** in the Supabase dashboard
2. Run a test query:
```sql
SELECT version();
```
# PostgreSQL 17.6 on arch64-unknown-linux-gnu, compiled by gcc (GCC)

## Step 5: Configure Laravel Environment
1. Open your `.env` file
2. Update the database configuration:

```env
DB_CONNECTION=pgsql
DB_HOST=db.[your-project-ref].supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=[your-database-password]
```

3. Save the file
## Step 6: Verify PHP PostgreSQL Extension
Ensure your PHP installation has the PostgreSQL extension:
### Check if installed:
```bash
php -m | grep pdo_pgsql
```

### If not installed:
**Windows (XAMPP/WAMP):**
1. Open `php.ini`
2. Find and uncomment: `;extension=pdo_pgsql`
3. Remove the semicolon: `extension=pdo_pgsql`
4. Restart Apache
**Linux:**
```bash
sudo apt-get install php-pgsql
```
**macOS:**
```bash
brew install php-pgsql
```

## Step 7: Test Laravel Database Connection
Run this command to test the connection:
```bash
php artisan migrate:status
```

If successful, you should see a connection to your Supabase database.
## Security Best Practices
### 1. Secure Your Credentials
- Never commit `.env` file to version control
- Use strong, unique passwords
- Rotate passwords periodically

### 2. Enable Row Level Security (RLS)
In Supabase dashboard:
1. Go to **Authentication** > **Policies**
2. Enable RLS for sensitive tables
3. Create policies as needed

### 3. Connection Pooling
Supabase provides connection pooling by default. For Laravel, use the direct connection (port 5432).

### 4. SSL Connection
Supabase enforces SSL by default. Laravel's PostgreSQL driver handles this automatically.

## Supabase Free Tier Limits
- **Database Size**: 500 MB
- **Bandwidth**: 2 GB per month
- **API Requests**: 50,000 per month
- **Storage**: 1 GB
- **Concurrent Connections**: 60

These limits are sufficient for educational projects and small deployments.

## Troubleshooting
### Connection Timeout
- Check your firewall settings
- Verify the host URL is correct
- Ensure your IP isn't blocked

### Authentication Failed
- Double-check your password
- Ensure you're using the correct username (postgres)
- Try resetting the database password in Supabase settings

### SSL Connection Error
Add to your `.env`:
```env
DB_SSLMODE=require
```

### Too Many Connections
- Close unused connections
- Implement connection pooling
- Consider upgrading to a paid plan if needed

## Next Steps
You're now ready to proceed to **Task 2: Migrate database schema from MySQL to PostgreSQL**
## Support Resources
- Supabase Documentation: https://supabase.com/docs
- Supabase Community: https://github.com/supabase/supabase/discussions
- Laravel PostgreSQL: https://laravel.com/docs/database#postgresql
- PostgreSQL Documentation: https://www.postgresql.org/docs/

## Credentials Template
Save this information securely (use a password manager):

```
=== OJT Attendance System - Supabase Database ===
Project Name: ojt-attendance-system
Project URL: https://app.supabase.com/project/[your-project-ref]
Region: [your-selected-region]

Database Credentials:
- Host: db.[your-project-ref].supabase.co
- Port: 5432
- Database: postgres
- Username: postgres
- Password: [your-secure-password]

Connection String:
postgresql://postgres:[password]@db.[your-project-ref].supabase.co:5432/postgres

Created: [date]
Last Updated: [date]
```
