<?php
/**
 * Dashboard - Main Index Page
 * SQL Features Used: Multiple aggregate functions (COUNT, SUM, AVG, MAX, MIN),
 * INNER JOIN, LEFT JOIN, subqueries, GROUP BY, CASE expressions
 */
include 'includes/header.php';

// SQL Feature: COUNT with GROUP BY - Get department statistics
$sql_dept_stats = "
    SELECT 
        d.dept_id,
        d.dept_name,
        COUNT(DISTINCT s.student_id) as student_count,
        COUNT(DISTINCT f.faculty_id) as faculty_count,
        COUNT(DISTINCT c.course_id) as course_count
    FROM departments d
    LEFT JOIN students s ON d.dept_id = s.dept_id AND s.status = 'Active'
    LEFT JOIN faculty f ON d.dept_id = f.dept_id AND f.is_active = TRUE
    LEFT JOIN courses c ON d.dept_id = c.dept_id
    GROUP BY d.dept_id, d.dept_name
    ORDER BY d.dept_name
";

// SQL Feature: Simple COUNT aggregate functions
$total_students = getSingleRow("SELECT COUNT(*) as count FROM students WHERE status = 'Active'")['count'];
$total_faculty = getSingleRow("SELECT COUNT(*) as count FROM faculty WHERE is_active = TRUE")['count'];
$total_courses = getSingleRow("SELECT COUNT(*) as count FROM courses")['count'];
$total_departments = getSingleRow("SELECT COUNT(*) as count FROM departments")['count'];

// SQL Feature: AVG aggregate function with ROUND
$avg_cgpa = getSingleRow("SELECT ROUND(AVG(cgpa), 2) as avg_cgpa FROM students WHERE status = 'Active' AND cgpa > 0")['avg_cgpa'];

