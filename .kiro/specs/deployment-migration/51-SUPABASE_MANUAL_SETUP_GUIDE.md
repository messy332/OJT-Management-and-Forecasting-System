# Manual Supabase Database Setup Guide

## Problem
Your local machine cannot connect to Supabase due to DNS resolution issues, but you can access the Supabase dashboard. We'll set up the database manually through the Supabase SQL Editor.

## Solution: Run Migrations Through Supabase Dashboard

### Step 1: Export Migration SQL from Laravel

Run this command to generate the SQL for all migrations:

```bash
php artisan schema:dump --database=pgsql --path=database/schema/supabase-schema.sql
```

**If that doesn't work**, we'll create the SQL manually (see Step 2).

### Step 2: Generate SQL Manually

I'll create a complete SQL script that you can run in Supabase SQL Editor.

Save this as `supabase_setup.sql` and run it in your Supabase SQL Editor:

```sql
-- Complete Database Setup for OJT Attendance System
-- Run this in Supabase SQL Editor

BEGIN;

-- Create migrations table
CREATE TABLE IF NOT EXISTS migrations (
    id SERIAL PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INTEGER NOT NULL
);

-- Create roles table
CREATE TABLE IF NOT EXISTS roles (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP,
    role_id BIGINT,
    is_active BOOLEAN DEFAULT true,
    last_login_at TIMESTAMP,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    password_changed_at TIMESTAMP,
    must_change_password BOOLEAN DEFAULT false,
    coordinator_id BIGINT,
    created_by_hte_admin BIGINT
);

-- Create personal_information table
CREATE TABLE IF NOT EXISTS personal_information (
    per_id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    fname VARCHAR(100) NOT NULL,
    mname VARCHAR(100),
    lname VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    birthdate DATE NOT NULL,
    contact_number VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    created_by_user_id BIGINT,
    updated_by_user_id BIGINT,
    office_id BIGINT
);

-- Create school_information table
CREATE TABLE IF NOT EXISTS school_information (
    school_id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    school_name VARCHAR(150) NOT NULL,
    department VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level VARCHAR(50) NOT NULL,
    semester VARCHAR(10) NOT NULL,
    section VARCHAR(20) NOT NULL,
    student_type VARCHAR(50) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    per_id INTEGER NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Create ojt_infomation table
CREATE TABLE IF NOT EXISTS ojt_infomation (
    ojt_id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    assigned_office VARCHAR(100) NOT NULL,
    required_ojt_hours INTEGER NOT NULL,
    hours_rendered DECIMAL(10,2) DEFAULT 0,
    ojt_start_date DATE NOT NULL,
    ojt_end_date DATE NOT NULL,
    company_institution VARCHAR(100),
    coordinator_fname VARCHAR(100) NOT NULL,
    coordinator_contact_number VARCHAR(30) NOT NULL,
    skills_specialization VARCHAR(50) NOT NULL,
    ojt_status VARCHAR(20) DEFAULT 'Pending',
    register_at TIMESTAMP,
    school_id INTEGER NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    manual_status_override BOOLEAN DEFAULT false,
    hte_name VARCHAR(255),
    hte_admin_id BIGINT
);

-- Create offices table
CREATE TABLE IF NOT EXISTS offices (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    created_by_hte_admin BIGINT,
    supervisor_name VARCHAR(255)
);

-- Create daily_time_records table
CREATE TABLE IF NOT EXISTS daily_time_records (
    id BIGSERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    ojt_id INTEGER,
    date DATE NOT NULL,
    time_in TIME,
    time_out TIME,
    hours_worked DECIMAL(5,2),
    status VARCHAR(20) DEFAULT 'Present',
    remarks TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Create tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id BIGSERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    assigned_to BIGINT,
    assigned_by BIGINT,
    status VARCHAR(50) DEFAULT 'pending',
    priority VARCHAR(50) DEFAULT 'medium',
    deadline TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Create announcements table
CREATE TABLE IF NOT EXISTS announcements (
    id BIGSERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_by BIGINT NOT NULL,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Create cache table
CREATE TABLE IF NOT EXISTS cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration INTEGER NOT NULL
);

-- Create cache_locks table
CREATE TABLE IF NOT EXISTS cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INTEGER NOT NULL
);

-- Create sessions table
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);

-- Create indexes
CREATE INDEX IF NOT EXISTS personal_information_student_id_index ON personal_information(student_id);
CREATE INDEX IF NOT EXISTS personal_information_per_id_index ON personal_information(per_id);
CREATE INDEX IF NOT EXISTS sessions_user_id_index ON sessions(user_id);
CREATE INDEX IF NOT EXISTS sessions_last_activity_index ON sessions(last_activity);

-- Add foreign keys
ALTER TABLE school_information
DROP CONSTRAINT IF EXISTS school_information_per_id_foreign,
ADD CONSTRAINT school_information_per_id_foreign
FOREIGN KEY (per_id) REFERENCES personal_information(per_id) ON DELETE CASCADE;

ALTER TABLE ojt_infomation
DROP CONSTRAINT IF EXISTS ojt_infomation_school_id_foreign,
ADD CONSTRAINT ojt_infomation_school_id_foreign
FOREIGN KEY (school_id) REFERENCES school_information(school_id) ON DELETE CASCADE;

ALTER TABLE daily_time_records
DROP CONSTRAINT IF EXISTS daily_time_records_student_id_foreign,
ADD CONSTRAINT daily_time_records_student_id_foreign
FOREIGN KEY (student_id) REFERENCES personal_information(student_id) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE daily_time_records
DROP CONSTRAINT IF EXISTS daily_time_records_ojt_id_foreign,
ADD CONSTRAINT daily_time_records_ojt_id_foreign
FOREIGN KEY (ojt_id) REFERENCES ojt_infomation(ojt_id) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE users
DROP CONSTRAINT IF EXISTS users_role_id_foreign,
ADD CONSTRAINT users_role_id_foreign
FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL;

COMMIT;

-- Verify setup
SELECT 'Tables created:' as status, COUNT(*) as count 
FROM information_schema.tables 
WHERE table_schema = 'public' AND table_type = 'BASE TABLE';

SELECT 'Foreign keys created:' as status, COUNT(*) as count 
FROM information_schema.table_constraints 
WHERE constraint_type = 'FOREIGN KEY' AND table_schema = 'public';
```

