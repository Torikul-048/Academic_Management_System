-- ============================================
-- Academic Management System - Database Schema
-- ============================================
-- SQL Features Used: CREATE DATABASE, CREATE TABLE, PRIMARY KEY, FOREIGN KEY,
-- AUTO_INCREMENT, UNIQUE, CHECK, DEFAULT, ON DELETE CASCADE, ON UPDATE CASCADE
-- ============================================

CREATE DATABASE IF NOT EXISTS Academic_Management_System;
USE Academic_Management_System;

-- Drop tables if they exist (in reverse order of dependencies)
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS faculty;
DROP TABLE IF EXISTS departments;

-- ============================================
-- DEPARTMENTS TABLE
-- SQL Features: PRIMARY KEY, AUTO_INCREMENT, UNIQUE constraint
-- ============================================
CREATE TABLE departments (
    dept_id INT AUTO_INCREMENT PRIMARY KEY,
    dept_name VARCHAR(100) NOT NULL UNIQUE,
    hod_id INT NULL,
    established_year INT DEFAULT 2000,
    budget DECIMAL(12,2) DEFAULT 0,
    INDEX idx_dept_name (dept_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- FACULTY TABLE
-- SQL Features: FOREIGN KEY, ON DELETE SET NULL, ON UPDATE CASCADE, CHECK constraint
-- ============================================
CREATE TABLE faculty (
    faculty_id INT AUTO_INCREMENT PRIMARY KEY,
    f_name VARCHAR(50) NOT NULL,
    l_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    dept_id INT,
    designation ENUM('Professor', 'Associate Professor', 'Assistant Professor', 'Lecturer', 'Instructor') DEFAULT 'Lecturer',
    salary DECIMAL(10,2) DEFAULT 30000.00,
    hire_date DATE DEFAULT (CURRENT_DATE),
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_faculty_name (l_name, f_name),
    INDEX idx_faculty_email (email),
    INDEX idx_faculty_dept (dept_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add HOD foreign key constraint to departments after faculty table is created
ALTER TABLE departments 
ADD CONSTRAINT fk_hod 
FOREIGN KEY (hod_id) REFERENCES faculty(faculty_id) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- ============================================
-- STUDENTS TABLE
-- SQL Features: ENUM, DATE, YEAR type, composite indexes
-- ============================================
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    f_name VARCHAR(50) NOT NULL,
    l_name VARCHAR(50) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    dept_id INT,
    admission_year INT NOT NULL,
    current_semester INT DEFAULT 1,
    cgpa DECIMAL(3,2) DEFAULT 0.00,
    status ENUM('Active', 'Inactive', 'Graduated', 'Suspended') DEFAULT 'Active',
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_student_name (l_name, f_name),
    INDEX idx_student_dept (dept_id),
    INDEX idx_admission_year (admission_year),
    INDEX idx_student_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- COURSES TABLE
-- SQL Features: Self-referencing foreign key (prerequisite)
-- ============================================
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    dept_id INT,
    credit INT NOT NULL DEFAULT 3,
    prerequisite_id INT NULL,
    course_level ENUM('Undergraduate', 'Graduate', 'Postgraduate') DEFAULT 'Undergraduate',
    max_capacity INT DEFAULT 50,
    description TEXT,
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (prerequisite_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    INDEX idx_course_code (course_code),
    INDEX idx_course_dept (dept_id),
    CHECK (credit > 0 AND credit <= 6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- ENROLLMENTS TABLE
-- SQL Features: UNIQUE composite key, CHECK constraint, DECIMAL for grades
-- ============================================
CREATE TABLE enrollments (
    enroll_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    academic_year VARCHAR(9) NOT NULL,
    grade VARCHAR(2) DEFAULT NULL,
    grade_points DECIMAL(3,2) DEFAULT NULL,
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    status ENUM('Enrolled', 'Completed', 'Dropped', 'Failed') DEFAULT 'Enrolled',
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id, semester, academic_year),
    INDEX idx_semester (semester),
    INDEX idx_academic_year (academic_year),
    INDEX idx_enrollment_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- CLASSES TABLE
-- SQL Features: TIME type, composite indexes for schedule optimization
-- ============================================
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    faculty_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    academic_year VARCHAR(9) NOT NULL,
    schedule_day ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
    schedule_time TIME,
    room VARCHAR(20),
    class_type ENUM('Lecture', 'Lab', 'Tutorial', 'Seminar') DEFAULT 'Lecture',
    max_students INT DEFAULT 50,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES faculty(faculty_id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_schedule (schedule_day, schedule_time),
    INDEX idx_room (room),
    INDEX idx_class_semester (semester, academic_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- ATTENDANCE TABLE
-- SQL Features: Composite foreign key relationships, DATE type, percentage calculation
-- ============================================
CREATE TABLE attendance (
    att_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late', 'Excused') DEFAULT 'Absent',
    remarks TEXT,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_attendance (student_id, class_id, attendance_date),
    INDEX idx_attendance_date (attendance_date),
    INDEX idx_attendance_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
