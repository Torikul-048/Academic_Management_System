-- ============================================
-- Sample Data for Academic Management System
-- ============================================
-- SQL Features Used: INSERT, INSERT INTO...VALUES, Multiple row insert
-- ============================================

USE Academic_Management_System;

-- ============================================
-- INSERT INTO DEPARTMENTS
-- SQL Feature: Multi-row INSERT
-- ============================================
INSERT INTO departments (dept_name, established_year, budget) VALUES
('Computer Science', 1995, 500000.00),
('Electrical Engineering', 1990, 450000.00),
('Mathematics', 1985, 300000.00),
('Physics', 1988, 350000.00),
('Business Administration', 2000, 400000.00),
('Chemistry', 1992, 320000.00);

-- ============================================
-- INSERT INTO FACULTY
-- SQL Feature: INSERT with explicit column specification
-- ============================================
INSERT INTO faculty (f_name, l_name, email, phone, dept_id, designation, salary, hire_date) VALUES
('John', 'Smith', 'john.smith@university.edu', '555-0101', 1, 'Professor', 85000.00, '2010-08-15'),
('Sarah', 'Johnson', 'sarah.johnson@university.edu', '555-0102', 1, 'Associate Professor', 72000.00, '2012-01-20'),
('Michael', 'Williams', 'michael.williams@university.edu', '555-0103', 2, 'Professor', 88000.00, '2008-09-01'),
('Emily', 'Brown', 'emily.brown@university.edu', '555-0104', 2, 'Assistant Professor', 65000.00, '2015-06-10'),
('David', 'Jones', 'david.jones@university.edu', '555-0105', 3, 'Professor', 80000.00, '2009-03-15'),
('Jennifer', 'Garcia', 'jennifer.garcia@university.edu', '555-0106', 3, 'Lecturer', 55000.00, '2018-08-20'),
('Robert', 'Martinez', 'robert.martinez@university.edu', '555-0107', 4, 'Associate Professor', 70000.00, '2013-02-28'),
('Lisa', 'Anderson', 'lisa.anderson@university.edu', '555-0108', 4, 'Assistant Professor', 62000.00, '2016-07-15'),
('William', 'Taylor', 'william.taylor@university.edu', '555-0109', 5, 'Professor', 82000.00, '2011-05-01'),
('Mary', 'Thomas', 'mary.thomas@university.edu', '555-0110', 5, 'Lecturer', 58000.00, '2019-01-10'),
('James', 'Jackson', 'james.jackson@university.edu', '555-0111', 6, 'Associate Professor', 71000.00, '2014-09-20'),
('Patricia', 'White', 'patricia.white@university.edu', '555-0112', 6, 'Assistant Professor', 64000.00, '2017-03-05'),
('Richard', 'Harris', 'richard.harris@university.edu', '555-0113', 1, 'Lecturer', 56000.00, '2020-08-15'),
('Linda', 'Martin', 'linda.martin@university.edu', '555-0114', 2, 'Instructor', 52000.00, '2021-01-20'),
('Charles', 'Thompson', 'charles.thompson@university.edu', '555-0115', 3, 'Assistant Professor', 63000.00, '2016-11-10');

-- ============================================
-- UPDATE DEPARTMENTS - Set HOD
-- SQL Feature: UPDATE with JOIN condition
-- ============================================
UPDATE departments SET hod_id = 1 WHERE dept_id = 1;
UPDATE departments SET hod_id = 3 WHERE dept_id = 2;
UPDATE departments SET hod_id = 5 WHERE dept_id = 3;
UPDATE departments SET hod_id = 7 WHERE dept_id = 4;
UPDATE departments SET hod_id = 9 WHERE dept_id = 5;
UPDATE departments SET hod_id = 11 WHERE dept_id = 6;

