<?php
/**
 * SQL Features Index - Complete Documentation
 * This page catalogs ALL SQL features used across the system
 */
include 'includes/header.php';

// Get search filter
$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

// Define all SQL features with their usage across the system
$sql_features_detailed = [
    'Basic SQL Operations' => [
        [
            'feature' => 'SELECT',
            'description' => 'Retrieve data from database tables',
            'usage' => 'Used in all pages to fetch records',
            'example' => 'SELECT * FROM students WHERE status = "Active"',
            'pages' => ['Dashboard', 'All Module Pages', 'Reports']
        ],
        [
            'feature' => 'INSERT',
            'description' => 'Add new records to tables',
            'usage' => 'Adding departments, students, faculty, courses, enrollments',
            'example' => 'INSERT INTO departments (dept_name, budget) VALUES ("CS", 50000)',
            'pages' => ['Departments', 'Faculty', 'Students', 'Courses', 'Enrollments']
        ],
        [
            'feature' => 'UPDATE',
            'description' => 'Modify existing records',
            'usage' => 'Updating department info, student grades, faculty salaries',
            'example' => 'UPDATE students SET cgpa = 3.85 WHERE student_id = 1',
            'pages' => ['Departments', 'Faculty', 'Students', 'Enrollments']
        ],
        [
            'feature' => 'DELETE',
            'description' => 'Remove records from tables',
            'usage' => 'Deleting departments, courses, and other records',
            'example' => 'DELETE FROM departments WHERE dept_id = 5',
            'pages' => ['Departments', 'Faculty', 'Students', 'Courses']
        ],
        [
            'feature' => 'WHERE',
            'description' => 'Filter records based on conditions',
            'usage' => 'Filtering active students, specific departments, date ranges',
            'example' => 'SELECT * FROM students WHERE dept_id = 1 AND status = "Active"',
            'pages' => ['All Pages']
        ]
    ],
    
    'JOIN Operations' => [
        [
            'feature' => 'INNER JOIN',
            'description' => 'Return matching records from both tables',
            'usage' => 'Joining students with departments, courses with faculty',
            'example' => 'SELECT s.*, d.dept_name FROM students s INNER JOIN departments d ON s.dept_id = d.dept_id',
            'pages' => ['Dashboard', 'Reports', 'Enrollments', 'Classes']
        ],
        [
            'feature' => 'LEFT JOIN',
            'description' => 'Return all records from left table and matching from right',
            'usage' => 'Getting all departments even without HOD, students without enrollments',
            'example' => 'SELECT d.*, f.f_name FROM departments d LEFT JOIN faculty f ON d.hod_id = f.faculty_id',
            'pages' => ['Departments', 'Faculty', 'Reports']
        ],
        [
            'feature' => 'RIGHT JOIN',
            'description' => 'Return all records from right table and matching from left',
            'usage' => 'Getting all courses even if no enrollments exist',
            'example' => 'SELECT * FROM enrollments e RIGHT JOIN courses c ON e.course_id = c.course_id',
            'pages' => ['Courses', 'Reports']
        ],
        [
            'feature' => 'FULL OUTER JOIN (Emulated)',
            'description' => 'Return all records when there is a match in either table',
            'usage' => 'Complete student-enrollment matching using UNION',
            'example' => 'SELECT ... UNION SELECT ... to emulate FULL OUTER JOIN',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'CROSS JOIN',
            'description' => 'Cartesian product of two tables',
            'usage' => 'Generating all possible student-course combinations',
            'example' => 'SELECT * FROM students CROSS JOIN courses',
            'pages' => ['Reports - Available Courses Matrix']
        ],
        [
            'feature' => 'SELF JOIN',
            'description' => 'Join table to itself',
            'usage' => 'Finding courses with same prerequisite, comparing student CGPAs',
            'example' => 'SELECT c1.*, c2.course_name FROM courses c1 JOIN courses c2 ON c1.prerequisite_id = c2.course_id',
            'pages' => ['Courses', 'Reports']
        ]
    ],
    
    'Aggregate Functions' => [
        [
            'feature' => 'COUNT',
            'description' => 'Count number of records',
            'usage' => 'Counting students, faculty, enrollments, attendance records',
            'example' => 'SELECT COUNT(*) FROM students WHERE status = "Active"',
            'pages' => ['Dashboard', 'All Module Pages', 'Reports']
        ],
        [
            'feature' => 'SUM',
            'description' => 'Calculate total sum',
            'usage' => 'Total department budgets, total credits, salary totals',
            'example' => 'SELECT SUM(budget) FROM departments',
            'pages' => ['Departments', 'Faculty', 'Reports']
        ],
        [
            'feature' => 'AVG',
            'description' => 'Calculate average value',
            'usage' => 'Average CGPA, average salary, average course credits',
            'example' => 'SELECT AVG(cgpa) FROM students WHERE status = "Active"',
            'pages' => ['Dashboard', 'Reports', 'Students']
        ],
        [
            'feature' => 'MIN',
            'description' => 'Find minimum value',
            'usage' => 'Lowest CGPA, minimum salary, earliest admission year',
            'example' => 'SELECT MIN(cgpa) FROM students',
            'pages' => ['Dashboard', 'Reports']
        ],
        [
            'feature' => 'MAX',
            'description' => 'Find maximum value',
            'usage' => 'Highest CGPA, maximum budget, latest enrollment date',
            'example' => 'SELECT MAX(cgpa) FROM students',
            'pages' => ['Dashboard', 'Reports']
        ],
        [
            'feature' => 'GROUP_CONCAT',
            'description' => 'Concatenate values from grouped rows',
            'usage' => 'List all courses in a department, all students in a class',
            'example' => 'SELECT dept_id, GROUP_CONCAT(course_name) FROM courses GROUP BY dept_id',
            'pages' => ['Reports']
        ]
    ],
    
    'Grouping and Ordering' => [
        [
            'feature' => 'GROUP BY',
            'description' => 'Group rows sharing a property',
            'usage' => 'Grouping by department, semester, course for statistics',
            'example' => 'SELECT dept_id, COUNT(*) FROM students GROUP BY dept_id',
            'pages' => ['Dashboard', 'Reports', 'All Statistics Pages']
        ],
        [
            'feature' => 'HAVING',
            'description' => 'Filter grouped records',
            'usage' => 'Finding departments with >50 students, high-enrollment courses',
            'example' => 'SELECT dept_id, COUNT(*) FROM students GROUP BY dept_id HAVING COUNT(*) > 50',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'ORDER BY',
            'description' => 'Sort result set',
            'usage' => 'Sorting by name, CGPA, date, enrollment numbers',
            'example' => 'SELECT * FROM students ORDER BY cgpa DESC, l_name ASC',
            'pages' => ['All Pages']
        ],
        [
            'feature' => 'DISTINCT',
            'description' => 'Return unique values only',
            'usage' => 'Unique departments, distinct semesters, unique courses',
            'example' => 'SELECT DISTINCT semester FROM enrollments',
            'pages' => ['Reports', 'Enrollments']
        ],
        [
            'feature' => 'LIMIT',
            'description' => 'Restrict number of returned records',
            'usage' => 'Top 10 students, recent 5 enrollments, pagination',
            'example' => 'SELECT * FROM students ORDER BY cgpa DESC LIMIT 10',
            'pages' => ['Dashboard', 'Reports', 'All Listing Pages']
        ]
    ],
    
    'Subqueries' => [
        [
            'feature' => 'Scalar Subquery',
            'description' => 'Subquery returning single value',
            'usage' => 'Getting department student count, course enrollment count',
            'example' => 'SELECT (SELECT COUNT(*) FROM students WHERE dept_id = d.dept_id) as student_count FROM departments d',
            'pages' => ['Departments', 'Dashboard', 'Reports']
        ],
        [
            'feature' => 'Correlated Subquery',
            'description' => 'Subquery referencing outer query',
            'usage' => 'Finding students with above-average CGPA in their department',
            'example' => 'SELECT * FROM students s1 WHERE cgpa > (SELECT AVG(cgpa) FROM students s2 WHERE s2.dept_id = s1.dept_id)',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'EXISTS',
            'description' => 'Check if subquery returns any rows',
            'usage' => 'Finding departments with active students, courses with enrollments',
            'example' => 'SELECT * FROM departments d WHERE EXISTS (SELECT 1 FROM students WHERE dept_id = d.dept_id)',
            'pages' => ['Classes', 'Reports']
        ],
        [
            'feature' => 'NOT EXISTS',
            'description' => 'Check if subquery returns no rows',
            'usage' => 'Finding students not enrolled in any course, empty classes',
            'example' => 'SELECT * FROM students s WHERE NOT EXISTS (SELECT 1 FROM enrollments WHERE student_id = s.student_id)',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'IN',
            'description' => 'Check if value exists in subquery result',
            'usage' => 'Students in CS/EE departments, courses in specific levels',
            'example' => 'SELECT * FROM students WHERE dept_id IN (SELECT dept_id FROM departments WHERE dept_name LIKE "%Computer%")',
            'pages' => ['All Filtering Pages']
        ],
        [
            'feature' => 'ANY / ALL',
            'description' => 'Compare value to subquery results',
            'usage' => 'Students with CGPA higher than any in another dept',
            'example' => 'SELECT * FROM students WHERE cgpa > ANY (SELECT cgpa FROM students WHERE dept_id = 2)',
            'pages' => ['Reports']
        ]
    ],
    
    'Advanced SELECT Features' => [
        [
            'feature' => 'UNION',
            'description' => 'Combine results from multiple queries (distinct)',
            'usage' => 'Combining faculty and student emails, merging course lists',
            'example' => 'SELECT email FROM students UNION SELECT email FROM faculty',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'UNION ALL',
            'description' => 'Combine results with duplicates',
            'usage' => 'Complete attendance history across semesters',
            'example' => 'SELECT * FROM enrollments WHERE semester="Fall" UNION ALL SELECT * FROM enrollments WHERE semester="Spring"',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'CASE Expression',
            'description' => 'Conditional logic in SELECT',
            'usage' => 'Grade classification, status determination, conditional formatting',
            'example' => 'SELECT *, CASE WHEN cgpa >= 3.5 THEN "Excellent" WHEN cgpa >= 3.0 THEN "Good" ELSE "Average" END as performance FROM students',
            'pages' => ['All Pages', 'Reports']
        ],
        [
            'feature' => 'COALESCE',
            'description' => 'Return first non-NULL value',
            'usage' => 'Default values for NULL fields, handling optional data',
            'example' => 'SELECT COALESCE(grade, "Not Graded") FROM enrollments',
            'pages' => ['Enrollments', 'Reports']
        ],
        [
            'feature' => 'NULLIF',
            'description' => 'Return NULL if two expressions are equal',
            'usage' => 'Avoiding division by zero, data validation',
            'example' => 'SELECT budget / NULLIF(faculty_count, 0) FROM departments',
            'pages' => ['Reports']
        ]
    ],
    
    'Window Functions (MySQL 8.0+)' => [
        [
            'feature' => 'ROW_NUMBER',
            'description' => 'Assign sequential number to rows',
            'usage' => 'Ranking students by CGPA, numbering enrollments',
            'example' => 'SELECT *, ROW_NUMBER() OVER (ORDER BY cgpa DESC) as rank FROM students',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'RANK',
            'description' => 'Rank rows with gaps for ties',
            'usage' => 'Student ranking with tied positions',
            'example' => 'SELECT *, RANK() OVER (ORDER BY cgpa DESC) as rank FROM students',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'DENSE_RANK',
            'description' => 'Rank rows without gaps',
            'usage' => 'Dense ranking of students by CGPA',
            'example' => 'SELECT *, DENSE_RANK() OVER (ORDER BY cgpa DESC) as rank FROM students',
            'pages' => ['Reports']
        ],
        [
            'feature' => 'PARTITION BY',
            'description' => 'Divide result set into partitions',
            'usage' => 'Ranking within departments, semester-wise statistics',
            'example' => 'SELECT *, ROW_NUMBER() OVER (PARTITION BY dept_id ORDER BY cgpa DESC) FROM students',
            'pages' => ['Reports']
        ]
    ],
    
    'Common Table Expressions (CTE)' => [
        [
            'feature' => 'WITH Clause (CTE)',
            'description' => 'Define temporary named result set',
            'usage' => 'Complex queries with multiple steps, readable code',
            'example' => 'WITH dept_stats AS (SELECT dept_id, COUNT(*) as cnt FROM students GROUP BY dept_id) SELECT * FROM dept_stats WHERE cnt > 10',
            'pages' => ['Reports', 'Enrollments']
        ],
        [
            'feature' => 'Recursive CTE',
            'description' => 'CTE that references itself',
            'usage' => 'Course prerequisite chains, hierarchical data',
            'example' => 'WITH RECURSIVE course_tree AS (...) SELECT * FROM course_tree',
            'pages' => ['Courses (Prerequisite Chain)']
        ]
    ],
    
    'Database Objects' => [
        [
            'feature' => 'VIEW',
            'description' => 'Virtual table based on query',
            'usage' => '7 views created: student_details, faculty_details, course_details, etc.',
            'example' => 'CREATE VIEW vw_student_details AS SELECT s.*, d.dept_name FROM students s JOIN departments d',
            'pages' => ['Implemented in database/views.sql', 'Used across all pages']
        ],
        [
            'feature' => 'STORED PROCEDURE',
            'description' => 'Reusable SQL code blocks',
            'usage' => '8 procedures: enroll_student, calculate_cgpa, assign_grade, etc.',
            'example' => 'CALL sp_enroll_student(1, 101, "Fall", "2024-2025", @message)',
            'pages' => ['Enrollments', 'Attendance', 'Reports']
        ],
        [
            'feature' => 'TRIGGER',
            'description' => 'Automatic actions on INSERT/UPDATE/DELETE',
            'usage' => '8 triggers: validate age, prevent deletions, auto-calculate CGPA',
            'example' => 'CREATE TRIGGER trg_validate_student_age BEFORE INSERT ON students',
            'pages' => ['Automated in database/triggers.sql']
        ],
        [
            'feature' => 'INDEX',
            'description' => 'Improve query performance',
            'usage' => 'Indexes on email, dept_id, student names, dates',
            'example' => 'CREATE INDEX idx_student_name ON students(l_name, f_name)',
            'pages' => ['Defined in schema.sql']
        ],
        [
            'feature' => 'FOREIGN KEY',
            'description' => 'Enforce referential integrity',
            'usage' => 'All relationships between tables',
            'example' => 'FOREIGN KEY (dept_id) REFERENCES departments(dept_id)',
            'pages' => ['All tables in schema']
        ],
        [
            'feature' => 'CHECK Constraint',
            'description' => 'Validate data values',
            'usage' => 'Credit hours validation, age checks',
            'example' => 'CHECK (credit > 0 AND credit <= 6)',
            'pages' => ['Courses table']
        ]
    ],
    
    'PL/SQL Features (Procedures & Triggers)' => [
        [
            'feature' => 'IF-ELSE Statement',
            'description' => 'Conditional branching',
            'usage' => 'Grade validation, enrollment checks, prerequisite validation',
            'example' => 'IF v_grade_points >= 2.0 THEN ... ELSE ... END IF',
            'pages' => ['sp_enroll_student', 'sp_assign_grade']
        ],
        [
            'feature' => 'CASE Statement',
            'description' => 'Multiple condition handling',
            'usage' => 'Grade point conversion, status determination',
            'example' => 'CASE grade WHEN "A" THEN 4.0 WHEN "B" THEN 3.0 END',
            'pages' => ['sp_assign_grade']
        ],
        [
            'feature' => 'WHILE Loop',
            'description' => 'Iteration until condition false',
            'usage' => 'Processing prerequisite chains',
            'example' => 'WHILE v_current_course_id IS NOT NULL DO ... END WHILE',
            'pages' => ['sp_get_prerequisites']
        ],
        [
            'feature' => 'CURSOR',
            'description' => 'Row-by-row processing',
            'usage' => 'CGPA calculation, bulk attendance recording',
            'example' => 'DECLARE grade_cursor CURSOR FOR SELECT ... FETCH grade_cursor INTO ...',
            'pages' => ['sp_calculate_cgpa', 'sp_record_bulk_attendance']
        ],
        [
            'feature' => 'DECLARE Variables',
            'description' => 'Local variable declaration',
            'usage' => 'Storing intermediate values in procedures',
            'example' => 'DECLARE v_total_points DECIMAL(10,2) DEFAULT 0',
            'pages' => ['All stored procedures']
        ],
        [
            'feature' => 'SIGNAL (Error Handling)',
            'description' => 'Raise custom errors',
            'usage' => 'Validation errors, constraint violations',
            'example' => 'SIGNAL SQLSTATE "45000" SET MESSAGE_TEXT = "Invalid data"',
            'pages' => ['Triggers for validation']
        ]
    ],
    
    'Date/Time Functions' => [
        [
            'feature' => 'CURDATE / CURRENT_DATE',
            'description' => 'Get current date',
            'usage' => 'Default values, date comparisons',
            'example' => 'enrollment_date DATE DEFAULT CURRENT_DATE',
            'pages' => ['All tables with date fields']
        ],
        [
            'feature' => 'CURRENT_TIMESTAMP / NOW',
            'description' => 'Get current date and time',
            'usage' => 'Logging timestamps, audit trails',
            'example' => 'recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'pages' => ['Attendance', 'Audit logs']
        ],
        [
            'feature' => 'TIMESTAMPDIFF',
            'description' => 'Calculate difference between dates',
            'usage' => 'Calculate age, years of service',
            'example' => 'TIMESTAMPDIFF(YEAR, dob, CURDATE()) as age',
            'pages' => ['Students', 'Faculty views']
        ],
        [
            'feature' => 'DATE_FORMAT / TIME_FORMAT',
            'description' => 'Format date/time values',
            'usage' => 'Display formatted dates and times',
            'example' => 'TIME_FORMAT(schedule_time, "%h:%i %p")',
            'pages' => ['Classes schedule view']
        ],
        [
            'feature' => 'YEAR / MONTH / DAY',
            'description' => 'Extract date parts',
            'usage' => 'Filtering by year, grouping by month',
            'example' => 'YEAR(admission_date) = 2024',
            'pages' => ['Reports', 'Analytics']
        ]
    ],
    
    'String Functions' => [
        [
            'feature' => 'CONCAT',
            'description' => 'Concatenate strings',
            'usage' => 'Combine first and last names, format addresses',
            'example' => 'CONCAT(f_name, " ", l_name) as full_name',
            'pages' => ['All pages with names']
        ],
        [
            'feature' => 'SUBSTRING',
            'description' => 'Extract substring',
            'usage' => 'Extract parts of codes, text processing',
            'example' => 'SUBSTRING(course_code, 1, 2) as dept_code',
            'pages' => ['Courses', 'Reports']
        ],
        [
            'feature' => 'UPPER / LOWER',
            'description' => 'Convert case',
            'usage' => 'Case-insensitive searches, formatting',
            'example' => 'UPPER(dept_name)',
            'pages' => ['Search functionality']
        ],
        [
            'feature' => 'TRIM / LTRIM / RTRIM',
            'description' => 'Remove whitespace',
            'usage' => 'Data cleaning, input processing',
            'example' => 'TRIM(student_name)',
            'pages' => ['All input processing']
        ],
        [
            'feature' => 'LENGTH / CHAR_LENGTH',
            'description' => 'Get string length',
            'usage' => 'Validation, character counting',
            'example' => 'LENGTH(course_description)',
            'pages' => ['Validation logic']
        ]
    ],
    
    'Transaction Control' => [
        [
            'feature' => 'BEGIN TRANSACTION',
            'description' => 'Start transaction',
            'usage' => 'Ensuring data consistency in complex operations',
            'example' => 'BEGIN; ... COMMIT;',
            'pages' => ['Implemented in config.php functions']
        ],
        [
            'feature' => 'COMMIT',
            'description' => 'Save transaction changes',
            'usage' => 'Finalizing multi-step operations',
            'example' => 'COMMIT;',
            'pages' => ['Complex enrollment operations']
        ],
        [
            'feature' => 'ROLLBACK',
            'description' => 'Undo transaction changes',
            'usage' => 'Error recovery, maintaining consistency',
            'example' => 'ROLLBACK;',
            'pages' => ['Error handling in procedures']
        ]
    ],
    
    'Data Constraints' => [
        [
            'feature' => 'PRIMARY KEY',
            'description' => 'Unique identifier for records',
            'usage' => 'All tables have primary keys',
            'example' => 'student_id INT AUTO_INCREMENT PRIMARY KEY',
            'pages' => ['All tables']
        ],
        [
            'feature' => 'AUTO_INCREMENT',
            'description' => 'Automatic sequential numbering',
            'usage' => 'ID generation for all entities',
            'example' => 'dept_id INT AUTO_INCREMENT',
            'pages' => ['All tables']
        ],
        [
            'feature' => 'UNIQUE Constraint',
            'description' => 'Ensure unique values',
            'usage' => 'Email uniqueness, course codes',
            'example' => 'email VARCHAR(100) UNIQUE',
            'pages' => ['Students, Faculty, Courses']
        ],
        [
            'feature' => 'NOT NULL',
            'description' => 'Require value',
            'usage' => 'Mandatory fields like names, dates',
            'example' => 'f_name VARCHAR(50) NOT NULL',
            'pages' => ['All tables']
        ],
        [
            'feature' => 'DEFAULT',
            'description' => 'Default value when not specified',
            'usage' => 'Default status, dates, boolean values',
            'example' => 'status ENUM(...) DEFAULT "Active"',
            'pages' => ['Students, Faculty, Enrollments']
        ],
        [
            'feature' => 'ON DELETE CASCADE',
            'description' => 'Auto-delete related records',
            'usage' => 'Clean up enrollments when student deleted',
            'example' => 'FOREIGN KEY ... ON DELETE CASCADE',
            'pages' => ['Enrollments, Attendance, Classes']
        ],
        [
            'feature' => 'ON UPDATE CASCADE',
            'description' => 'Auto-update related records',
            'usage' => 'Maintain referential integrity',
            'example' => 'FOREIGN KEY ... ON UPDATE CASCADE',
            'pages' => ['All foreign key relationships']
        ]
    ]
];
?>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        <i class="fas fa-database text-purple-600 mr-3"></i>SQL Features Index
    </h1>
    <p class="text-gray-600">Complete catalog of all SQL features implemented in this system</p>
