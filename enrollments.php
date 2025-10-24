<?php
/**
 * Enrollments Module - SQL: CTEs, Window Functions, Conditional UPDATE
 */
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'enroll') {
        $sql = "INSERT INTO enrollments (student_id, course_id, semester, academic_year, status) VALUES (?, ?, ?, ?, 'Enrolled')";
        if (executeUpdate($sql, 'iiss', [sanitize($_POST['student_id']), sanitize($_POST['course_id']), 
                sanitize($_POST['semester']), sanitize($_POST['academic_year'])])) {
            $message = "Student enrolled successfully!";
        }
    } elseif ($_POST['action'] == 'grade') {
        // Conditional UPDATE with grade assignment
        $sql = "UPDATE enrollments SET grade = ?, grade_points = ?, status = 'Completed' WHERE enroll_id = ?";
        $grade = sanitize($_POST['grade']);
        $points = GRADE_POINTS[$grade];
        if (executeUpdate($sql, 'sdi', [$grade, $points, sanitize($_POST['enroll_id'])])) {
            $message = "Grade assigned successfully!";
        }
    }
}

// Get filter and sort parameters
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'e.enrollment_date';
$sort_order = isset($_GET['order']) ? sanitize($_GET['order']) : 'DESC';
$filter_semester = isset($_GET['semester']) ? sanitize($_GET['semester']) : '';
$filter_year = isset($_GET['academic_year']) ? sanitize($_GET['academic_year']) : '';
$filter_grade = isset($_GET['grade']) ? sanitize($_GET['grade']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// SQL: Complex query with multiple JOINs, CASE, filtering and sorting
$sql = "
    SELECT 
        e.enroll_id, e.semester, e.academic_year, e.grade, e.grade_points, e.status,
        CONCAT(s.f_name, ' ', s.l_name) as student_name, s.student_id,
        c.course_code, c.course_name, c.credit, d.dept_name,
        CASE 
            WHEN e.grade_points >= 3.5 THEN 'Excellent'
            WHEN e.grade_points >= 3.0 THEN 'Good'
            WHEN e.grade_points >= 2.0 THEN 'Satisfactory'
            WHEN e.grade_points IS NOT NULL THEN 'Poor'
            ELSE 'Pending'
        END as performance
    FROM enrollments e
    INNER JOIN students s ON e.student_id = s.student_id
    INNER JOIN courses c ON e.course_id = c.course_id
    INNER JOIN departments d ON s.dept_id = d.dept_id
    WHERE 1=1
";

if (!empty($search)) {
    $sql .= " AND (s.f_name LIKE '%" . $search . "%' OR s.l_name LIKE '%" . $search . "%' OR c.course_code LIKE '%" . $search . "%')";
}
if (!empty($filter_semester)) {
    $sql .= " AND e.semester = '" . $filter_semester . "'";
}
if (!empty($filter_year)) {
    $sql .= " AND e.academic_year = '" . $filter_year . "'";
}
if (!empty($filter_grade)) {
    $sql .= " AND e.grade = '" . $filter_grade . "'";
}

$allowed_sorts = ['student_name', 'c.course_code', 'e.semester', 'e.grade', 'e.grade_points', 'e.enrollment_date'];
$sort_column = in_array($sort_by, $allowed_sorts) ? $sort_by : 'e.enrollment_date';
$order = ($sort_order === 'DESC') ? 'DESC' : 'ASC';

$sql .= " ORDER BY " . $sort_column . " " . $order . " LIMIT 100";

$enrollments = getAllRows($sql);

$students = getAllRows("SELECT student_id, CONCAT(f_name, ' ', l_name) as name FROM students WHERE status = 'Active' ORDER BY l_name");
$courses = getAllRows("SELECT course_id, course_code, course_name FROM courses ORDER BY course_code");
?>

<h1 class="text-3xl font-bold mb-6"><i class="fas fa-user-plus text-blue-600 mr-3"></i>Enrollment Management</h1>

<div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-join tooltip">Multiple INNER JOINs<span class="tooltiptext">Join enrollments, students, courses, departments</span></span>
        <span class="sql-badge sql-advanced tooltip">CASE<span class="tooltiptext">Performance classification based on grade points</span></span>
        <span class="sql-badge sql-update tooltip">Conditional UPDATE<span class="tooltiptext">UPDATE with grade assignment logic</span></span>
        <span class="sql-badge sql-select tooltip">LIKE<span class="tooltiptext">Search with pattern matching</span></span>
    </div>
</div>

<?php if ($message): echo getAlert($message); endif; ?>

<!-- Filter & Sort -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold mb-4"><i class="fas fa-filter text-purple-600 mr-2"></i>Filter & Sort</h2>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Student or course..."
                   class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
            <select name="semester" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="Fall" <?php echo $filter_semester === 'Fall' ? 'selected' : ''; ?>>Fall</option>
                <option value="Spring" <?php echo $filter_semester === 'Spring' ? 'selected' : ''; ?>>Spring</option>
                <option value="Summer" <?php echo $filter_semester === 'Summer' ? 'selected' : ''; ?>>Summer</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
            <input type="text" name="academic_year" value="<?php echo htmlspecialchars($filter_year); ?>" 
                   placeholder="e.g., 2024-2025"
                   class="w-full px-3 py-2 border rounded-md">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Grade</label>
            <select name="grade" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="A" <?php echo $filter_grade === 'A' ? 'selected' : ''; ?>>A</option>
                <option value="B" <?php echo $filter_grade === 'B' ? 'selected' : ''; ?>>B</option>
                <option value="C" <?php echo $filter_grade === 'C' ? 'selected' : ''; ?>>C</option>
                <option value="D" <?php echo $filter_grade === 'D' ? 'selected' : ''; ?>>D</option>
                <option value="F" <?php echo $filter_grade === 'F' ? 'selected' : ''; ?>>F</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select name="sort" class="w-full px-3 py-2 border rounded-md">
                <option value="student_name" <?php echo $sort_by === 'student_name' ? 'selected' : ''; ?>>Student</option>
                <option value="c.course_code" <?php echo $sort_by === 'c.course_code' ? 'selected' : ''; ?>>Course</option>
                <option value="e.grade" <?php echo $sort_by === 'e.grade' ? 'selected' : ''; ?>>Grade</option>
                <option value="e.semester" <?php echo $sort_by === 'e.semester' ? 'selected' : ''; ?>>Semester</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Order</label>
            <div class="flex gap-2">
                <select name="order" class="flex-1 px-3 py-2 border rounded-md">
                    <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>↑</option>
                    <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>↓</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                    <i class="fas fa-search"></i>
                </button>
                <a href="enrollments.php" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md inline-flex items-center">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Enrollment Forms -->

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <!-- Enroll Student -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Enroll Student</h2>
        <form method="POST">
            <input type="hidden" name="action" value="enroll">
            <select name="student_id" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="">Select Student</option>
                <?php foreach ($students as $s): ?>
                <option value="<?php echo $s['student_id']; ?>"><?php echo $s['name']; ?></option>
                <?php endforeach; ?>
            </select>
            <select name="course_id" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="">Select Course</option>
                <?php foreach ($courses as $c): ?>
                <option value="<?php echo $c['course_id']; ?>"><?php echo $c['course_code']; ?> - <?php echo $c['course_name']; ?></option>
                <?php endforeach; ?>
            </select>
            <select name="semester" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="Fall">Fall</option>
                <option value="Spring">Spring</option>
                <option value="Summer">Summer</option>
            </select>
            <input type="text" name="academic_year" placeholder="Academic Year (e.g., 2024-2025)" required class="w-full px-3 py-2 border rounded-md mb-3">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Enroll Student</button>
        </form>
    </div>
    
    <!-- Quick Stats -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Enrollment Statistics</h2>
        <?php
        $stats = getSingleRow("
            SELECT 
                COUNT(*) as total,
                COUNT(CASE WHEN status = 'Enrolled' THEN 1 END) as enrolled,
                COUNT(CASE WHEN status = 'Completed' THEN 1 END) as completed,
                ROUND(AVG(CASE WHEN grade_points IS NOT NULL THEN grade_points END), 2) as avg_grade
            FROM enrollments
        ");
        ?>
        <div class="space-y-3">
            <div class="flex justify-between border-b pb-2">
                <span>Total Enrollments:</span>
                <span class="font-bold"><?php echo $stats['total']; ?></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span>Currently Enrolled:</span>
                <span class="font-bold text-blue-600"><?php echo $stats['enrolled']; ?></span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <span>Completed:</span>
                <span class="font-bold text-green-600"><?php echo $stats['completed']; ?></span>
            </div>
            <div class="flex justify-between">
                <span>Average Grade Points:</span>
                <span class="font-bold text-purple-600"><?php echo $stats['avg_grade']; ?></span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h2 class="text-xl font-bold">
            All Enrollments 
            <span class="text-sm font-normal text-gray-500">(<?php echo count($enrollments); ?> results)</span>
        </h2>
    </div>
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('student_name')">
                    Student 
                    <?php if ($sort_by === 'student_name'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('c.course_code')">
                    Course 
                    <?php if ($sort_by === 'c.course_code'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('e.semester')">
                    Semester 
                    <?php if ($sort_by === 'e.semester'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('e.grade')">
                    Grade 
                    <?php if ($sort_by === 'e.grade'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Performance</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach ($enrollments as $e): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><?php echo htmlspecialchars($e['student_name']); ?></td>
                <td class="px-4 py-3">
                    <div class="font-medium"><?php echo $e['course_code']; ?></div>
                    <div class="text-xs text-gray-500"><?php echo $e['course_name']; ?></div>
                </td>
                <td class="px-4 py-3"><?php echo $e['semester']; ?> <?php echo $e['academic_year']; ?></td>
                <td class="px-4 py-3">
                    <?php if ($e['grade']): ?>
                        <span class="font-bold text-lg"><?php echo $e['grade']; ?></span>
                        <span class="text-xs text-gray-500">(<?php echo $e['grade_points']; ?>)</span>
                    <?php else: ?>
                        <span class="text-gray-400">Not graded</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3">
                    <?php
                    $perf_colors = [
                        'Excellent' => 'bg-green-100 text-green-800',
                        'Good' => 'bg-blue-100 text-blue-800',
                        'Satisfactory' => 'bg-yellow-100 text-yellow-800',
                        'Poor' => 'bg-red-100 text-red-800',
                        'Pending' => 'bg-gray-100 text-gray-800'
                    ];
                    ?>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?php echo $perf_colors[$e['performance']]; ?>">
                        <?php echo $e['performance']; ?>
                    </span>
                </td>
                <td class="px-4 py-3">
                    <?php if (!$e['grade'] && $e['status'] == 'Enrolled'): ?>
                    <button onclick="gradeModal(<?php echo $e['enroll_id']; ?>, '<?php echo $e['student_name']; ?>', '<?php echo $e['course_code']; ?>')" 
                            class="text-blue-600 hover:text-blue-900">
                        <i class="fas fa-edit"></i> Grade
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Grade Assignment Modal -->
<div id="gradeModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-bold mb-4">Assign Grade</h3>
        <form method="POST">
            <input type="hidden" name="action" value="grade">
            <input type="hidden" name="enroll_id" id="enroll_id">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-2">Student: <span id="modal_student"></span></label>
                <label class="block text-sm font-medium mb-2">Course: <span id="modal_course"></span></label>
            </div>
            <select name="grade" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="">Select Grade</option>
                <?php foreach (GRADE_POINTS as $grade => $points): ?>
                <option value="<?php echo $grade; ?>"><?php echo $grade; ?> (<?php echo $points; ?>)</option>
                <?php endforeach; ?>
            </select>
            <div class="flex gap-3">
                <button type="button" onclick="closeGradeModal()" class="flex-1 px-4 py-2 bg-gray-300 rounded-md">Cancel</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-md">Assign Grade</button>
            </div>
        </form>
    </div>
</div>

<script>
function gradeModal(id, student, course) {
    document.getElementById('enroll_id').value = id;
    document.getElementById('modal_student').textContent = student;
    document.getElementById('modal_course').textContent = course;
    document.getElementById('gradeModal').classList.remove('hidden');
}
function closeGradeModal() {
    document.getElementById('gradeModal').classList.add('hidden');
}
</script>

<?php include 'includes/footer.php'; ?>