-- ============================================
-- INSERT INTO STUDENTS
-- SQL Feature: Multi-row INSERT with ENUM values
-- ============================================
INSERT INTO students (f_name, l_name, dob, gender, email, phone, dept_id, admission_year, current_semester, cgpa, status) VALUES
('Alice', 'Cooper', '2003-05-15', 'Female', 'alice.cooper@student.edu', '555-1001', 1, 2022, 6, 3.75, 'Active'),
('Bob', 'Dylan', '2002-08-22', 'Male', 'bob.dylan@student.edu', '555-1002', 1, 2021, 8, 3.82, 'Active'),
('Carol', 'King', '2003-11-10', 'Female', 'carol.king@student.edu', '555-1003', 1, 2022, 6, 3.65, 'Active'),
('Daniel', 'Adams', '2004-02-18', 'Male', 'daniel.adams@student.edu', '555-1004', 2, 2023, 4, 3.45, 'Active'),
('Emma', 'Wilson', '2003-07-25', 'Female', 'emma.wilson@student.edu', '555-1005', 2, 2022, 6, 3.88, 'Active'),
('Frank', 'Moore', '2002-12-30', 'Male', 'frank.moore@student.edu', '555-1006', 2, 2021, 8, 3.55, 'Active'),
('Grace', 'Taylor', '2003-04-12', 'Female', 'grace.taylor@student.edu', '555-1007', 3, 2022, 6, 3.92, 'Active'),
('Henry', 'Clark', '2004-09-08', 'Male', 'henry.clark@student.edu', '555-1008', 3, 2023, 4, 3.38, 'Active'),
('Iris', 'Lewis', '2003-01-20', 'Female', 'iris.lewis@student.edu', '555-1009', 4, 2022, 6, 3.70, 'Active'),
('Jack', 'Walker', '2002-06-14', 'Male', 'jack.walker@student.edu', '555-1010', 4, 2021, 8, 3.48, 'Active'),
('Kate', 'Hall', '2004-03-28', 'Female', 'kate.hall@student.edu', '555-1011', 5, 2023, 4, 3.58, 'Active'),
('Leo', 'Allen', '2003-10-05', 'Male', 'leo.allen@student.edu', '555-1012', 5, 2022, 6, 3.68, 'Active'),
('Mia', 'Young', '2002-07-19', 'Female', 'mia.young@student.edu', '555-1013', 6, 2021, 8, 3.78, 'Active'),
('Noah', 'King', '2004-12-01', 'Male', 'noah.king@student.edu', '555-1014', 6, 2023, 4, 3.42, 'Active'),
('Olivia', 'Wright', '2003-08-16', 'Female', 'olivia.wright@student.edu', '555-1015', 1, 2022, 6, 3.85, 'Active'),
('Paul', 'Lopez', '2002-05-22', 'Male', 'paul.lopez@student.edu', '555-1016', 1, 2021, 8, 3.52, 'Active'),
('Quinn', 'Hill', '2004-11-07', 'Other', 'quinn.hill@student.edu', '555-1017', 2, 2023, 4, 3.62, 'Active'),
('Rachel', 'Scott', '2003-02-14', 'Female', 'rachel.scott@student.edu', '555-1018', 3, 2022, 6, 3.72, 'Active'),
('Sam', 'Green', '2002-09-30', 'Male', 'sam.green@student.edu', '555-1019', 4, 2021, 8, 3.46, 'Active'),
('Tina', 'Baker', '2004-04-25', 'Female', 'tina.baker@student.edu', '555-1020', 5, 2023, 4, 3.54, 'Active');

-- ============================================
-- INSERT INTO COURSES
-- SQL Feature: INSERT with self-referencing foreign key (prerequisites)
-- ============================================
INSERT INTO courses (course_code, course_name, dept_id, credit, prerequisite_id, course_level, max_capacity, description) VALUES
-- Computer Science Courses
('CS101', 'Introduction to Programming', 1, 3, NULL, 'Undergraduate', 60, 'Basic programming concepts using Python'),
('CS201', 'Data Structures', 1, 4, NULL, 'Undergraduate', 50, 'Study of fundamental data structures'),
('CS301', 'Database Systems', 1, 3, NULL, 'Undergraduate', 45, 'Database design and SQL'),
('CS401', 'Artificial Intelligence', 1, 4, NULL, 'Graduate', 30, 'Introduction to AI and machine learning'),
('CS202', 'Algorithms', 1, 4, NULL, 'Undergraduate', 50, 'Algorithm design and analysis'),

-- Electrical Engineering Courses
('EE101', 'Circuit Analysis', 2, 3, NULL, 'Undergraduate', 55, 'Basic electrical circuit theory'),
('EE201', 'Digital Electronics', 2, 4, NULL, 'Undergraduate', 48, 'Digital logic and electronics'),
('EE301', 'Control Systems', 2, 3, NULL, 'Undergraduate', 40, 'Feedback control systems'),
('EE401', 'Power Systems', 2, 4, NULL, 'Graduate', 35, 'Electric power generation and distribution'),