</div>

<!-- Search Box -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <form method="GET" class="flex gap-3">
        <div class="flex-1">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Search for SQL feature, keyword, or operation..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
        </div>
        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-md transition">
            <i class="fas fa-search mr-2"></i>Search
        </button>
        <?php if ($search): ?>
        <a href="sql_features.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-md transition">
            <i class="fas fa-times mr-2"></i>Clear
        </a>
        <?php endif; ?>
    </form>
</div>

<!-- Statistics Summary -->
<?php
$total_features = 0;
$total_categories = count($sql_features_detailed);
foreach ($sql_features_detailed as $category => $features) {
    $total_features += count($features);
}
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-purple-500 to-purple-700 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Total SQL Features</p>
                <p class="text-4xl font-bold mt-2"><?php echo $total_features; ?></p>
            </div>
            <div class="bg-purple-400 bg-opacity-30 p-3 rounded-full">
                <i class="fas fa-code text-3xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Feature Categories</p>
                <p class="text-4xl font-bold mt-2"><?php echo $total_categories; ?></p>
            </div>
            <div class="bg-blue-400 bg-opacity-30 p-3 rounded-full">
                <i class="fas fa-layer-group text-3xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-green-500 to-green-700 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Database Objects</p>
                <p class="text-4xl font-bold mt-2">23</p>
                <p class="text-xs text-green-100 mt-1">Views, Procedures, Triggers</p>
            </div>
            <div class="bg-green-400 bg-opacity-30 p-3 rounded-full">
                <i class="fas fa-database text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- SQL Features Details -->
