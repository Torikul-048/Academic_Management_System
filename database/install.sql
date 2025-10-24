-- ============================================
-- Complete Installation Script
-- Run this file to set up the entire database
-- ============================================

-- Create and use database
CREATE DATABASE IF NOT EXISTS Academic_Management_System;
USE Academic_Management_System;

-- Note: After running this script, execute the following files in order:
-- 1. schema.sql       - Creates tables
-- 2. sample_data.sql  - Inserts sample data
-- 3. views.sql        - Creates views
-- 4. procedures.sql   - Creates stored procedures
-- 5. triggers.sql     - Creates triggers

-- Alternatively, import them via phpMyAdmin or use command line:
-- mysql -u root Academic_Management_System < database/schema.sql
-- mysql -u root Academic_Management_System < database/sample_data.sql
-- mysql -u root Academic_Management_System < database/views.sql
-- mysql -u root Academic_Management_System < database/procedures.sql
-- mysql -u root Academic_Management_System < database/triggers.sql

SELECT 'Database Academic_Management_System created successfully!' as Status;
SELECT 'Please import the SQL files in the order listed above.' as NextStep;