// SQL Feature: COUNT with WHERE condition - Current semester enrollments
$current_enrollments = getSingleRow("
    SELECT COUNT(*) as count 
    FROM enrollments 
    WHERE status = 'Enrolled' 
    AND semester = 'Fall' 
    AND academic_year = '2024-2025'
")['count'];

// SQL Feature: Complex JOIN with subquery - Recent enrollments
$sql_recent_enrollments = "
    SELECT 
        CONCAT(s.f_name, ' ', s.l_name) as student_name,
        c.course_code,
        c.course_name,
        e.enrollment_date,
        d.dept_name
    FROM enrollments e
    INNER JOIN students s ON e.student_id = s.student_id
    INNER JOIN courses c ON e.course_id = c.course_id
    INNER JOIN departments d ON s.dept_id = d.dept_id
    WHERE e.status = 'Enrolled'
    ORDER BY e.enrollment_date DESC
    LIMIT 5
";
$recent_enrollments = getAllRows($sql_recent_enrollments);

// SQL Feature: MAX and MIN aggregate functions
$highest_cgpa = getSingleRow("SELECT MAX(cgpa) as max_cgpa FROM students WHERE status = 'Active'")['max_cgpa'];
$lowest_cgpa = getSingleRow("SELECT MIN(cgpa) as min_cgpa FROM students WHERE status = 'Active' AND cgpa > 0")['min_cgpa'];

// SQL Feature: COUNT with CASE for conditional counting
$sql_enrollment_status = "
    SELECT 
        COUNT(CASE WHEN status = 'Enrolled' THEN 1 END) as enrolled,
        COUNT(CASE WHEN status = 'Completed' THEN 1 END) as completed,
        COUNT(CASE WHEN status = 'Dropped' THEN 1 END) as dropped,
        COUNT(CASE WHEN status = 'Failed' THEN 1 END) as failed
    FROM enrollments
    WHERE semester = 'Fall' AND academic_year = '2024-2025'
";
$enrollment_status = getSingleRow($sql_enrollment_status);

$dept_stats = getAllRows($sql_dept_stats);
?>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        <i class="fas fa-tachometer-alt text-blue-600 mr-3"></i>Dashboard
    </h1>
    <p class="text-gray-600">Overview of academic system statistics and recent activities</p>
</div>

<!-- SQL Features Used in This Page -->
<div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
    <h3 class="font-bold text-purple-900 mb-2">
        <i class="fas fa-database mr-2"></i>SQL Features Demonstrated on This Page:
    </h3>
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-select tooltip">
            SELECT
            <span class="tooltiptext">Basic SELECT statements to retrieve data from tables</span>
        </span>
        <span class="sql-badge sql-aggregate tooltip">
            COUNT
            <span class="tooltiptext">COUNT(*) - Count total number of records</span>
        </span>
        <span class="sql-badge sql-aggregate tooltip">
            AVG
            <span class="tooltiptext">AVG(cgpa) - Calculate average CGPA of students</span>
        </span>
        <span class="sql-badge sql-aggregate tooltip">
            MAX/MIN
            <span class="tooltiptext">MAX(cgpa), MIN(cgpa) - Find highest and lowest values</span>
        </span>
        <span class="sql-badge sql-join tooltip">
            INNER JOIN
            <span class="tooltiptext">JOIN tables to get related data from multiple tables</span>
        </span>
        <span class="sql-badge sql-join tooltip">
            LEFT JOIN
            <span class="tooltiptext">LEFT JOIN - Include all records from left table</span>
        </span>
        <span class="sql-badge sql-advanced tooltip">
            GROUP BY
            <span class="tooltiptext">GROUP BY - Group records by department for aggregation</span>
        </span>
        <span class="sql-badge sql-advanced tooltip">
            CASE
            <span class="tooltiptext">CASE expression - Conditional counting based on status</span>
        </span>
        <span class="sql-badge sql-advanced tooltip">
            CONCAT
            <span class="tooltiptext">CONCAT() - Combine first and last name</span>
        </span>
        <span class="sql-badge sql-select tooltip">
            LIMIT
            <span class="tooltiptext">LIMIT 5 - Restrict results to 5 records</span>
        </span>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Students Card -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 tooltip">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Students</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_students; ?></p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-user-graduate text-blue-600 text-2xl"></i>
            </div>
        </div>
        <span class="tooltiptext">
SQL: SELECT COUNT(*) FROM students WHERE status = 'Active'
        </span>
    </div>
    
    <!-- Total Faculty Card -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 tooltip">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Faculty</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_faculty; ?></p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-chalkboard-teacher text-green-600 text-2xl"></i>
            </div>
        </div>
        <span class="tooltiptext">
SQL: SELECT COUNT(*) FROM faculty WHERE is_active = TRUE
        </span>
    </div>
    
    <!-- Total Courses Card -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500 tooltip">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Courses</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_courses; ?></p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <i class="fas fa-book text-yellow-600 text-2xl"></i>
            </div>
        </div>
        <span class="tooltiptext">
SQL: SELECT COUNT(*) FROM courses
        </span>
    </div>
    
    <!-- Total Departments Card -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 tooltip">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Departments</p>
                <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo $total_departments; ?></p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-building text-purple-600 text-2xl"></i>
            </div>
        </div>
        <span class="tooltiptext">
SQL: SELECT COUNT(*) FROM departments
        </span>
    </div>
</div>

<!-- Additional Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Average CGPA -->
    <div class="bg-white rounded-lg shadow-md p-6 tooltip">
        <h3 class="text-gray-500 text-sm font-medium mb-2">Average CGPA</h3>
        <p class="text-3xl font-bold text-blue-600"><?php echo $avg_cgpa ?? '0.00'; ?></p>
        <p class="text-sm text-gray-500 mt-2">
            <i class="fas fa-arrow-up text-green-500 mr-1"></i>
            Across all active students
        </p>
        <span class="tooltiptext">
SQL: SELECT ROUND(AVG(cgpa), 2) 
FROM students 
WHERE status = 'Active' AND cgpa > 0
        </span>
    </div>
    
    <!-- Current Enrollments -->
    <div class="bg-white rounded-lg shadow-md p-6 tooltip">
        <h3 class="text-gray-500 text-sm font-medium mb-2">Current Enrollments</h3>
        <p class="text-3xl font-bold text-green-600"><?php echo $current_enrollments; ?></p>
        <p class="text-sm text-gray-500 mt-2">
            <i class="fas fa-calendar-alt text-blue-500 mr-1"></i>
            Fall 2024-2025 Semester
        </p>
        <span class="tooltiptext">
SQL: SELECT COUNT(*) FROM enrollments 
WHERE status = 'Enrolled' 
AND semester = 'Fall' 
AND academic_year = '2024-2025'
        </span>
    </div>
    
    <!-- CGPA Range -->
    <div class="bg-white rounded-lg shadow-md p-6 tooltip">
        <h3 class="text-gray-500 text-sm font-medium mb-2">CGPA Range</h3>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">Highest</p>
                <p class="text-2xl font-bold text-green-600"><?php echo $highest_cgpa; ?></p>
            </div>
            <div class="text-gray-400">
                <i class="fas fa-arrows-alt-h text-2xl"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500">Lowest</p>
                <p class="text-2xl font-bold text-red-600"><?php echo $lowest_cgpa; ?></p>
            </div>
        </div>
        <span class="tooltiptext">
SQL: SELECT MAX(cgpa), MIN(cgpa) 
FROM students 
WHERE status = 'Active' AND cgpa > 0
        </span>
    </div>
</div>

<!-- Enrollment Status Chart -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h3 class="text-lg font-bold text-gray-900 mb-4">
        <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
        Enrollment Status Distribution (Fall 2024-2025)
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 tooltip">
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <p class="text-3xl font-bold text-blue-600"><?php echo $enrollment_status['enrolled']; ?></p>
            <p class="text-sm text-gray-600 mt-1">Enrolled</p>
        </div>
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <p class="text-3xl font-bold text-green-600"><?php echo $enrollment_status['completed']; ?></p>
            <p class="text-sm text-gray-600 mt-1">Completed</p>
        </div>
        <div class="text-center p-4 bg-yellow-50 rounded-lg">
            <p class="text-3xl font-bold text-yellow-600"><?php echo $enrollment_status['dropped']; ?></p>
            <p class="text-sm text-gray-600 mt-1">Dropped</p>
        </div>
        <div class="text-center p-4 bg-red-50 rounded-lg">
            <p class="text-3xl font-bold text-red-600"><?php echo $enrollment_status['failed']; ?></p>
            <p class="text-sm text-gray-600 mt-1">Failed</p>
        </div>
        <span class="tooltiptext">
SQL: SELECT 
  COUNT(CASE WHEN status = 'Enrolled' THEN 1 END) as enrolled,
  COUNT(CASE WHEN status = 'Completed' THEN 1 END) as completed,
  COUNT(CASE WHEN status = 'Dropped' THEN 1 END) as dropped,
  COUNT(CASE WHEN status = 'Failed' THEN 1 END) as failed
FROM enrollments
WHERE semester = 'Fall' AND academic_year = '2024-2025'
        </span>
    </div>
</div>

<!-- Department Statistics Table -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <h3 class="text-lg font-bold text-gray-900 mb-4 tooltip">
        <i class="fas fa-building text-purple-600 mr-2"></i>
        Department Overview
        <span class="tooltiptext">
SQL: SELECT d.dept_name,
  COUNT(DISTINCT s.student_id) as student_count,
  COUNT(DISTINCT f.faculty_id) as faculty_count,
  COUNT(DISTINCT c.course_id) as course_count
FROM departments d
LEFT JOIN students s ON d.dept_id = s.dept_id AND s.status = 'Active'
LEFT JOIN faculty f ON d.dept_id = f.dept_id AND f.is_active = TRUE
LEFT JOIN courses c ON d.dept_id = c.dept_id
GROUP BY d.dept_id, d.dept_name
        </span>
    </h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DEPARTMENT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STUDENTS</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">FACULTY</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">COURSES</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($dept_stats as $dept): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900"><?php echo htmlspecialchars($dept['dept_name']); ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <?php echo $dept['student_count']; ?> students
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <?php echo $dept['faculty_count']; ?> faculty
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            <?php echo $dept['course_count']; ?> courses
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Recent Enrollments -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-bold text-gray-900 mb-4 tooltip">
        <i class="fas fa-clock text-blue-600 mr-2"></i>
        Recent Enrollments
        <span class="tooltiptext">
SQL: SELECT CONCAT(s.f_name, ' ', s.l_name) as student_name,
  c.course_code, c.course_name, e.enrollment_date, d.dept_name
FROM enrollments e
INNER JOIN students s ON e.student_id = s.student_id
INNER JOIN courses c ON e.course_id = c.course_id
INNER JOIN departments d ON s.dept_id = d.dept_id
WHERE e.status = 'Enrolled'
ORDER BY e.enrollment_date DESC LIMIT 5
        </span>
    </h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STUDENT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">COURSE</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DEPARTMENT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DATE</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach($recent_enrollments as $enrollment): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900"><?php echo htmlspecialchars($enrollment['student_name']); ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900"><?php echo htmlspecialchars($enrollment['course_code']); ?></div>
                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($enrollment['course_name']); ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($enrollment['dept_name']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo formatDate($enrollment['enrollment_date']); ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