<?php foreach ($sql_features_detailed as $category => $features): ?>
    <?php
    // Filter features if search is active
    if ($search) {
        $features = array_filter($features, function($feature) use ($search) {
            return stripos($feature['feature'], $search) !== false ||
                   stripos($feature['description'], $search) !== false ||
                   stripos($feature['usage'], $search) !== false ||
                   stripos($feature['example'], $search) !== false ||
                   stripos(implode(' ', $feature['pages']), $search) !== false;
        });
        
        if (empty($features)) continue;
    }
    ?>
    
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 text-white px-6 py-4">
            <h2 class="text-2xl font-bold">
                <i class="fas fa-folder-open mr-2"></i><?php echo $category; ?>
            </h2>
            <p class="text-purple-100 text-sm mt-1"><?php echo count($features); ?> features in this category</p>
        </div>
        
        <div class="p-6">
            <div class="space-y-6">
                <?php foreach ($features as $feature): ?>
                <div class="border-l-4 border-purple-500 pl-4 py-2 hover:bg-purple-50 transition">
                    <div class="flex items-start justify-between mb-2">
                        <h3 class="text-lg font-bold text-gray-900">
                            <span class="sql-badge sql-procedure"><?php echo $feature['feature']; ?></span>
                        </h3>
                    </div>
                    
                    <p class="text-gray-700 mb-2">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <strong>Description:</strong> <?php echo $feature['description']; ?>
                    </p>
                    
                    <p class="text-gray-700 mb-2">
                        <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                        <strong>Usage:</strong> <?php echo $feature['usage']; ?>
                    </p>
                    
                    <div class="bg-gray-900 text-green-400 p-3 rounded-md font-mono text-sm mb-2 overflow-x-auto">
                        <i class="fas fa-terminal mr-2"></i><?php echo htmlspecialchars($feature['example']); ?>
                    </div>
                    
                    <div class="flex flex-wrap gap-1">
                        <span class="text-xs font-medium text-gray-600 mr-2">
                            <i class="fas fa-map-marker-alt text-red-500"></i> Used in:
                        </span>
                        <?php foreach ($feature['pages'] as $page): ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-blue-100 text-blue-800">
                            <?php echo $page; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php if ($search && !array_filter($sql_features_detailed, function($features) { return !empty($features); })): ?>
