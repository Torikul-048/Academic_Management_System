# Academic Management System

A comprehensive database-driven academic management system built with PHP and MySQL, demonstrating advanced SQL features including JOINs, aggregate functions, stored procedures, triggers, views, CTEs, window functions, and more.

## 🎓 Project Overview

This system manages all aspects of academic operations including:
- Department management with HOD assignments
- Faculty profiles and assignments
- Student records and academic tracking
- Course catalog with prerequisites
- Student enrollments and grading
- Class scheduling and room allocation
- Attendance tracking and reporting
- Comprehensive analytics and reports

## 🚀 Features

### Core Modules
1. **Dashboard** - Real-time statistics and recent activities
2. **Departments** - CRUD operations with statistics
3. **Faculty** - Faculty management with salary tracking
4. **Students** - Student profiles with CGPA calculation
5. **Courses** - Course management with prerequisites
6. **Enrollments** - Student course registration
7. **Classes** - Schedule management with conflict detection
8. **Attendance** - Attendance tracking and reporting
9. **Reports** - Advanced analytics and insights
10. **SQL Features Index** - Complete documentation of SQL features used

### Technical Highlights

#### 📊 SQL Features Implemented (90+ Features)

**Basic Operations:**
- SELECT, INSERT, UPDATE, DELETE
- WHERE, ORDER BY, LIMIT, DISTINCT

**JOIN Operations:**
- INNER JOIN, LEFT JOIN, RIGHT JOIN
- FULL OUTER JOIN (emulated)
- CROSS JOIN, SELF JOIN

**Aggregate Functions:**
- COUNT, SUM, AVG, MIN, MAX
- GROUP_CONCAT, GROUP BY, HAVING

**Advanced SELECT:**
- Subqueries (Scalar, Correlated)
- EXISTS, NOT EXISTS, IN, ANY/ALL
- UNION, UNION ALL
- CASE expressions
- COALESCE, NULLIF

**Window Functions:**
- ROW_NUMBER, RANK, DENSE_RANK
- PARTITION BY, OVER

**Common Table Expressions:**
- WITH clause (CTE)
- Recursive CTEs

**Database Objects:**
- 7 Views for simplified data access
- 8 Stored Procedures with business logic
- 8 Triggers for automation and validation
- Indexes for performance optimization

**PL/SQL Features:**
- IF-ELSE conditional statements
- CASE statements
- WHILE loops
- CURSORS for row-by-row processing
- Variable declarations (DECLARE)
- Error handling (SIGNAL)

**Date/Time Functions:**
- CURDATE, CURRENT_TIMESTAMP
- TIMESTAMPDIFF
- DATE_FORMAT, TIME_FORMAT

**String Functions:**
- CONCAT, SUBSTRING
- UPPER, LOWER, TRIM
- LENGTH/CHAR_LENGTH

**Data Constraints:**
- PRIMARY KEY, FOREIGN KEY
- UNIQUE, NOT NULL, DEFAULT
- CHECK constraints
- AUTO_INCREMENT
- ON DELETE CASCADE
- ON UPDATE CASCADE

**Transaction Control:**
- BEGIN TRANSACTION
- COMMIT, ROLLBACK

## 🛠️ Installation Guide

### Prerequisites
- XAMPP (or any Apache + MySQL + PHP stack)
- PHP 7.4 or higher
- MySQL 5.7 or higher (MySQL 8.0+ recommended for window functions)
- Web browser

### Step-by-Step Installation

1. **Install XAMPP**
   - Download and install XAMPP from https://www.apachefriends.org/
   - Start Apache and MySQL services

2. **Copy Project Files**
   ```
   Copy the entire Academic_Management_System folder to:
   C:\xampp\htdocs\
   ```

3. **Create Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Click "New" to create a new database
   - Database name: `Academic_Management_System`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

