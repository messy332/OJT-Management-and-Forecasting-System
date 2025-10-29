-- Fix the attendance table to make attend_id AUTO_INCREMENT
-- This will resolve the duplicate entry error for PRIMARY KEY

-- Step 1: Check current maximum attend_id
SELECT MAX(attend_id) as current_max_id FROM attendance;

-- Step 2: Modify the table structure to add AUTO_INCREMENT
ALTER TABLE `attendance` 
MODIFY COLUMN `attend_id` int(11) NOT NULL AUTO_INCREMENT;

-- Step 3: Set the AUTO_INCREMENT value to be higher than current maximum
-- Replace the number below with (current_max_id + 1) from Step 1
-- For example, if current max is 50, use 51:
ALTER TABLE `attendance` AUTO_INCREMENT = 51;

-- Alternative: If you want to reset completely and renumber all records:
-- This is more complex and requires backing up data first
-- 
-- CREATE TABLE attendance_backup AS SELECT * FROM attendance;
-- ALTER TABLE attendance DROP PRIMARY KEY;
-- ALTER TABLE attendance DROP COLUMN attend_id;
-- ALTER TABLE attendance ADD COLUMN attend_id INT AUTO_INCREMENT PRIMARY KEY FIRST;
-- 
-- Note: This alternative approach will change all existing attend_id values!