-- Manual Foreign Key Addition Script
-- Run this in Supabase SQL Editor if foreign keys are missing

-- This script will add all required foreign key constraints
-- It includes error handling to skip constraints that already exist

BEGIN;

-- 1. Add foreign key: school_information.per_id -> personal_information.per_id
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'school_information_per_id_foreign' 
        AND table_name = 'school_information'
    ) THEN
        -- First, ensure the column exists and has an index
        IF NOT EXISTS (
            SELECT 1 FROM pg_indexes 
            WHERE tablename = 'personal_information' 
            AND indexname LIKE '%per_id%'
        ) THEN
            CREATE INDEX IF NOT EXISTS personal_information_per_id_index 
            ON personal_information(per_id);
        END IF;
        
        -- Add the foreign key
        ALTER TABLE school_information
        ADD CONSTRAINT school_information_per_id_foreign
        FOREIGN KEY (per_id) 
        REFERENCES personal_information(per_id)
        ON DELETE CASCADE;
        
        RAISE NOTICE 'Added: school_information.per_id -> personal_information.per_id';
    ELSE
        RAISE NOTICE 'Already exists: school_information.per_id -> personal_information.per_id';
    END IF;
END $$;

-- 2. Add foreign key: ojt_infomation.school_id -> school_information.school_id
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'ojt_infomation_school_id_foreign' 
        AND table_name = 'ojt_infomation'
    ) THEN
        -- Add the foreign key
        ALTER TABLE ojt_infomation
        ADD CONSTRAINT ojt_infomation_school_id_foreign
        FOREIGN KEY (school_id) 
        REFERENCES school_information(school_id)
        ON DELETE CASCADE;
        
        RAISE NOTICE 'Added: ojt_infomation.school_id -> school_information.school_id';
    ELSE
        RAISE NOTICE 'Already exists: ojt_infomation.school_id -> school_information.school_id';
    END IF;
END $$;

-- 3. Add index and foreign key: daily_time_records.student_id -> personal_information.student_id
DO $$
BEGIN
    -- Ensure student_id column has an index in personal_information
    IF NOT EXISTS (
        SELECT 1 FROM pg_indexes 
        WHERE tablename = 'personal_information' 
        AND indexname LIKE '%student_id%'
    ) THEN
        CREATE INDEX IF NOT EXISTS personal_information_student_id_index 
        ON personal_information(student_id);
        RAISE NOTICE 'Added index on personal_information.student_id';
    END IF;
    
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'daily_time_records_student_id_foreign' 
        AND table_name = 'daily_time_records'
    ) THEN
        -- Add the foreign key
        ALTER TABLE daily_time_records
        ADD CONSTRAINT daily_time_records_student_id_foreign
        FOREIGN KEY (student_id) 
        REFERENCES personal_information(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE;
        
        RAISE NOTICE 'Added: daily_time_records.student_id -> personal_information.student_id';
    ELSE
        RAISE NOTICE 'Already exists: daily_time_records.student_id -> personal_information.student_id';
    END IF;
END $$;

-- 4. Add foreign key: daily_time_records.ojt_id -> ojt_infomation.ojt_id
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'daily_time_records_ojt_id_foreign' 
        AND table_name = 'daily_time_records'
    ) THEN
        -- Add the foreign key
        ALTER TABLE daily_time_records
        ADD CONSTRAINT daily_time_records_ojt_id_foreign
        FOREIGN KEY (ojt_id) 
        REFERENCES ojt_infomation(ojt_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE;
        
        RAISE NOTICE 'Added: daily_time_records.ojt_id -> ojt_infomation.ojt_id';
    ELSE
        RAISE NOTICE 'Already exists: daily_time_records.ojt_id -> ojt_infomation.ojt_id';
    END IF;
END $$;

-- 5. Add foreign key: users.role_id -> roles.id
DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.table_constraints 
        WHERE constraint_name = 'users_role_id_foreign' 
        AND table_name = 'users'
    ) THEN
        -- Add the foreign key
        ALTER TABLE users
        ADD CONSTRAINT users_role_id_foreign
        FOREIGN KEY (role_id) 
        REFERENCES roles(id)
        ON DELETE SET NULL;
        
        RAISE NOTICE 'Added: users.role_id -> roles.id';
    ELSE
        RAISE NOTICE 'Already exists: users.role_id -> roles.id';
    END IF;
END $$;

COMMIT;

-- Verify the foreign keys were added
SELECT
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
