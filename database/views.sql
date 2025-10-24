-- ============================================
-- Views for Academic Management System
-- ============================================
-- SQL Features Used: CREATE VIEW, SELECT with JOINs, Aggregate Functions
-- ============================================

USE Academic_Management_System;

-- Drop existing views
DROP VIEW IF EXISTS vw_student_details;
DROP VIEW IF EXISTS vw_faculty_details;
DROP VIEW IF EXISTS vw_course_details;
DROP VIEW IF EXISTS vw_enrollment_details;
DROP VIEW IF EXISTS vw_class_schedule;
DROP VIEW IF EXISTS vw_attendance_summary;
DROP VIEW IF EXISTS vw_department_statistics;

-- ============================================
-- VIEW 1: Student Details with Department Info
-- SQL Features: CREATE VIEW, INNER JOIN, CONCAT, TIMESTAMPDIFF
-- ============================================
CREATE VIEW vw_student_details AS
SELECT 
    s.student_id,
    CONCAT(s.f_name, ' ', s.l_name) AS full_name,
    s.email,
    s.phone,
    s.dob,
    s.gender,
    TIMESTAMPDIFF(YEAR, s.dob, CURDATE()) AS age,
    d.dept_name,
    d.dept_id,
    s.admission_year,
    s.current_semester,
    s.cgpa,
    s.status,
    CONCAT(s.admission_year, '-', (s.admission_year + 4)) AS expected_graduation_year
FROM students s
INNER JOIN departments d ON s.dept_id = d.dept_id;

-- ============================================
-- VIEW 2: Faculty Details with Department and HOD Status
-- SQL Features: LEFT JOIN, CASE expression, IS NULL check
-- ============================================
CREATE VIEW vw_faculty_details AS
SELECT 
    f.faculty_id,
    CONCAT(f.f_name, ' ', f.l_name) AS full_name,
    f.email,
    f.phone,
    f.designation,
    f.salary,
    f.hire_date,
    TIMESTAMPDIFF(YEAR, f.hire_date, CURDATE()) AS years_of_service,
    d.dept_name,
    d.dept_id,
    CASE 
        WHEN d.hod_id = f.faculty_id THEN 'Yes'
        ELSE 'No'
    END AS is_hod,
    f.is_active
FROM faculty f
LEFT JOIN departments d ON f.dept_id = d.dept_id;

-- ============================================
-- VIEW 3: Course Details with Prerequisites
-- SQL Features: Self JOIN, COALESCE, multiple JOINs
-- ============================================
CREATE VIEW vw_course_details AS
SELECT 
    c.course_id,
    c.course_code,
    c.course_name,
    d.dept_name,
    c.credit,
    c.course_level,
    c.max_capacity,
    COALESCE(pre.course_name, 'None') AS prerequisite_course,
    c.description
FROM courses c
INNER JOIN departments d ON c.dept_id = d.dept_id
LEFT JOIN courses pre ON c.prerequisite_id = pre.course_id;

-- ============================================
-- VIEW 4: Enrollment Details with Student and Course Info
-- SQL Features: Multiple INNER JOINs, calculated fields
-- ============================================
CREATE VIEW vw_enrollment_details AS
SELECT 
    e.enroll_id,
    e.student_id,
    CONCAT(s.f_name, ' ', s.l_name) AS student_name,
    s.email AS student_email,
    c.course_code,
    c.course_name,
    c.credit,
    e.semester,
    e.academic_year,
    e.grade,
    e.grade_points,
    e.status AS enrollment_status,
    d.dept_name
FROM enrollments e
INNER JOIN students s ON e.student_id = s.student_id
INNER JOIN courses c ON e.course_id = c.course_id
INNER JOIN departments d ON s.dept_id = d.dept_id;

-- ============================================
-- VIEW 5: Class Schedule with All Details
-- SQL Features: Multiple JOINs, TIME formatting, COUNT subquery
-- ============================================
CREATE VIEW vw_class_schedule AS
SELECT 
    cl.class_id,
    c.course_code,
    c.course_name,
    CONCAT(f.f_name, ' ', f.l_name) AS faculty_name,
    f.designation,
    d.dept_name,
    cl.semester,
    cl.academic_year,
    cl.schedule_day,
    TIME_FORMAT(cl.schedule_time, '%h:%i %p') AS schedule_time_formatted,
    cl.room,
    cl.class_type,
    cl.max_students,
    (SELECT COUNT(*) FROM enrollments e 
     WHERE e.course_id = cl.course_id 
     AND e.semester = cl.semester 
     AND e.academic_year = cl.academic_year) AS enrolled_students
FROM classes cl
INNER JOIN courses c ON cl.course_id = c.course_id
INNER JOIN faculty f ON cl.faculty_id = f.faculty_id
INNER JOIN departments d ON c.dept_id = d.dept_id;

-- ============================================
-- VIEW 6: Attendance Summary by Student and Class
-- SQL Features: GROUP BY, COUNT, CASE in aggregation, percentage calculation
-- ============================================
CREATE VIEW vw_attendance_summary AS
SELECT 
    a.student_id,
    CONCAT(s.f_name, ' ', s.l_name) AS student_name,
    a.class_id,
    c.course_code,
    c.course_name,
    COUNT(*) AS total_sessions,
    SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS present_count,
    SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS absent_count,
    SUM(CASE WHEN a.status = 'Late' THEN 1 ELSE 0 END) AS late_count,
    SUM(CASE WHEN a.status = 'Excused' THEN 1 ELSE 0 END) AS excused_count,
    ROUND((SUM(CASE WHEN a.status IN ('Present', 'Late') THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) AS attendance_percentage
FROM attendance a
INNER JOIN students s ON a.student_id = s.student_id
INNER JOIN classes cl ON a.class_id = cl.class_id
INNER JOIN courses c ON cl.course_id = c.course_id
GROUP BY a.student_id, a.class_id, c.course_code, c.course_name;

-- ============================================
-- VIEW 7: Department Statistics
-- SQL Features: Multiple subqueries, aggregate functions (COUNT, AVG, SUM)
-- ============================================
CREATE VIEW vw_department_statistics AS
SELECT 
    d.dept_id,
    d.dept_name,
    d.established_year,
    d.budget,
    (SELECT COUNT(*) FROM faculty f WHERE f.dept_id = d.dept_id AND f.is_active = TRUE) AS active_faculty_count,
    (SELECT COUNT(*) FROM students s WHERE s.dept_id = d.dept_id AND s.status = 'Active') AS active_student_count,
    (SELECT COUNT(*) FROM courses c WHERE c.dept_id = d.dept_id) AS total_courses,
    (SELECT ROUND(AVG(s.cgpa), 2) FROM students s WHERE s.dept_id = d.dept_id AND s.status = 'Active') AS avg_student_cgpa,
    (SELECT SUM(f.salary) FROM faculty f WHERE f.dept_id = d.dept_id AND f.is_active = TRUE) AS total_faculty_salary,
    CONCAT(hod.f_name, ' ', hod.l_name) AS hod_name
FROM departments d
LEFT JOIN faculty hod ON d.hod_id = hod.faculty_id;