-- Mathematics Courses
('MATH101', 'Calculus I', 3, 4, NULL, 'Undergraduate', 70, 'Differential calculus'),
('MATH102', 'Calculus II', 3, 4, NULL, 'Undergraduate', 65, 'Integral calculus'),
('MATH201', 'Linear Algebra', 3, 3, NULL, 'Undergraduate', 55, 'Matrices and vector spaces'),
('MATH301', 'Differential Equations', 3, 4, NULL, 'Undergraduate', 45, 'Ordinary and partial differential equations'),

-- Physics Courses
('PHY101', 'Physics I', 4, 4, NULL, 'Undergraduate', 60, 'Mechanics and thermodynamics'),
('PHY102', 'Physics II', 4, 4, NULL, 'Undergraduate', 58, 'Electricity and magnetism'),
('PHY201', 'Modern Physics', 4, 3, NULL, 'Undergraduate', 50, 'Quantum mechanics and relativity'),

-- Business Administration Courses
('BUS101', 'Introduction to Business', 5, 3, NULL, 'Undergraduate', 65, 'Fundamentals of business'),
('BUS201', 'Marketing Management', 5, 3, NULL, 'Undergraduate', 55, 'Marketing principles and strategies'),
('BUS301', 'Financial Accounting', 5, 4, NULL, 'Undergraduate', 50, 'Accounting principles and practices'),

-- Chemistry Courses
('CHEM101', 'General Chemistry', 6, 4, NULL, 'Undergraduate', 60, 'Basic chemistry concepts'),
('CHEM201', 'Organic Chemistry', 6, 4, NULL, 'Undergraduate', 52, 'Study of organic compounds'),
('CHEM301', 'Physical Chemistry', 6, 3, NULL, 'Undergraduate', 45, 'Thermodynamics and kinetics');

-- Update prerequisite relationships
UPDATE courses SET prerequisite_id = 1 WHERE course_id = 2;  -- CS201 requires CS101
UPDATE courses SET prerequisite_id = 2 WHERE course_id = 5;  -- CS202 requires CS201
UPDATE courses SET prerequisite_id = 10 WHERE course_id = 11; -- MATH102 requires MATH101
UPDATE courses SET prerequisite_id = 14 WHERE course_id = 15; -- PHY102 requires PHY101

-- ============================================
-- INSERT INTO CLASSES
-- SQL Feature: INSERT with ENUM and TIME values
-- ============================================
INSERT INTO classes (course_id, faculty_id, semester, academic_year, schedule_day, schedule_time, room, class_type, max_students) VALUES
-- Fall 2024 Classes
(1, 1, 'Fall', '2024-2025', 'Monday', '09:00:00', 'CS-101', 'Lecture', 60),
(2, 2, 'Fall', '2024-2025', 'Tuesday', '10:00:00', 'CS-102', 'Lecture', 50),
(3, 13, 'Fall', '2024-2025', 'Wednesday', '11:00:00', 'CS-103', 'Lecture', 45),
(4, 1, 'Fall', '2024-2025', 'Thursday', '14:00:00', 'CS-201', 'Lecture', 30),
(5, 2, 'Fall', '2024-2025', 'Friday', '09:00:00', 'CS-104', 'Lecture', 50),
(6, 3, 'Fall', '2024-2025', 'Monday', '10:00:00', 'EE-101', 'Lecture', 55),
(7, 4, 'Fall', '2024-2025', 'Tuesday', '13:00:00', 'EE-102', 'Lecture', 48),
(8, 14, 'Fall', '2024-2025', 'Wednesday', '14:00:00', 'EE-103', 'Lecture', 40),
(9, 3, 'Fall', '2024-2025', 'Thursday', '10:00:00', 'EE-201', 'Lecture', 35),
(10, 5, 'Fall', '2024-2025', 'Monday', '08:00:00', 'MATH-101', 'Lecture', 70),
(11, 6, 'Fall', '2024-2025', 'Tuesday', '08:00:00', 'MATH-102', 'Lecture', 65),
(12, 15, 'Fall', '2024-2025', 'Wednesday', '09:00:00', 'MATH-103', 'Lecture', 55),
(13, 5, 'Fall', '2024-2025', 'Thursday', '11:00:00', 'MATH-201', 'Lecture', 45),
(14, 7, 'Fall', '2024-2025', 'Monday', '13:00:00', 'PHY-101', 'Lecture', 60),
(15, 8, 'Fall', '2024-2025', 'Tuesday', '14:00:00', 'PHY-102', 'Lecture', 58),
(16, 7, 'Fall', '2024-2025', 'Wednesday', '15:00:00', 'PHY-103', 'Lecture', 50),
(17, 9, 'Fall', '2024-2025', 'Monday', '11:00:00', 'BUS-101', 'Lecture', 65),
(18, 10, 'Fall', '2024-2025', 'Tuesday', '11:00:00', 'BUS-102', 'Lecture', 55),
(19, 9, 'Fall', '2024-2025', 'Wednesday', '13:00:00', 'BUS-103', 'Lecture', 50),
(20, 11, 'Fall', '2024-2025', 'Monday', '15:00:00', 'CHEM-101', 'Lecture', 60),
(21, 12, 'Fall', '2024-2025', 'Tuesday', '15:00:00', 'CHEM-102', 'Lecture', 52),
(22, 11, 'Fall', '2024-2025', 'Thursday', '15:00:00', 'CHEM-103', 'Lecture', 45);

