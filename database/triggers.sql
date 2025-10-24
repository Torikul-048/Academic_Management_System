-- ============================================
-- Triggers for Academic Management System
-- ============================================
-- SQL Features: CREATE TRIGGER, BEFORE/AFTER, INSERT/UPDATE/DELETE,
-- NEW/OLD keywords, SIGNAL for errors
-- ============================================

USE Academic_Management_System;

DELIMITER //

-- ============================================
-- TRIGGER 1: Validate student age before insert
-- SQL Features: BEFORE INSERT, SIGNAL, TIMESTAMPDIFF
-- ============================================
DROP TRIGGER IF EXISTS trg_validate_student_age//
CREATE TRIGGER trg_validate_student_age
BEFORE INSERT ON students
FOR EACH ROW
BEGIN
    DECLARE v_age INT;
    SET v_age = TIMESTAMPDIFF(YEAR, NEW.dob, CURDATE());
    
    IF v_age < 16 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Student must be at least 16 years old';
    END IF;
    
    IF v_age > 60 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Invalid age: Student cannot be older than 60';
    END IF;
END//

-- ============================================
-- TRIGGER 2: Auto-update enrollment count after new enrollment
-- SQL Features: AFTER INSERT, UPDATE based on trigger
-- ============================================
DROP TRIGGER IF EXISTS trg_after_enrollment_insert//
CREATE TRIGGER trg_after_enrollment_insert
AFTER INSERT ON enrollments
FOR EACH ROW
BEGIN
    -- Update student's current semester credit count (stored in a log table)
    -- This demonstrates AFTER INSERT trigger usage
    INSERT INTO enrollment_log (student_id, course_id, action, action_date)
    VALUES (NEW.student_id, NEW.course_id, 'ENROLLED', CURRENT_TIMESTAMP);
END//

-- ============================================
-- TRIGGER 3: Prevent deletion of department with active students
-- SQL Features: BEFORE DELETE, subquery, SIGNAL
-- ============================================
DROP TRIGGER IF EXISTS trg_prevent_dept_delete//
CREATE TRIGGER trg_prevent_dept_delete
BEFORE DELETE ON departments
FOR EACH ROW
BEGIN
    DECLARE v_student_count INT;
    
    SELECT COUNT(*) INTO v_student_count
    FROM students
    WHERE dept_id = OLD.dept_id
    AND status = 'Active';
    
    IF v_student_count > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot delete department with active students';
    END IF;
END//

-- ============================================
-- TRIGGER 4: Update student CGPA when grade is assigned
-- SQL Features: AFTER UPDATE, OLD and NEW values comparison
-- ============================================
DROP TRIGGER IF EXISTS trg_update_cgpa_on_grade//
CREATE TRIGGER trg_update_cgpa_on_grade
AFTER UPDATE ON enrollments
FOR EACH ROW
BEGIN
    DECLARE v_total_points DECIMAL(10,2);
    DECLARE v_total_credits INT;
    DECLARE v_cgpa DECIMAL(3,2);
    
    -- Only proceed if grade was actually updated
    IF NEW.grade_points IS NOT NULL AND (OLD.grade_points IS NULL OR OLD.grade_points != NEW.grade_points) THEN
        -- Calculate new CGPA
        SELECT 
            SUM(e.grade_points * c.credit),
            SUM(c.credit)
        INTO v_total_points, v_total_credits
        FROM enrollments e
        INNER JOIN courses c ON e.course_id = c.course_id
        WHERE e.student_id = NEW.student_id
        AND e.status = 'Completed'
        AND e.grade_points IS NOT NULL;
        
        IF v_total_credits > 0 THEN
            SET v_cgpa = v_total_points / v_total_credits;
            
            UPDATE students
            SET cgpa = v_cgpa
            WHERE student_id = NEW.student_id;
        END IF;
    END IF;
END//

-- ============================================
-- TRIGGER 5: Log attendance changes
-- SQL Features: AFTER INSERT on attendance, audit trail
-- ============================================
DROP TRIGGER IF EXISTS trg_log_attendance//
CREATE TRIGGER trg_log_attendance
AFTER INSERT ON attendance
FOR EACH ROW
BEGIN
    -- Log the attendance record
    INSERT INTO attendance_log (student_id, class_id, attendance_date, status, logged_at)
    VALUES (NEW.student_id, NEW.class_id, NEW.attendance_date, NEW.status, CURRENT_TIMESTAMP);