### Step 3: Run the SQL in Supabase

1. Go to https://app.supabase.com
2. Log in and select your project: **pwwbocrcjkhlqzkxytks**
3. Click **SQL Editor** in the left sidebar
4. Click **New Query**
5. Copy and paste the entire SQL script above
6. Click **Run** (or press Ctrl+Enter)

### Step 4: Verify Setup

After running the script, run this verification query:

```sql
-- Check tables
SELECT table_name 
FROM information_schema.tables 
WHERE table_schema = 'public' AND table_type = 'BASE TABLE'
ORDER BY table_name;

-- Check foreign keys
SELECT
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table_name,
    ccu.column_name AS foreign_column_name
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
WHERE tc.constraint_type = 'FOREIGN KEY'
    AND tc.table_schema = 'public'
ORDER BY tc.table_name;
```

**Expected Results:**
- **Tables:** Should see 13+ tables including roles, users, personal_information, school_information, ojt_infomation, daily_time_records, etc.
- **Foreign Keys:** Should see 5 foreign key relationships

### Step 5: Seed Initial Data

Run this SQL to add initial roles:

```sql
INSERT INTO roles (name, description, created_at, updated_at) VALUES
('Super Admin', 'Full system access', NOW(), NOW()),
('Admin', 'Administrative access', NOW(), NOW()),
('HTE Admin', 'Higher Training Establishment Administrator', NOW(), NOW()),
('Coordinator', 'OJT Coordinator', NOW(), NOW()),
('Supervisor', 'Office Supervisor', NOW(), NOW()),
('Student', 'OJT Student', NOW(), NOW())
ON CONFLICT (name) DO NOTHING;

-- Verify roles were inserted
SELECT * FROM roles ORDER BY id;
```

### Step 6: Update Your .env File

Once the database is set up, update your local `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.pwwbocrcjkhlqzkxytks
DB_PASSWORD=Parminder#1010
DB_SSLMODE=require
```

### Step 7: Test Connection from Laravel

Try connecting from Laravel:

```bash
php artisan tinker
```

Then run:
```php
DB::connection()->getPdo();
echo "Connected successfully!";
```

## Troubleshooting DNS Issues

If you still can't connect from your local machine:

### Option 1: Check Hosts File

Add this to your hosts file (`C:\Windows\System32\drivers\etc\hosts`):

```
# Add Supabase host (you'll need to find the IP first)
# Run: ping db.pwwbocrcjkhlqzkxytks.supabase.co
# Then add: [IP_ADDRESS] db.pwwbocrcjkhlqzkxytks.supabase.co
```

### Option 2: Use Different DNS

Change your DNS to Google DNS:
- Primary: 8.8.8.8
- Secondary: 8.8.4.4

### Option 3: Check Firewall

Ensure port 5432 is not blocked by your firewall.

### Option 4: Use VPN

If your ISP is blocking Supabase, try using a VPN.

## Next Steps After Setup

Once the database is set up and you can connect:

1. ✅ Mark "Foreign keys are intact" as complete
2. Import your MySQL data (if you have existing data)
3. Or seed fresh test data
4. Proceed to Step 3: Role-Based Access Control

## Summary

Since you can't connect from PHP due to DNS issues, you'll need to:
1. **Run the SQL script manually** in Supabase SQL Editor
2. **Verify** tables and foreign keys were created
3. **Fix DNS issues** on your local machine to connect from Laravel
4. **Import data** once connection is working

The database will be fully set up after running the SQL script, even if your local machine can't connect yet.

