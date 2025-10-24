-- ============================================
-- Stored Procedures for Academic Management System
-- ============================================
-- SQL Features: CREATE PROCEDURE, DELIMITER, IN/OUT parameters, 
-- IF-ELSE, LOOPS, CURSORS, Variables, Error Handling
-- ============================================

USE Academic_Management_System;

DELIMITER //

-- ============================================
-- PROCEDURE 1: Enroll Student in Course with Validation
-- SQL Features: IF-ELSE, EXISTS, SELECT INTO, INSERT, UPDATE
-- ============================================
DROP PROCEDURE IF EXISTS sp_enroll_student//
CREATE PROCEDURE sp_enroll_student(
    IN p_student_id INT,
    IN p_course_id INT,
    IN p_semester VARCHAR(20),
    IN p_academic_year VARCHAR(9),
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_dept_id INT;
    DECLARE v_course_dept_id INT;
    DECLARE v_max_capacity INT;
    DECLARE v_enrolled_count INT;
    DECLARE v_prerequisite_id INT;
    DECLARE v_prerequisite_completed BOOLEAN DEFAULT FALSE;
    
    -- Check if student exists
    IF NOT EXISTS (SELECT 1 FROM students WHERE student_id = p_student_id) THEN
        SET p_message = 'Error: Student does not exist';
    -- Check if course exists
    ELSEIF NOT EXISTS (SELECT 1 FROM courses WHERE course_id = p_course_id) THEN
        SET p_message = 'Error: Course does not exist';
    -- Check if already enrolled
    ELSEIF EXISTS (SELECT 1 FROM enrollments 
                   WHERE student_id = p_student_id 
                   AND course_id = p_course_id 
                   AND semester = p_semester 
                   AND academic_year = p_academic_year) THEN
        SET p_message = 'Error: Student already enrolled in this course';
    ELSE
        -- Get course details
        SELECT c.max_capacity, c.prerequisite_id, c.dept_id
        INTO v_max_capacity, v_prerequisite_id, v_course_dept_id
        FROM courses c
        WHERE c.course_id = p_course_id;
        
        -- Check enrollment capacity
        SELECT COUNT(*) INTO v_enrolled_count
        FROM enrollments
        WHERE course_id = p_course_id 
        AND semester = p_semester 
        AND academic_year = p_academic_year;
        
        IF v_enrolled_count >= v_max_capacity THEN
            SET p_message = 'Error: Course is full';
        ELSE
            -- Check prerequisite if exists
            IF v_prerequisite_id IS NOT NULL THEN
                IF EXISTS (SELECT 1 FROM enrollments 
                          WHERE student_id = p_student_id 
                          AND course_id = v_prerequisite_id 
                          AND status = 'Completed'
                          AND grade_points >= 2.0) THEN
                    SET v_prerequisite_completed = TRUE;
                ELSE
                    SET p_message = 'Error: Prerequisite course not completed';
                    SET v_prerequisite_completed = FALSE;
                END IF;
            ELSE
                SET v_prerequisite_completed = TRUE;
            END IF;
            
            -- Enroll student if all conditions met
            IF v_prerequisite_completed THEN
                INSERT INTO enrollments (student_id, course_id, semester, academic_year, status)
                VALUES (p_student_id, p_course_id, p_semester, p_academic_year, 'Enrolled');
                SET p_message = 'Success: Student enrolled successfully';
            END IF;
        END IF;
    END IF;
END//

-- ============================================
-- PROCEDURE 2: Calculate Student CGPA
-- SQL Features: CURSOR, LOOP, DECLARE, FETCH, UPDATE
-- ============================================
DROP PROCEDURE IF EXISTS sp_calculate_cgpa//
CREATE PROCEDURE sp_calculate_cgpa(
    IN p_student_id INT,
    OUT p_cgpa DECIMAL(3,2)
)
BEGIN
    DECLARE v_total_points DECIMAL(10,2) DEFAULT 0;
    DECLARE v_total_credits INT DEFAULT 0;
    DECLARE v_grade_points DECIMAL(3,2);
    DECLARE v_credits INT;
    DECLARE v_done BOOLEAN DEFAULT FALSE;
    
    -- Cursor to fetch all completed courses
    DECLARE grade_cursor CURSOR FOR
        SELECT e.grade_points, c.credit
        FROM enrollments e
        INNER JOIN courses c ON e.course_id = c.course_id
        WHERE e.student_id = p_student_id 
        AND e.status = 'Completed'
        AND e.grade_points IS NOT NULL;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = TRUE;
    
    OPEN grade_cursor;
    
    read_loop: LOOP
        FETCH grade_cursor INTO v_grade_points, v_credits;
        
        IF v_done THEN
            LEAVE read_loop;
        END IF;
        
        SET v_total_points = v_total_points + (v_grade_points * v_credits);
        SET v_total_credits = v_total_credits + v_credits;
    END LOOP;
    
    CLOSE grade_cursor;
    
    -- Calculate CGPA
    IF v_total_credits > 0 THEN
        SET p_cgpa = v_total_points / v_total_credits;
        
        -- Update student record
        UPDATE students 
        SET cgpa = p_cgpa 
        WHERE student_id = p_student_id;
    ELSE
        SET p_cgpa = 0.00;
    END IF;
END//

-- ============================================
-- PROCEDURE 3: Assign Grades with Auto CGPA Update
-- SQL Features: IF-ELSE, CASE, UPDATE, procedure call
-- ============================================
DROP PROCEDURE IF EXISTS sp_assign_grade//
CREATE PROCEDURE sp_assign_grade(
    IN p_enroll_id INT,
    IN p_grade VARCHAR(2),
    OUT p_message VARCHAR(255)
)
BEGIN
    DECLARE v_grade_points DECIMAL(3,2);
    DECLARE v_student_id INT;
    DECLARE v_cgpa DECIMAL(3,2);
    
    -- Convert letter grade to grade points
    SET v_grade_points = CASE p_grade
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
        ELSE NULL
    END;
    
    IF v_grade_points IS NULL THEN
        SET p_message = 'Error: Invalid grade';
    ELSE
        -- Get student_id
        SELECT student_id INTO v_student_id
        FROM enrollments
        WHERE enroll_id = p_enroll_id;
        
        -- Update enrollment
        UPDATE enrollments
        SET grade = p_grade,
            grade_points = v_grade_points,
            status = CASE 
                WHEN v_grade_points >= 1.0 THEN 'Completed'
                ELSE 'Failed'
            END
        WHERE enroll_id = p_enroll_id;
        
        -- Recalculate CGPA
        CALL sp_calculate_cgpa(v_student_id, v_cgpa);
        
        SET p_message = CONCAT('Success: Grade assigned. New CGPA: ', v_cgpa);
    END IF;
END//

-- ============================================
-- PROCEDURE 4: Generate Attendance Report
-- SQL Features: Multiple SELECT with JOINs, aggregate functions
-- ============================================
DROP PROCEDURE IF EXISTS sp_attendance_report//
CREATE PROCEDURE sp_attendance_report(
    IN p_student_id INT,
    IN p_semester VARCHAR(20),
    IN p_academic_year VARCHAR(9)
)
BEGIN
    SELECT 
        c.course_code,
        c.course_name,
        COUNT(a.att_id) AS total_sessions,
        SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present,
        SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS absent,
        SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) AS late,
        SUM(CASE WHEN a.status = 'Excused' THEN 1 ELSE 0 END) AS excused,
        ROUND((SUM(CASE WHEN a.status IN ('Present', 'Late') THEN 1 ELSE 0 END) / COUNT(a.att_id)) * 100, 2) AS attendance_percentage
    FROM attendance a
    INNER JOIN classes cl ON a.class_id = cl.class_id
    INNER JOIN courses c ON cl.course_id = c.course_id
    WHERE a.student_id = p_student_id
    AND cl.semester = p_semester
    AND cl.academic_year = p_academic_year
    GROUP BY c.course_code, c.course_name
    ORDER BY c.course_code;
