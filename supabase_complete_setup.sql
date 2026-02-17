-- ============================================================================
-- OJT Attendance System - Complete Supabase Database Setup
-- ============================================================================
-- Run this entire script in Supabase SQL Editor
-- This will create all tables, indexes, and foreign key constraints
-- ============================================================================

BEGIN;

-- ============================================================================
-- 1. CREATE TABLES
-- ============================================================================

-- Migrations table
CREATE TABLE IF NOT EXISTS migrations (
    id SERIAL PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INTEGER NOT NULL
);

-- Roles table
CREATE TABLE IF NOT EXISTS roles (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Users table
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

-- Personal Information table
CREATE TABLE IF NOT EXISTS personal_information (
    per_id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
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

-- School Information table
CREATE TABLE IF NOT EXISTS school_information (
    school_id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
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

-- OJT Information table
CREATE TABLE IF NOT EXISTS ojt_infomation (
    ojt_id SERIAL PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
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

-- Offices table
CREATE TABLE IF NOT EXISTS offices (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    created_by_hte_admin BIGINT,
    supervisor_name VARCHAR(255)
);

-- Daily Time Records table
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

-- Tasks table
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

-- Announcements table
CREATE TABLE IF NOT EXISTS announcements (
    id BIGSERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_by BIGINT NOT NULL,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Cache table
CREATE TABLE IF NOT EXISTS cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration INTEGER NOT NULL
);

-- Cache Locks table
CREATE TABLE IF NOT EXISTS cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INTEGER NOT NULL
);

-- Sessions table
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);

-- ============================================================================
-- 2. CREATE INDEXES
-- ============================================================================

CREATE INDEX IF NOT EXISTS personal_information_student_id_index 
ON personal_information(student_id);

CREATE INDEX IF NOT EXISTS personal_information_per_id_index 
ON personal_information(per_id);

CREATE INDEX IF NOT EXISTS sessions_user_id_index 
ON sessions(user_id);

CREATE INDEX IF NOT EXISTS sessions_last_activity_index 
ON sessions(last_activity);

-- ============================================================================
-- 3. ADD FOREIGN KEY CONSTRAINTS
-- ============================================================================

-- Foreign key: school_information.per_id -> personal_information.per_id
ALTER TABLE school_information
DROP CONSTRAINT IF EXISTS school_information_per_id_foreign;

ALTER TABLE school_information
ADD CONSTRAINT school_information_per_id_foreign
FOREIGN KEY (per_id) 
REFERENCES personal_information(per_id) 
ON DELETE CASCADE;

-- Foreign key: ojt_infomation.school_id -> school_information.school_id
ALTER TABLE ojt_infomation
DROP CONSTRAINT IF EXISTS ojt_infomation_school_id_foreign;

ALTER TABLE ojt_infomation
ADD CONSTRAINT ojt_infomation_school_id_foreign
FOREIGN KEY (school_id) 
REFERENCES school_information(school_id) 
ON DELETE CASCADE;

-- Foreign key: daily_time_records.student_id -> personal_information.student_id
ALTER TABLE daily_time_records
DROP CONSTRAINT IF EXISTS daily_time_records_student_id_foreign;

ALTER TABLE daily_time_records
ADD CONSTRAINT daily_time_records_student_id_foreign
FOREIGN KEY (student_id) 
REFERENCES personal_information(student_id) 
ON DELETE CASCADE 
ON UPDATE CASCADE;

-- Foreign key: daily_time_records.ojt_id -> ojt_infomation.ojt_id
ALTER TABLE daily_time_records
DROP CONSTRAINT IF EXISTS daily_time_records_ojt_id_foreign;

ALTER TABLE daily_time_records
ADD CONSTRAINT daily_time_records_ojt_id_foreign
FOREIGN KEY (ojt_id) 
REFERENCES ojt_infomation(ojt_id) 
ON DELETE CASCADE 
ON UPDATE CASCADE;

-- Foreign key: users.role_id -> roles.id
ALTER TABLE users
DROP CONSTRAINT IF EXISTS users_role_id_foreign;

ALTER TABLE users
ADD CONSTRAINT users_role_id_foreign
FOREIGN KEY (role_id) 
REFERENCES roles(id) 
ON DELETE SET NULL;

-- ============================================================================
-- 4. INSERT INITIAL DATA (Roles)
-- ============================================================================

INSERT INTO roles (name, description, created_at, updated_at) VALUES
('Super Admin', 'Full system access', NOW(), NOW()),
('Admin', 'Administrative access', NOW(), NOW()),
('HTE Admin', 'Higher Training Establishment Administrator', NOW(), NOW()),
('Coordinator', 'OJT Coordinator', NOW(), NOW()),
('Supervisor', 'Office Supervisor', NOW(), NOW()),
('Student', 'OJT Student', NOW(), NOW())
ON CONFLICT (name) DO NOTHING;

COMMIT;

-- ============================================================================
-- 5. VERIFICATION QUERIES
-- ============================================================================

-- Check tables created
SELECT 
    'Tables Created' as check_type,
    COUNT(*) as count 
FROM information_schema.tables 
WHERE table_schema = 'public' 
AND table_type = 'BASE TABLE';

-- Check foreign keys created
SELECT 
    'Foreign Keys Created' as check_type,
    COUNT(*) as count 
FROM information_schema.table_constraints 
WHERE constraint_type = 'FOREIGN KEY' 
AND table_schema = 'public';

-- List all tables
SELECT 
    'Table List' as info,
    table_name 
FROM information_schema.tables 
WHERE table_schema = 'public' 
AND table_type = 'BASE TABLE'
ORDER BY table_name;

-- List all foreign keys
SELECT
    'Foreign Key Details' as info,
    tc.table_name,
    kcu.column_name,
    ccu.table_name AS foreign_table_name,
    ccu.column_name AS foreign_column_name,
    rc.delete_rule
FROM information_schema.table_constraints AS tc
JOIN information_schema.key_column_usage AS kcu
    ON tc.constraint_name = kcu.constraint_name
JOIN information_schema.constraint_column_usage AS ccu
    ON ccu.constraint_name = tc.constraint_name
JOIN information_schema.referential_constraints AS rc
    ON rc.constraint_name = tc.constraint_name
WHERE tc.constraint_type = 'FOREIGN KEY'
    AND tc.table_schema = 'public'
ORDER BY tc.table_name;

-- Check roles inserted
SELECT 'Roles Inserted' as info, * FROM roles ORDER BY id;

-- ============================================================================
-- SETUP COMPLETE!
-- ============================================================================
-- Expected Results:
-- - Tables Created: 13+
-- - Foreign Keys Created: 5
-- - Roles Inserted: 6
-- ============================================================================