END//

-- ============================================
-- TRIGGER 6: Prevent overlapping class schedules
-- SQL Features: BEFORE INSERT, complex validation
-- ============================================
DROP TRIGGER IF EXISTS trg_check_schedule_conflict//
CREATE TRIGGER trg_check_schedule_conflict
BEFORE INSERT ON classes
FOR EACH ROW
BEGIN
    DECLARE v_conflict_count INT;
    
    -- Check for faculty schedule conflict
    SELECT COUNT(*) INTO v_conflict_count
    FROM classes
    WHERE faculty_id = NEW.faculty_id
    AND semester = NEW.semester
    AND academic_year = NEW.academic_year
    AND schedule_day = NEW.schedule_day
    AND schedule_time = NEW.schedule_time
    AND class_id != COALESCE(NEW.class_id, 0);
    
    IF v_conflict_count > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Schedule conflict: Faculty already assigned to another class at this time';
    END IF;
    
    -- Check for room conflict
    SELECT COUNT(*) INTO v_conflict_count
    FROM classes
    WHERE room = NEW.room
    AND semester = NEW.semester
    AND academic_year = NEW.academic_year
    AND schedule_day = NEW.schedule_day
    AND schedule_time = NEW.schedule_time
    AND class_id != COALESCE(NEW.class_id, 0);
    
    IF v_conflict_count > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Schedule conflict: Room already booked at this time';
    END IF;
END//

-- ============================================
-- TRIGGER 7: Archive deleted faculty records
-- SQL Features: BEFORE DELETE, data archival
-- ============================================
DROP TRIGGER IF EXISTS trg_archive_faculty//
CREATE TRIGGER trg_archive_faculty
BEFORE DELETE ON faculty
FOR EACH ROW
BEGIN
    INSERT INTO faculty_archive (
        faculty_id, f_name, l_name, email, phone, 
        dept_id, designation, salary, hire_date, 
        deleted_at
    ) VALUES (
        OLD.faculty_id, OLD.f_name, OLD.l_name, OLD.email, OLD.phone,
        OLD.dept_id, OLD.designation, OLD.salary, OLD.hire_date,
        CURRENT_TIMESTAMP
    );
END//

-- ============================================
-- TRIGGER 8: Validate grade values
-- SQL Features: BEFORE UPDATE, value validation
-- ============================================
DROP TRIGGER IF EXISTS trg_validate_grade//
CREATE TRIGGER trg_validate_grade
BEFORE UPDATE ON enrollments
FOR EACH ROW
BEGIN
    IF NEW.grade IS NOT NULL THEN
        IF NEW.grade NOT IN ('A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D', 'F') THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Invalid grade value';
        END IF;
    END IF;
    
    -- Auto-set grade_points based on grade
    IF NEW.grade IS NOT NULL AND NEW.grade != OLD.grade THEN
        SET NEW.grade_points = CASE NEW.grade
            WHEN 'A' THEN 4.00
            WHEN 'A-' THEN 3.75
            WHEN 'B+' THEN 3.50
            WHEN 'B' THEN 3.00
            WHEN 'B-' THEN 2.75
            WHEN 'C+' THEN 2.50
            WHEN 'C' THEN 2.00
            WHEN 'C-' THEN 1.75
            WHEN 'D' THEN 1.00
            WHEN 'F' THEN 0.00
        END;
    END IF;
END//

DELIMITER ;

-- ============================================
-- Create supporting tables for triggers
-- ============================================

-- Enrollment log table
CREATE TABLE IF NOT EXISTS enrollment_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    course_id INT,
    action VARCHAR(20),
    action_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student (student_id),
    INDEX idx_action_date (action_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance log table
CREATE TABLE IF NOT EXISTS attendance_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    class_id INT,
    attendance_date DATE,
    status ENUM('Present', 'Absent', 'Late', 'Excused'),
    logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student (student_id),
    INDEX idx_logged_at (logged_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Faculty archive table
CREATE TABLE IF NOT EXISTS faculty_archive (
    archive_id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT,
    f_name VARCHAR(50),
    l_name VARCHAR(50),
    email VARCHAR(100),
    phone VARCHAR(15),
    dept_id INT,
    designation VARCHAR(50),
    salary DECIMAL(10,2),
    hire_date DATE,
    deleted_at TIMESTAMP,
    INDEX idx_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
