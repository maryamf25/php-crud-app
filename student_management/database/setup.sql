-- ============================================
-- Student Management System - Database Setup
-- ============================================
-- This script creates the database, table, and sample data
-- Run this in phpMyAdmin SQL tab or MySQL command line

-- Step 1: Create Database
-- DROP DATABASE IF EXISTS student_management;  -- Uncomment to reset
CREATE DATABASE IF NOT EXISTS student_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Step 2: Use the Database
USE student_management;

-- Step 3: Create Students Table
CREATE TABLE IF NOT EXISTS students (
    -- Primary Key: Unique identifier for each student
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Student Information
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100) DEFAULT NULL,
    age INT DEFAULT NULL,
    
    -- Metadata
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes for performance
    INDEX idx_email (email),
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 4: Insert Sample Data (Optional)
INSERT INTO students (name, email, course, age) VALUES
('Alice Johnson', 'alice.johnson@university.edu', 'Computer Science', 20),
('Bob Smith', 'bob.smith@university.edu', 'Mathematics', 22),
('Charlie Brown', 'charlie.brown@university.edu', 'Physics', 19),
('Diana Prince', 'diana.prince@university.edu', 'Engineering', 21),
('Eve Adams', 'eve.adams@university.edu', 'Biology', 23),
('Frank Miller', 'frank.miller@university.edu', 'Chemistry', 20),
('Grace Lee', 'grace.lee@university.edu', 'Computer Science', 22),
('Henry Wilson', 'henry.wilson@university.edu', 'Business', 24);

-- Step 5: Verify Setup
SELECT 
    COUNT(*) as total_students,
    MIN(age) as youngest,
    MAX(age) as oldest,
    AVG(age) as average_age
FROM students;

-- Display all students
SELECT * FROM students ORDER BY created_at DESC;

-- ============================================
-- Table Structure Explanation
-- ============================================

/*
Column Details:

1. id (INT, AUTO_INCREMENT, PRIMARY KEY)
   - Automatically generates unique number for each student
   - Starts at 1, increments by 1
   - Cannot be NULL
   - Used as primary identifier

2. name (VARCHAR(100), NOT NULL)
   - Stores student full name
   - Maximum 100 characters
   - Required field (cannot be empty)

3. email (VARCHAR(100), NOT NULL, UNIQUE)
   - Stores student email address
   - Maximum 100 characters
   - Required field
   - UNIQUE constraint prevents duplicate emails
   - Indexed for faster lookups

4. course (VARCHAR(100), DEFAULT NULL)
   - Stores student's course/major
   - Optional field
   - Can be NULL if not specified

5. age (INT, DEFAULT NULL)
   - Stores student age
   - Optional field
   - Can be NULL if not specified

6. created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
   - Automatically records when record was created
   - Cannot be manually changed

7. updated_at (TIMESTAMP, ON UPDATE CURRENT_TIMESTAMP)
   - Automatically updates when record is modified
   - Useful for tracking changes
*/

-- ============================================
-- Useful Queries for Testing
-- ============================================

-- Count total students
SELECT COUNT(*) as total FROM students;

-- Find students by course
SELECT * FROM students WHERE course = 'Computer Science';

-- Find students by age range
SELECT * FROM students WHERE age BETWEEN 20 AND 22;

-- Search by name (partial match)
SELECT * FROM students WHERE name LIKE '%John%';

-- Get students ordered by name
SELECT * FROM students ORDER BY name ASC;

-- Get most recently added students
SELECT * FROM students ORDER BY created_at DESC LIMIT 5;

-- ============================================
-- Additional Constraints (Optional)
-- ============================================

-- Add age validation (if you want to enforce age limits)
ALTER TABLE students ADD CONSTRAINT chk_age CHECK (age >= 16 AND age <= 100);

-- Add email format validation (basic check)
-- Note: It's better to validate in PHP using filter_var()
-- ALTER TABLE students ADD CONSTRAINT chk_email CHECK (email LIKE '%@%.%');

-- ============================================
-- Maintenance Queries
-- ============================================

-- View table structure
DESCRIBE students;

-- Show indexes
SHOW INDEX FROM students;

-- Count records per course
SELECT course, COUNT(*) as student_count 
FROM students 
GROUP BY course 
ORDER BY student_count DESC;

-- Find duplicate emails (should return 0 rows if UNIQUE working)
SELECT email, COUNT(*) as count 
FROM students 
GROUP BY email 
HAVING count > 1;

-- ============================================
-- Backup and Restore
-- ============================================

/*
To backup database:
mysqldump -u root -p student_management > backup.sql

To restore database:
mysql -u root -p student_management < backup.sql
*/

-- ============================================
-- Troubleshooting
-- ============================================

/*
If you get "Table already exists" error:
1. Drop the table first: DROP TABLE students;
2. Or use: CREATE TABLE IF NOT EXISTS students ...

If you get "Database already exists" error:
1. Use: CREATE DATABASE IF NOT EXISTS student_management;
2. Or drop first: DROP DATABASE student_management;

If you get "Duplicate entry" error:
- Email already exists (UNIQUE constraint)
- Use different email or UPDATE existing record

If you can't delete records:
- Check for foreign key constraints
- Use: SET FOREIGN_KEY_CHECKS=0; (temporarily)
*/

-- ============================================
-- Security Notes
-- ============================================

/*
IMPORTANT: For production use:

1. Create separate database user (not root):
   CREATE USER 'student_app'@'localhost' IDENTIFIED BY 'secure_password';
   GRANT SELECT, INSERT, UPDATE, DELETE ON student_management.* TO 'student_app'@'localhost';
   FLUSH PRIVILEGES;

2. Never use root user in config.php

3. Use strong passwords (not empty string)

4. Limit privileges (don't grant ALL)

5. Enable SSL for database connections

6. Regular backups

7. Monitor for suspicious queries
*/

-- ============================================
-- Advanced Features (Optional)
-- ============================================

-- Add soft delete column (mark as deleted instead of removing)
-- ALTER TABLE students ADD COLUMN is_deleted BOOLEAN DEFAULT FALSE;

-- Add enrollment date
-- ALTER TABLE students ADD COLUMN enrollment_date DATE;

-- Add student status (active, graduated, suspended)
-- ALTER TABLE students ADD COLUMN status ENUM('active', 'graduated', 'suspended') DEFAULT 'active';

-- Add GPA tracking
-- ALTER TABLE students ADD COLUMN gpa DECIMAL(3,2) DEFAULT NULL;

-- ============================================
-- Performance Optimization
-- ============================================

-- Add composite index for common queries
-- CREATE INDEX idx_course_age ON students(course, age);

-- Analyze table for query optimization
-- ANALYZE TABLE students;

-- Check table integrity
-- CHECK TABLE students;

-- Optimize table (defragment)
-- OPTIMIZE TABLE students;

-- ============================================
-- End of Setup Script
-- ============================================

SELECT 'Database setup completed successfully!' as message;