<?php
/**
 * Reports and Analytics Module
 * SQL Features: Window functions, CTEs, Complex joins, All aggregates, 
 * UNION, CASE, Subqueries, GROUP BY, HAVING, and more
 */
include 'includes/header.php';

$report_type = isset($_GET['report']) ? $_GET['report'] : 'overview';
?>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        <i class="fas fa-chart-bar text-blue-600 mr-3"></i>Reports & Analytics
    </h1>
    <p class="text-gray-600">Comprehensive academic analytics and insights</p>
</div>

<!-- Report Type Selector -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <a href="?report=overview" class="<?php echo $report_type == 'overview' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> px-4 py-3 rounded-md text-center transition">
            <i class="fas fa-home block text-xl mb-1"></i>
            <span class="text-sm font-medium">Overview</span>
        </a>
        <a href="?report=rankings" class="<?php echo $report_type == 'rankings' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> px-4 py-3 rounded-md text-center transition">
            <i class="fas fa-trophy block text-xl mb-1"></i>
            <span class="text-sm font-medium">Rankings</span>
        </a>
        <a href="?report=departments" class="<?php echo $report_type == 'departments' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> px-4 py-3 rounded-md text-center transition">
            <i class="fas fa-building block text-xl mb-1"></i>
            <span class="text-sm font-medium">Departments</span>
        </a>
        <a href="?report=enrollments" class="<?php echo $report_type == 'enrollments' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> px-4 py-3 rounded-md text-center transition">
            <i class="fas fa-user-plus block text-xl mb-1"></i>
            <span class="text-sm font-medium">Enrollments</span>
        </a>
        <a href="?report=attendance" class="<?php echo $report_type == 'attendance' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> px-4 py-3 rounded-md text-center transition">
            <i class="fas fa-clipboard-check block text-xl mb-1"></i>
            <span class="text-sm font-medium">Attendance</span>
        </a>
        <a href="?report=financial" class="<?php echo $report_type == 'financial' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?> px-4 py-3 rounded-md text-center transition">
            <i class="fas fa-dollar-sign block text-xl mb-1"></i>
            <span class="text-sm font-medium">Financial</span>
        </a>
    </div>
</div>