<div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-exclamation-triangle text-yellow-400 text-xl"></i>
        </div>
        <div class="ml-3">
            <p class="text-sm text-yellow-700">
                No SQL features found matching "<strong><?php echo htmlspecialchars($search); ?></strong>". 
                Try a different search term or <a href="sql_features.php" class="underline font-bold">view all features</a>.
            </p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Reference Card -->
<div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg shadow-lg p-6 mt-8">
    <h3 class="text-2xl font-bold mb-4">
        <i class="fas fa-book-open mr-2"></i>Quick Reference: Database Objects Created
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white bg-opacity-20 rounded-lg p-4">
            <h4 class="font-bold text-lg mb-2"><i class="fas fa-eye mr-2"></i>Views (7)</h4>
            <ul class="text-sm space-y-1">
                <li>• vw_student_details</li>
                <li>• vw_faculty_details</li>
                <li>• vw_course_details</li>
                <li>• vw_enrollment_details</li>
                <li>• vw_class_schedule</li>
                <li>• vw_attendance_summary</li>
                <li>• vw_department_statistics</li>
            </ul>
        </div>
        
        <div class="bg-white bg-opacity-20 rounded-lg p-4">
            <h4 class="font-bold text-lg mb-2"><i class="fas fa-cog mr-2"></i>Stored Procedures (8)</h4>
            <ul class="text-sm space-y-1">
                <li>• sp_enroll_student</li>
                <li>• sp_calculate_cgpa</li>
                <li>• sp_assign_grade</li>
                <li>• sp_attendance_report</li>
                <li>• sp_record_bulk_attendance</li>
                <li>• sp_get_prerequisites</li>
                <li>• sp_adjust_salaries</li>
                <li>• sp_student_transcript</li>
            </ul>
        </div>
        
        <div class="bg-white bg-opacity-20 rounded-lg p-4">
            <h4 class="font-bold text-lg mb-2"><i class="fas fa-bolt mr-2"></i>Triggers (8)</h4>
            <ul class="text-sm space-y-1">
                <li>• trg_validate_student_age</li>
                <li>• trg_after_enrollment_insert</li>
                <li>• trg_prevent_dept_delete</li>
                <li>• trg_update_cgpa_on_grade</li>
                <li>• trg_log_attendance</li>
                <li>• trg_check_schedule_conflict</li>
                <li>• trg_archive_faculty</li>
                <li>• trg_validate_grade</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