-- ============================================
-- INSERT INTO ENROLLMENTS
-- SQL Feature: INSERT with composite unique constraint
-- ============================================
INSERT INTO enrollments (student_id, course_id, semester, academic_year, grade, grade_points, status) VALUES
-- Student 1 enrollments
(1, 1, 'Fall', '2024-2025', 'A', 4.00, 'Completed'),
(1, 2, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(1, 10, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Student 2 enrollments
(2, 1, 'Fall', '2024-2025', 'B+', 3.50, 'Completed'),
(2, 2, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(2, 5, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Student 3 enrollments
(3, 1, 'Fall', '2024-2025', 'A-', 3.75, 'Completed'),
(3, 3, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(3, 10, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Student 4 enrollments
(4, 6, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(4, 7, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(4, 10, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- Student 5 enrollments
(5, 6, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(5, 8, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(5, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),

-- More enrollments
(6, 7, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(7, 10, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(7, 12, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(8, 10, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(8, 11, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(9, 14, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(9, 16, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(10, 14, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(10, 15, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(11, 17, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(11, 18, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(12, 17, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(12, 19, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(13, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(13, 21, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(14, 20, 'Fall', '2024-2025', NULL, NULL, 'Enrolled'),
(15, 1, 'Fall', '2024-2025', NULL, NULL, 'Enrolled');

-- ============================================
-- INSERT INTO ATTENDANCE
-- SQL Feature: INSERT with DATE and TIMESTAMP
-- ============================================
INSERT INTO attendance (student_id, class_id, attendance_date, status, remarks) VALUES
-- Week 1 attendance
(1, 1, '2024-09-02', 'Present', NULL),
(1, 2, '2024-09-03', 'Present', NULL),
(1, 10, '2024-09-02', 'Present', NULL),
(2, 1, '2024-09-02', 'Present', NULL),
(2, 2, '2024-09-03', 'Late', 'Arrived 10 minutes late'),
(2, 5, '2024-09-06', 'Present', NULL),
(3, 1, '2024-09-02', 'Absent', 'Medical leave'),
(3, 3, '2024-09-04', 'Present', NULL),
(3, 10, '2024-09-02', 'Present', NULL),

-- Week 2 attendance
(1, 1, '2024-09-09', 'Present', NULL),
(1, 2, '2024-09-10', 'Present', NULL),
(1, 10, '2024-09-09', 'Present', NULL),
(2, 1, '2024-09-09', 'Present', NULL),
(2, 2, '2024-09-10', 'Present', NULL),
(2, 5, '2024-09-13', 'Present', NULL),
(3, 1, '2024-09-09', 'Present', NULL),
(3, 3, '2024-09-11', 'Present', NULL),
(3, 10, '2024-09-09', 'Excused', 'University event'),

-- Additional attendance records
(4, 6, '2024-09-02', 'Present', NULL),
(5, 6, '2024-09-02', 'Present', NULL),
(7, 10, '2024-09-02', 'Present', NULL),
(8, 10, '2024-09-02', 'Present', NULL),
(9, 14, '2024-09-02', 'Present', NULL),
(10, 14, '2024-09-02', 'Present', NULL);
