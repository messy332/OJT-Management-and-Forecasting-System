-- Update all existing OJT records to require 486 hours
UPDATE ojt_infomation 
SET required_ojt_hours = 486;

-- Verify the update
SELECT 
    COUNT(*) as total_records,
    MIN(required_ojt_hours) as min_hours,
    MAX(required_ojt_hours) as max_hours,
    AVG(required_ojt_hours) as avg_hours
FROM ojt_infomation;
