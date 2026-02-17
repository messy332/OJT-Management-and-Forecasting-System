-- Check if migrations table exists and what migrations have been run
SELECT * FROM migrations 
WHERE migration LIKE '%foreign%' 
   OR migration LIKE '%school_information%'
   OR migration LIKE '%ojt_infomation%'
   OR migration LIKE '%role_id%'
ORDER BY batch, id;

-- Also check all migrations
SELECT COUNT(*) as total_migrations FROM migrations;

-- Check if tables exist
SELECT table_name 
FROM information_schema.tables 
WHERE table_schema = 'public' 
  AND table_type = 'BASE TABLE'
ORDER BY table_name;