4. **Import Database Schema**
   
   Execute the SQL files in this exact order:
   
   a. **Schema** (Creates tables)
      - In phpMyAdmin, select `Academic_Management_System` database
      - Click "Import" tab
      - Choose file: `database/schema.sql`
      - Click "Go"
   
   b. **Sample Data** (Inserts test data)
      - Import: `database/sample_data.sql`
      - Click "Go"
   
   c. **Views** (Creates views)
      - Import: `database/views.sql`
      - Click "Go"
   
   d. **Stored Procedures**
      - Import: `database/procedures.sql`
      - Click "Go"
   
   e. **Triggers**
      - Import: `database/triggers.sql`
      - Click "Go"

5. **Configure Database Connection**
   - Open `includes/config.php`
   - Verify these settings:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');  // Default XAMPP password is empty
     define('DB_NAME', 'Academic_Management_System');
     ```

6. **Access the Application**
   - Open your browser
   - Navigate to: http://localhost/Academic_Management_System/
   - You should see the dashboard with statistics

### Quick Import (Alternative Method)

If you prefer to run all SQL commands at once:

```bash
# Open Command Prompt in the project directory
cd C:\xampp\htdocs\Academic_Management_System\database

# Import all files (assuming MySQL bin is in PATH)
mysql -u root Academic_Management_System < schema.sql
mysql -u root Academic_Management_System < sample_data.sql
mysql -u root Academic_Management_System < views.sql
mysql -u root Academic_Management_System < procedures.sql
mysql -u root Academic_Management_System < triggers.sql
```

## 📁 Project Structure

```
Academic_Management_System/
│
├── database/                    # SQL files
│   ├── schema.sql              # Table definitions
│   ├── sample_data.sql         # Test data
│   ├── views.sql               # View definitions
│   ├── procedures.sql          # Stored procedures
│   └── triggers.sql            # Trigger definitions
│
├── includes/                    # Core PHP files
│   ├── config.php              # Database connection
│   ├── constants.php           # System constants
│   ├── header.php              # Page header
│   └── footer.php              # Page footer
│
├── index.php                   # Dashboard
├── departments.php             # Department management
├── faculty.php                 # Faculty management
├── students.php                # Student management
├── courses.php                 # Course management
├── enrollments.php             # Enrollment management
├── classes.php                 # Class schedule
├── attendance.php              # Attendance tracking
├── reports.php                 # Reports & analytics
├── sql_features.php            # SQL features index
└── README.md                   # This file
```

## 📊 Database Schema

### Tables (7 Main Tables + 3 Support Tables)

**Main Tables:**
1. `departments` - Academic departments
2. `faculty` - Faculty members
3. `students` - Student records
4. `courses` - Course catalog
5. `enrollments` - Student-course relationships
6. `classes` - Class schedules
7. `attendance` - Attendance records

**Support Tables:**
- `enrollment_log` - Enrollment audit trail
- `attendance_log` - Attendance history
- `faculty_archive` - Deleted faculty records

### Views (7 Views)
1. `vw_student_details` - Student info with department
2. `vw_faculty_details` - Faculty with HOD status
3. `vw_course_details` - Courses with prerequisites
4. `vw_enrollment_details` - Complete enrollment info
5. `vw_class_schedule` - Formatted class schedules
6. `vw_attendance_summary` - Attendance percentages
7. `vw_department_statistics` - Department analytics

### Stored Procedures (8 Procedures)
1. `sp_enroll_student` - Enroll with validation
2. `sp_calculate_cgpa` - Calculate student CGPA
3. `sp_assign_grade` - Assign grades with auto-CGPA update
4. `sp_attendance_report` - Generate attendance reports
5. `sp_record_bulk_attendance` - Bulk attendance recording
6. `sp_get_prerequisites` - Get prerequisite chain
7. `sp_adjust_salaries` - Adjust faculty salaries
8. `sp_student_transcript` - Generate transcripts

### Triggers (8 Triggers)
1. `trg_validate_student_age` - Age validation
2. `trg_after_enrollment_insert` - Log enrollments
3. `trg_prevent_dept_delete` - Prevent invalid deletions
4. `trg_update_cgpa_on_grade` - Auto-update CGPA
5. `trg_log_attendance` - Log attendance changes
6. `trg_check_schedule_conflict` - Prevent conflicts
7. `trg_archive_faculty` - Archive deleted records
8. `trg_validate_grade` - Grade validation

## 🎯 SQL Features Mapping

### Where Each Feature Is Used

| SQL Feature | Implementation Location |
|------------|-------------------------|
| **SELECT** | All pages |
| **INSERT** | departments.php, faculty.php, students.php, courses.php, enrollments.php |
| **UPDATE** | departments.php, faculty.php, students.php, enrollments.php |
| **DELETE** | departments.php, faculty.php, students.php, courses.php |
| **INNER JOIN** | index.php, reports.php, all detail views |
| **LEFT JOIN** | departments.php, faculty.php, vw_faculty_details |
| **RIGHT JOIN** | reports.php (course enrollment analysis) |
| **CROSS JOIN** | reports.php (availability matrix) |
| **SELF JOIN** | courses.php (prerequisites) |
| **COUNT** | index.php, all statistics pages |
| **AVG** | index.php, reports.php, department statistics |
| **SUM** | reports.php, financial summaries |
| **MIN/MAX** | index.php, reports.php |
| **GROUP BY** | All statistical queries |
| **HAVING** | reports.php (filtered aggregations) |
| **Subqueries** | departments.php, index.php |
| **EXISTS** | classes.php (conflict detection) |
| **NOT EXISTS** | reports.php (unassigned resources) |
| **UNION** | reports.php (combined queries) |
| **CASE** | All pages (conditional logic) |
| **COALESCE** | vw_course_details (NULL handling) |
| **CTE (WITH)** | enrollments.php, reports.php |
| **Window Functions** | reports.php (ranking queries) |
| **CURSORS** | sp_calculate_cgpa, sp_record_bulk_attendance |
| **LOOPS** | sp_get_prerequisites |
| **IF-ELSE** | All stored procedures |
| **TRIGGERS** | Automated on INSERT/UPDATE/DELETE |

## 🔍 Testing the System

### Test Scenarios

1. **Department Management**
   - Add new department
   - Update department budget
   - Assign HOD
   - View department statistics
   - Try to delete department with students (should fail)

2. **Student Operations**
   - Add student (test age validation trigger)
   - Update CGPA
   - View student details with department

3. **Enrollment**
   - Enroll student in course
   - Try enrolling without prerequisite (should fail)
   - Try exceeding course capacity (should fail)
   - Assign grades and watch CGPA auto-update

4. **Class Scheduling**
   - Create class schedule
   - Try double-booking faculty (should fail)
   - Try double-booking room (should fail)

5. **Attendance**
   - Record individual attendance
   - Use bulk attendance procedure
   - View attendance summaries

6. **Reports**
   - View student rankings
   - Department comparisons
   - Attendance analytics
   - Financial reports

## 💡 SQL Features Demonstration

### Hover Tooltips
Every SQL-related button and operation has a hover tooltip showing the exact SQL command being executed. This makes it easy to:
- Learn SQL by seeing real queries
- Debug operations
- Understand system behavior
- Prepare for demonstrations

### SQL Features Index Page
Visit `/sql_features.php` to see:
- Complete catalog of 90+ SQL features
- Examples of each feature
- Where each feature is implemented
- Search functionality to find specific features

## 🎓 For Teachers/Reviewers

### SQL Features Checklist

This project demonstrates:

✅ **Basic SQL** - SELECT, INSERT, UPDATE, DELETE, WHERE, ORDER BY
✅ **All JOINs** - INNER, LEFT, RIGHT, FULL OUTER, CROSS, SELF
✅ **Aggregates** - COUNT, SUM, AVG, MIN, MAX, GROUP_CONCAT
✅ **Grouping** - GROUP BY, HAVING, DISTINCT
✅ **Subqueries** - Scalar, Correlated, EXISTS, NOT EXISTS, IN, ANY, ALL
✅ **Set Operations** - UNION, UNION ALL
✅ **Advanced** - CASE, COALESCE, NULLIF
✅ **Window Functions** - ROW_NUMBER, RANK, DENSE_RANK, PARTITION BY
✅ **CTEs** - WITH clause, Recursive CTEs
✅ **Views** - 7 views for data abstraction
✅ **Stored Procedures** - 8 procedures with complex logic
✅ **Triggers** - 8 triggers (BEFORE/AFTER INSERT/UPDATE/DELETE)
✅ **PL/SQL** - IF-ELSE, CASE, WHILE, CURSORS, Variables, Error Handling
✅ **Constraints** - PRIMARY KEY, FOREIGN KEY, UNIQUE, CHECK, NOT NULL
✅ **Cascading** - ON DELETE CASCADE, ON UPDATE CASCADE
✅ **Transactions** - BEGIN, COMMIT, ROLLBACK
✅ **Date/Time** - CURDATE, TIMESTAMP, TIMESTAMPDIFF, formatting
✅ **Strings** - CONCAT, SUBSTRING, UPPER, LOWER, TRIM
✅ **Indexes** - Performance optimization
✅ **Auto-increment** - ID generation

### Quick Demo Points
1. Show SQL Features Index page (sql_features.php)
2. Demonstrate hover tooltips on any operation
3. Show department statistics (multiple JOINs + aggregates)
4. Trigger a stored procedure (enrollment)
5. Show a trigger in action (try invalid age)
6. Display a complex view
7. Run a report with window functions
8. Show the comprehensive database schema

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
- Check XAMPP MySQL service is running
- Verify credentials in `includes/config.php`
- Ensure database name is correct

**SQL Import Errors**
- Import files in correct order
- Use MySQL 8.0+ for window functions
- Check for syntax errors in phpMyAdmin error log

**Triggers Not Working**
- Ensure all trigger SQL files are imported
- Check MySQL error log
- Verify DELIMITER is reset after procedures/triggers

**Missing Data**
- Re-import sample_data.sql
- Check foreign key constraints
- Verify table structure

## 📝 Notes

- **Sample Data:** The system comes with pre-populated test data including 6 departments, 15 faculty, 20 students, 22 courses, and enrollment records
- **Security:** This is an academic project. For production use, add proper authentication, input validation, and SQL injection protection
- **Browser Compatibility:** Tested on Chrome, Firefox, Edge
- **Responsive Design:** Mobile-friendly using Tailwind CSS

## 👨‍💻 Development

### Adding New Features
1. Create SQL in appropriate database file
2. Add PHP page or function
3. Update SQL features index
4. Add tooltips showing SQL used
5. Update README

### Technologies Used
- **Backend:** PHP 7.4+
- **Database:** MySQL 8.0
- **Frontend:** HTML5, Tailwind CSS (CDN)
- **Icons:** Font Awesome 6.4
- **Fonts:** Google Fonts (Inter)

## 📧 Support

For issues or questions:
- Review the SQL Features Index page
- Check hover tooltips for SQL syntax
- Examine database/*.sql files for implementation details
- Verify installation steps were followed correctly

## 📄 License

This is an academic project created for educational purposes.

---

**Created for Database Course Project**  
**Demonstrating Comprehensive SQL Knowledge**  
**MySQL + PHP Implementation**

**Total SQL Features Implemented: 90+**  
**Database Objects: 23 (7 Views + 8 Procedures + 8 Triggers)**  
**Lines of SQL Code: 2000+**  
**Lines of PHP Code: 3000+**