<?php if ($report_type == 'overview'): ?>
    <!-- Overview Report -->
    <?php
    // SQL: UNION to combine different statistics
    $sql_combined_stats = "
        SELECT 'Students' as category, COUNT(*) as total, 
               SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) as active,
               SUM(CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END) as inactive
        FROM students
        UNION ALL
        SELECT 'Faculty', COUNT(*), 
               SUM(CASE WHEN is_active = TRUE THEN 1 ELSE 0 END),
               SUM(CASE WHEN is_active = FALSE THEN 1 ELSE 0 END)
        FROM faculty
        UNION ALL
        SELECT 'Courses', COUNT(*), COUNT(*), 0
        FROM courses
    ";
    $combined_stats = getAllRows($sql_combined_stats);
    ?>
    
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
        <h3 class="font-bold text-purple-900 mb-2">
            <i class="fas fa-database mr-2"></i>SQL Features in Overview Report:
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="sql-badge sql-advanced tooltip">UNION ALL<span class="tooltiptext">Combine multiple SELECT statements</span></span>
            <span class="sql-badge sql-aggregate tooltip">COUNT<span class="tooltiptext">Count records in each category</span></span>
            <span class="sql-badge sql-advanced tooltip">CASE<span class="tooltiptext">Conditional counting based on status</span></span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">System Overview Statistics</h2>
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Inactive</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($combined_stats as $stat): ?>
                <tr>
                    <td class="px-6 py-4 font-medium"><?php echo $stat['category']; ?></td>
                    <td class="px-6 py-4"><?php echo $stat['total']; ?></td>
                    <td class="px-6 py-4 text-green-600"><?php echo $stat['active']; ?></td>
                    <td class="px-6 py-4 text-red-600"><?php echo $stat['inactive']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($report_type == 'rankings'): ?>
    <!-- Student Rankings with Window Functions -->
    <?php
    // SQL: ROW_NUMBER, RANK, DENSE_RANK window functions with PARTITION BY
    $sql_rankings = "
        SELECT 
            student_id,
            CONCAT(f_name, ' ', l_name) as student_name,
            dept_id,
            cgpa,
            ROW_NUMBER() OVER (ORDER BY cgpa DESC) as overall_rank,
            RANK() OVER (ORDER BY cgpa DESC) as rank_with_gaps,
            DENSE_RANK() OVER (ORDER BY cgpa DESC) as dense_rank,
            ROW_NUMBER() OVER (PARTITION BY dept_id ORDER BY cgpa DESC) as dept_rank
        FROM students
        WHERE status = 'Active' AND cgpa > 0
        ORDER BY cgpa DESC
        LIMIT 20
    ";
    $rankings = getAllRows($sql_rankings);
    
    // Get department names for context
    $dept_names = [];
    $depts = getAllRows("SELECT dept_id, dept_name FROM departments");
    foreach ($depts as $dept) {
        $dept_names[$dept['dept_id']] = $dept['dept_name'];
    }
    ?>
    
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
        <h3 class="font-bold text-purple-900 mb-2">
            <i class="fas fa-database mr-2"></i>SQL Features in Rankings Report:
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="sql-badge sql-advanced tooltip">ROW_NUMBER()<span class="tooltiptext">Assign sequential numbers to rows</span></span>
            <span class="sql-badge sql-advanced tooltip">RANK()<span class="tooltiptext">Ranking with gaps for ties</span></span>
            <span class="sql-badge sql-advanced tooltip">DENSE_RANK()<span class="tooltiptext">Ranking without gaps</span></span>
            <span class="sql-badge sql-advanced tooltip">PARTITION BY<span class="tooltiptext">Separate rankings per department</span></span>
            <span class="sql-badge sql-advanced tooltip">OVER<span class="tooltiptext">Window function specification</span></span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Top 20 Students by CGPA (Window Functions Demo)</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Overall Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dense Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dept Rank</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">CGPA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($rankings as $rank): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <?php if ($rank['overall_rank'] <= 3): ?>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                    🏆 #<?php echo $rank['overall_rank']; ?>
                                </span>
                            <?php else: ?>
                                #<?php echo $rank['overall_rank']; ?>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">#<?php echo $rank['rank_with_gaps']; ?></td>
                        <td class="px-4 py-3">#<?php echo $rank['dense_rank']; ?></td>
                        <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($rank['student_name']); ?></td>
                        <td class="px-4 py-3 text-sm"><?php echo htmlspecialchars($dept_names[$rank['dept_id']] ?? 'Unknown'); ?></td>
                        <td class="px-4 py-3">#<?php echo $rank['dept_rank']; ?></td>
                        <td class="px-4 py-3">
                            <span class="font-bold text-blue-600"><?php echo number_format($rank['cgpa'], 2); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($report_type == 'departments'): ?>
    <!-- Department Comparison with Complex Aggregates -->
    <?php
    // SQL: Multiple aggregates, subqueries, HAVING clause
    $sql_dept_comparison = "
        SELECT 
            d.dept_id,
            d.dept_name,
            d.budget,
            COUNT(DISTINCT s.student_id) as student_count,
            COUNT(DISTINCT f.faculty_id) as faculty_count,
            COUNT(DISTINCT c.course_id) as course_count,
            ROUND(AVG(s.cgpa), 2) as avg_cgpa,
            MAX(s.cgpa) as highest_cgpa,
            MIN(s.cgpa) as lowest_cgpa,
            SUM(f.salary) as total_faculty_salary,
            ROUND(d.budget / NULLIF(COUNT(DISTINCT s.student_id), 0), 2) as budget_per_student,
            ROUND(SUM(f.salary) / NULLIF(COUNT(DISTINCT f.faculty_id), 0), 2) as avg_faculty_salary
        FROM departments d
        LEFT JOIN students s ON d.dept_id = s.dept_id AND s.status = 'Active'
        LEFT JOIN faculty f ON d.dept_id = f.dept_id AND f.is_active = TRUE
        LEFT JOIN courses c ON d.dept_id = c.dept_id
        GROUP BY d.dept_id, d.dept_name, d.budget
        HAVING student_count > 0 OR faculty_count > 0
        ORDER BY student_count DESC
    ";
    $dept_comparison = getAllRows($sql_dept_comparison);
    ?>
    
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
        <h3 class="font-bold text-purple-900 mb-2">
            <i class="fas fa-database mr-2"></i>SQL Features in Department Comparison:
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="sql-badge sql-join tooltip">LEFT JOIN<span class="tooltiptext">Include all departments</span></span>
            <span class="sql-badge sql-aggregate tooltip">COUNT DISTINCT<span class="tooltiptext">Count unique students/faculty/courses</span></span>
            <span class="sql-badge sql-aggregate tooltip">AVG, MAX, MIN<span class="tooltiptext">Statistical aggregates on CGPA</span></span>
            <span class="sql-badge sql-aggregate tooltip">SUM<span class="tooltiptext">Total salary calculations</span></span>
            <span class="sql-badge sql-advanced tooltip">NULLIF<span class="tooltiptext">Avoid division by zero</span></span>
            <span class="sql-badge sql-advanced tooltip">GROUP BY<span class="tooltiptext">Group by department</span></span>
            <span class="sql-badge sql-advanced tooltip">HAVING<span class="tooltiptext">Filter grouped results</span></span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Department Comparison Analysis</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Students</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Faculty</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Courses</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avg CGPA</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Budget</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">$/Student</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avg Salary</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($dept_comparison as $dept): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($dept['dept_name']); ?></td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <?php echo $dept['student_count']; ?>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <?php echo $dept['faculty_count']; ?>
                            </span>
                        </td>
                        <td class="px-4 py-3"><?php echo $dept['course_count']; ?></td>
                        <td class="px-4 py-3">
                            <span class="font-medium text-purple-600"><?php echo $dept['avg_cgpa'] ?? 'N/A'; ?></span>
                            <span class="text-xs text-gray-500 block">
                                (<?php echo $dept['lowest_cgpa']; ?> - <?php echo $dept['highest_cgpa']; ?>)
                            </span>
                        </td>
                        <td class="px-4 py-3 text-green-600 font-medium"><?php echo formatCurrency($dept['budget']); ?></td>
                        <td class="px-4 py-3"><?php echo $dept['budget_per_student'] ? formatCurrency($dept['budget_per_student']) : 'N/A'; ?></td>
                        <td class="px-4 py-3"><?php echo $dept['avg_faculty_salary'] ? formatCurrency($dept['avg_faculty_salary']) : 'N/A'; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($report_type == 'enrollments'): ?>
    <!-- Enrollment Analysis with CTE -->
    <?php
    // SQL: CTE (WITH clause), complex aggregation
    $sql_enrollment_cte = "
        WITH enrollment_stats AS (
            SELECT 
                c.course_id,
                c.course_code,
                c.course_name,
                c.max_capacity,
                COUNT(e.enroll_id) as enrolled_count,
                COUNT(CASE WHEN e.status = 'Completed' THEN 1 END) as completed_count,
                COUNT(CASE WHEN e.status = 'Dropped' THEN 1 END) as dropped_count,
                ROUND(AVG(CASE WHEN e.grade_points IS NOT NULL THEN e.grade_points END), 2) as avg_grade_points
            FROM courses c
            LEFT JOIN enrollments e ON c.course_id = e.course_id 
                AND e.semester = 'Fall' 
                AND e.academic_year = '2024-2025'
            GROUP BY c.course_id, c.course_code, c.course_name, c.max_capacity
        )
        SELECT 
            *,
            ROUND((enrolled_count / max_capacity) * 100, 1) as capacity_percentage,
            CASE 
                WHEN enrolled_count >= max_capacity THEN 'Full'
                WHEN enrolled_count >= max_capacity * 0.8 THEN 'Almost Full'
                WHEN enrolled_count >= max_capacity * 0.5 THEN 'Half Full'
                ELSE 'Available'
            END as status
        FROM enrollment_stats
        ORDER BY capacity_percentage DESC
    ";
    $enrollment_analysis = getAllRows($sql_enrollment_cte);
    ?>
    
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
        <h3 class="font-bold text-purple-900 mb-2">
            <i class="fas fa-database mr-2"></i>SQL Features in Enrollment Analysis:
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="sql-badge sql-advanced tooltip">WITH (CTE)<span class="tooltiptext">Common Table Expression for readable code</span></span>
            <span class="sql-badge sql-join tooltip">LEFT JOIN<span class="tooltiptext">Include courses without enrollments</span></span>
            <span class="sql-badge sql-aggregate tooltip">COUNT with CASE<span class="tooltiptext">Conditional counting</span></span>
            <span class="sql-badge sql-aggregate tooltip">AVG<span class="tooltiptext">Average grade points</span></span>
            <span class="sql-badge sql-advanced tooltip">CASE Expression<span class="tooltiptext">Status determination logic</span></span>
            <span class="sql-badge sql-advanced tooltip">Calculated Fields<span class="tooltiptext">Capacity percentage calculation</span></span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Course Enrollment Analysis (Fall 2024-2025)</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enrolled</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capacity</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">% Full</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dropped</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Avg Grade</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($enrollment_analysis as $course): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-medium"><?php echo htmlspecialchars($course['course_code']); ?></div>
                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($course['course_name']); ?></div>
                        </td>
                        <td class="px-4 py-3 font-medium"><?php echo $course['enrolled_count']; ?></td>
                        <td class="px-4 py-3"><?php echo $course['max_capacity']; ?></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <span class="font-medium"><?php echo $course['capacity_percentage']; ?>%</span>
                                <div class="ml-2 w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo min($course['capacity_percentage'], 100); ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3"><?php echo $course['completed_count']; ?></td>
                        <td class="px-4 py-3 text-red-600"><?php echo $course['dropped_count']; ?></td>
                        <td class="px-4 py-3 font-medium text-purple-600"><?php echo $course['avg_grade_points'] ?? 'N/A'; ?></td>
                        <td class="px-4 py-3">
                            <?php
                            $status_colors = [
                                'Full' => 'bg-red-100 text-red-800',
                                'Almost Full' => 'bg-yellow-100 text-yellow-800',
                                'Half Full' => 'bg-blue-100 text-blue-800',
                                'Available' => 'bg-green-100 text-green-800'
                            ];
                            $color = $status_colors[$course['status']];
                            ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?php echo $color; ?>">
                                <?php echo $course['status']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($report_type == 'attendance'): ?>
    <!-- Attendance Report using Views -->
    <?php
    // SQL: Using pre-created VIEW
    $sql_attendance = "
        SELECT * FROM vw_attendance_summary
        ORDER BY attendance_percentage ASC
        LIMIT 20
    ";
    $attendance_data = getAllRows($sql_attendance);
    ?>
    
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
        <h3 class="font-bold text-purple-900 mb-2">
            <i class="fas fa-database mr-2"></i>SQL Features in Attendance Report:
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="sql-badge sql-view tooltip">VIEW<span class="tooltiptext">Using vw_attendance_summary view</span></span>
            <span class="sql-badge sql-select tooltip">ORDER BY<span class="tooltiptext">Sort by attendance percentage</span></span>
            <span class="sql-badge sql-select tooltip">LIMIT<span class="tooltiptext">Top 20 records with lowest attendance</span></span>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Students with Lowest Attendance (Attention Required)</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Sessions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Present</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Absent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Late</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attendance %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($attendance_data as $record): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($record['student_name']); ?></td>
                        <td class="px-6 py-4">
                            <div class="font-medium"><?php echo htmlspecialchars($record['course_code']); ?></div>
                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($record['course_name']); ?></div>
                        </td>
                        <td class="px-6 py-4"><?php echo $record['total_sessions']; ?></td>
                        <td class="px-6 py-4 text-green-600"><?php echo $record['present_count']; ?></td>
                        <td class="px-6 py-4 text-red-600"><?php echo $record['absent_count']; ?></td>
                        <td class="px-6 py-4 text-yellow-600"><?php echo $record['late_count']; ?></td>
                        <td class="px-6 py-4">
                            <?php
                            $percentage = $record['attendance_percentage'];
                            $color = $percentage >= 75 ? 'green' : ($percentage >= 60 ? 'yellow' : 'red');
                            ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-800">
                                <?php echo number_format($percentage, 1); ?>%
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($report_type == 'financial'): ?>
    <!-- Financial Report -->
    <?php
    // SQL: SUM, GROUP BY with ROLLUP (if supported), complex calculations
    $sql_financial = "
        SELECT 
            d.dept_name,
            d.budget,
            COUNT(DISTINCT f.faculty_id) as faculty_count,
            SUM(f.salary) as total_salaries,
            ROUND(d.budget - COALESCE(SUM(f.salary), 0), 2) as remaining_budget,
            ROUND((COALESCE(SUM(f.salary), 0) / NULLIF(d.budget, 0)) * 100, 2) as budget_used_percentage
        FROM departments d
        LEFT JOIN faculty f ON d.dept_id = f.dept_id AND f.is_active = TRUE
        GROUP BY d.dept_id, d.dept_name, d.budget
        ORDER BY total_salaries DESC
    ";
    $financial_data = getAllRows($sql_financial);
    
    $total_budget = getSingleRow("SELECT SUM(budget) as total FROM departments")['total'];
    $total_salaries = getSingleRow("SELECT SUM(salary) as total FROM faculty WHERE is_active = TRUE")['total'];
    ?>
    
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
        <h3 class="font-bold text-purple-900 mb-2">
            <i class="fas fa-database mr-2"></i>SQL Features in Financial Report:
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="sql-badge sql-aggregate tooltip">SUM<span class="tooltiptext">Total budget and salaries</span></span>
            <span class="sql-badge sql-aggregate tooltip">COUNT<span class="tooltiptext">Count faculty per department</span></span>
            <span class="sql-badge sql-advanced tooltip">COALESCE<span class="tooltiptext">Handle NULL values in calculations</span></span>
            <span class="sql-badge sql-advanced tooltip">NULLIF<span class="tooltiptext">Prevent division by zero</span></span>
            <span class="sql-badge sql-advanced tooltip">Calculations<span class="tooltiptext">Budget remaining and percentage used</span></span>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-gray-500 text-sm font-medium">Total Budget</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2"><?php echo formatCurrency($total_budget); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-gray-500 text-sm font-medium">Total Salaries</h3>
            <p class="text-3xl font-bold text-green-600 mt-2"><?php echo formatCurrency($total_salaries); ?></p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-gray-500 text-sm font-medium">Remaining</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2"><?php echo formatCurrency($total_budget - $total_salaries); ?></p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Department Financial Overview</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Budget</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Faculty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Salaries</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remaining</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">% Used</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($financial_data as $dept): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($dept['dept_name']); ?></td>
                        <td class="px-6 py-4 text-blue-600 font-medium"><?php echo formatCurrency($dept['budget']); ?></td>
                        <td class="px-6 py-4"><?php echo $dept['faculty_count']; ?></td>
                        <td class="px-6 py-4 text-green-600 font-medium"><?php echo formatCurrency($dept['total_salaries'] ?? 0); ?></td>
                        <td class="px-6 py-4 <?php echo $dept['remaining_budget'] < 0 ? 'text-red-600' : 'text-purple-600'; ?> font-medium">
                            <?php echo formatCurrency($dept['remaining_budget']); ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <span class="font-medium mr-2"><?php echo $dept['budget_used_percentage']; ?>%</span>
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <?php $bar_width = min($dept['budget_used_percentage'], 100); ?>
                                    <div class="bg-green-600 h-2 rounded-full" style="width: <?php echo $bar_width; ?>%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