END//

-- ============================================
-- PROCEDURE 5: Bulk Attendance Recording
-- SQL Features: WHILE LOOP, INSERT with duplicate handling
-- ============================================
DROP PROCEDURE IF EXISTS sp_record_bulk_attendance//
CREATE PROCEDURE sp_record_bulk_attendance(
    IN p_class_id INT,
    IN p_attendance_date DATE,
    IN p_default_status ENUM('Present', 'Absent', 'Late', 'Excused')
)
BEGIN
    DECLARE v_student_id INT;
    DECLARE v_done BOOLEAN DEFAULT FALSE;
    DECLARE v_count INT DEFAULT 0;
    
    DECLARE student_cursor CURSOR FOR
        SELECT DISTINCT e.student_id
        FROM enrollments e
        INNER JOIN classes cl ON e.course_id = cl.course_id
        WHERE cl.class_id = p_class_id
        AND e.semester = cl.semester
        AND e.academic_year = cl.academic_year
        AND e.status = 'Enrolled';
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_done = TRUE;
    
    OPEN student_cursor;
    
    attendance_loop: LOOP
        FETCH student_cursor INTO v_student_id;
        
        IF v_done THEN
            LEAVE attendance_loop;
        END IF;
        
        -- Insert attendance record if not exists
        INSERT IGNORE INTO attendance (student_id, class_id, attendance_date, status)
        VALUES (v_student_id, p_class_id, p_attendance_date, p_default_status);
        
        SET v_count = v_count + 1;
    END LOOP;
    
    CLOSE student_cursor;
    
    SELECT CONCAT('Attendance recorded for ', v_count, ' students') AS message;
END//

-- ============================================
-- PROCEDURE 6: Get Course Prerequisites Chain
-- SQL Features: Recursive-like query simulation, WHILE loop
-- ============================================
DROP PROCEDURE IF EXISTS sp_get_prerequisites//
CREATE PROCEDURE sp_get_prerequisites(
    IN p_course_id INT
)
BEGIN
    DECLARE v_current_course_id INT;
    DECLARE v_prerequisite_id INT;
    DECLARE v_level INT DEFAULT 0;
    
    -- Create temporary table for results
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_prerequisites (
        level_num INT,
        course_id INT,
        course_code VARCHAR(20),
        course_name VARCHAR(150)
    );
    
    TRUNCATE TABLE temp_prerequisites;
    
    SET v_current_course_id = p_course_id;
    
    -- Loop through prerequisites
    WHILE v_current_course_id IS NOT NULL AND v_level < 10 DO
        -- Insert current course
        INSERT INTO temp_prerequisites (level_num, course_id, course_code, course_name)
        SELECT v_level, course_id, course_code, course_name
        FROM courses
        WHERE course_id = v_current_course_id;
        
        -- Get next prerequisite
        SELECT prerequisite_id INTO v_prerequisite_id
        FROM courses
        WHERE course_id = v_current_course_id;
        
        SET v_current_course_id = v_prerequisite_id;
        SET v_level = v_level + 1;
    END WHILE;
    
    -- Return results
    SELECT * FROM temp_prerequisites ORDER BY level_num;
    
    DROP TEMPORARY TABLE temp_prerequisites;
END//

-- ============================================
-- PROCEDURE 7: Update Faculty Salary Based on Designation
-- SQL Features: CASE in UPDATE, multiple conditions
-- ============================================
DROP PROCEDURE IF EXISTS sp_adjust_salaries//
CREATE PROCEDURE sp_adjust_salaries(
    IN p_percentage DECIMAL(5,2),
    IN p_designation VARCHAR(50),
    OUT p_affected_rows INT
)
BEGIN
    IF p_designation = 'ALL' THEN
        UPDATE faculty
        SET salary = salary * (1 + p_percentage / 100)
        WHERE is_active = TRUE;
    ELSE
        UPDATE faculty
        SET salary = salary * (1 + p_percentage / 100)
        WHERE designation = p_designation
        AND is_active = TRUE;
    END IF;
    
    SET p_affected_rows = ROW_COUNT();
END//

-- ============================================
-- PROCEDURE 8: Get Student Transcript
-- SQL Features: Complex JOIN, ORDER BY, formatted output
-- ============================================
DROP PROCEDURE IF EXISTS sp_student_transcript//
CREATE PROCEDURE sp_student_transcript(
    IN p_student_id INT
)
BEGIN
    -- Student info
    SELECT 
        CONCAT(f_name, ' ', l_name) AS student_name,
        email,
        dept_id,
        admission_year,
        cgpa,
        status
    FROM students
    WHERE student_id = p_student_id;
    
    -- Course grades
    SELECT 
        e.semester,
        e.academic_year,
        c.course_code,
        c.course_name,
        c.credit,
        e.grade,
        e.grade_points,
        e.status AS enrollment_status
    FROM enrollments e
    INNER JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id = p_student_id
    ORDER BY e.academic_year, e.semester, c.course_code;
    
    -- Summary statistics
    SELECT 
        COUNT(CASE WHEN status = 'Completed' THEN 1 END) AS completed_courses,
        COUNT(CASE WHEN status = 'Failed' THEN 1 END) AS failed_courses,
        COUNT(CASE WHEN status = 'Enrolled' THEN 1 END) AS current_courses,
        SUM(CASE WHEN status = 'Completed' THEN c.credit ELSE 0 END) AS total_credits_earned
    FROM enrollments e
    INNER JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id = p_student_id;
END//

DELIMITER ;
