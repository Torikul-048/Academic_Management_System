<?php
/**
 * Students Module - SQL Features: RIGHT JOIN, GROUP BY, HAVING, Complex aggregates
 */
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $sql = "INSERT INTO students (f_name, l_name, dob, gender, email, phone, dept_id, admission_year) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        if (executeUpdate($sql, 'ssssssis', [
            sanitize($_POST['f_name']), sanitize($_POST['l_name']), sanitize($_POST['dob']),
            sanitize($_POST['gender']), sanitize($_POST['email']), sanitize($_POST['phone']),
            sanitize($_POST['dept_id']), sanitize($_POST['admission_year'])
        ])) {
            $message = "Student added successfully!";
        }
    }
}

// Get filter and sort parameters
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 's.cgpa';
$sort_order = isset($_GET['order']) ? sanitize($_GET['order']) : 'DESC';
$filter_dept = isset($_GET['dept_id']) ? sanitize($_GET['dept_id']) : '';
$filter_semester = isset($_GET['semester']) ? sanitize($_GET['semester']) : '';
$filter_status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// SQL: LEFT JOIN with GROUP BY, aggregates, WHERE filtering, ORDER BY, HAVING
$sql = "
    SELECT 
        s.student_id, CONCAT(s.f_name, ' ', s.l_name) as name, s.email, s.dob, s.gender,
        d.dept_name, s.admission_year, s.current_semester, s.cgpa, s.status,
        TIMESTAMPDIFF(YEAR, s.dob, CURDATE()) as age,
        COUNT(DISTINCT e.enroll_id) as total_enrollments,
        COUNT(DISTINCT CASE WHEN e.status = 'Completed' THEN e.enroll_id END) as completed_courses
    FROM students s
    LEFT JOIN departments d ON s.dept_id = d.dept_id
    LEFT JOIN enrollments e ON s.student_id = e.student_id
    WHERE 1=1
";

// Apply search filter
if (!empty($search)) {
    $sql .= " AND (s.f_name LIKE '%" . $search . "%' OR s.l_name LIKE '%" . $search . "%' OR s.email LIKE '%" . $search . "%')";
}

// Apply department filter
if (!empty($filter_dept)) {
    $sql .= " AND s.dept_id = " . intval($filter_dept);
}

// Apply semester filter
if (!empty($filter_semester)) {
    $sql .= " AND s.current_semester = " . intval($filter_semester);
}

// Apply status filter
if (!empty($filter_status)) {
    $sql .= " AND s.status = '" . $filter_status . "'";
}

$sql .= " GROUP BY s.student_id";

// Apply HAVING clause for CGPA filter
$min_cgpa = isset($_GET['min_cgpa']) ? floatval($_GET['min_cgpa']) : 0;
if ($min_cgpa > 0) {
    $sql .= " HAVING s.cgpa >= " . $min_cgpa;
}

// Apply sorting
$allowed_sorts = ['name', 's.cgpa', 's.admission_year', 'd.dept_name', 's.current_semester', 'age'];
$sort_column = in_array($sort_by, $allowed_sorts) ? $sort_by : 's.cgpa';
$order = ($sort_order === 'DESC') ? 'DESC' : 'ASC';

$sql .= " ORDER BY " . $sort_column . " " . $order;

$students = getAllRows($sql);
$departments = getAllRows("SELECT dept_id, dept_name FROM departments");
?>

<h1 class="text-3xl font-bold mb-6"><i class="fas fa-user-graduate text-blue-600 mr-3"></i>Student Management</h1>

<div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-join tooltip">LEFT JOIN<span class="tooltiptext">Join with departments and enrollments</span></span>
        <span class="sql-badge sql-aggregate tooltip">COUNT DISTINCT<span class="tooltiptext">Count unique enrollments</span></span>
        <span class="sql-badge sql-advanced tooltip">GROUP BY<span class="tooltiptext">Group by student for aggregates</span></span>
        <span class="sql-badge sql-advanced tooltip">CASE in COUNT<span class="tooltiptext">Conditional counting</span></span>
        <span class="sql-badge sql-advanced tooltip">HAVING<span class="tooltiptext">Filter aggregated results: HAVING cgpa >= ?</span></span>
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
                   placeholder="Name or email..."
                   class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
            <select name="dept_id" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <?php foreach ($departments as $dept): ?>
                <option value="<?php echo $dept['dept_id']; ?>" <?php echo $filter_dept == $dept['dept_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($dept['dept_name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
            <select name="semester" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="<?php echo $i; ?>" <?php echo $filter_semester == $i ? 'selected' : ''; ?>><?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select name="status" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="Active" <?php echo $filter_status === 'Active' ? 'selected' : ''; ?>>Active</option>
                <option value="Graduated" <?php echo $filter_status === 'Graduated' ? 'selected' : ''; ?>>Graduated</option>
                <option value="Suspended" <?php echo $filter_status === 'Suspended' ? 'selected' : ''; ?>>Suspended</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Min CGPA (HAVING)</label>
            <input type="number" name="min_cgpa" value="<?php echo $min_cgpa > 0 ? $min_cgpa : ''; ?>" 
                   step="0.1" min="0" max="4" placeholder="0.0"
                   class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select name="sort" class="w-full px-3 py-2 border rounded-md">
                <option value="name" <?php echo $sort_by === 'name' ? 'selected' : ''; ?>>Name</option>
                <option value="s.cgpa" <?php echo $sort_by === 's.cgpa' ? 'selected' : ''; ?>>CGPA</option>
                <option value="s.admission_year" <?php echo $sort_by === 's.admission_year' ? 'selected' : ''; ?>>Admission Year</option>
                <option value="age" <?php echo $sort_by === 'age' ? 'selected' : ''; ?>>Age</option>
                <option value="d.dept_name" <?php echo $sort_by === 'd.dept_name' ? 'selected' : ''; ?>>Department</option>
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
                <a href="students.php" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md inline-flex items-center">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Add Student Form -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold mb-4"><i class="fas fa-plus-circle text-green-600 mr-2"></i>Add Student</h2>
    <form method="POST" class="grid grid-cols-3 gap-4">
        <input type="hidden" name="action" value="add">
        <input type="text" name="f_name" placeholder="First Name" required class="px-3 py-2 border rounded-md">
        <input type="text" name="l_name" placeholder="Last Name" required class="px-3 py-2 border rounded-md">
        <input type="email" name="email" placeholder="Email" required class="px-3 py-2 border rounded-md">
        <input type="date" name="dob" required class="px-3 py-2 border rounded-md">
        <select name="gender" required class="px-3 py-2 border rounded-md">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <input type="text" name="phone" placeholder="Phone" class="px-3 py-2 border rounded-md">
        <select name="dept_id" required class="px-3 py-2 border rounded-md">
            <option value="">Select Department</option>
            <?php foreach ($departments as $d): ?>
            <option value="<?php echo $d['dept_id']; ?>"><?php echo $d['dept_name']; ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="admission_year" placeholder="Admission Year" required min="2000" max="2100" class="px-3 py-2 border rounded-md">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Add Student</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h2 class="text-xl font-bold">
            All Students 
            <span class="text-sm font-normal text-gray-500">(<?php echo count($students); ?> results)</span>
        </h2>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('name')">
                    Student 
                    <?php if ($sort_by === 'name'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('d.dept_name')">
                    Department 
                    <?php if ($sort_by === 'd.dept_name'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('s.admission_year')">
                    Academic Info 
                    <?php if ($sort_by === 's.admission_year' || $sort_by === 's.current_semester'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Enrollments</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('s.cgpa')">
                    CGPA 
                    <?php if ($sort_by === 's.cgpa'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach ($students as $s): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="font-bold"><?php echo htmlspecialchars($s['name']); ?></div>
                    <div class="text-sm text-gray-500"><?php echo $s['email']; ?></div>
                    <div class="text-xs text-gray-400">Age: <?php echo $s['age']; ?> | <?php echo $s['gender']; ?></div>
                </td>
                <td class="px-6 py-4"><?php echo htmlspecialchars($s['dept_name']); ?></td>
                <td class="px-6 py-4 text-sm">
                    <div>Admitted: <?php echo $s['admission_year']; ?></div>
                    <div>Semester: <?php echo $s['current_semester']; ?></div>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-<?php echo $s['status'] == 'Active' ? 'green' : 'gray'; ?>-100 text-<?php echo $s['status'] == 'Active' ? 'green' : 'gray'; ?>-800">
                        <?php echo $s['status']; ?>
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm">Total: <?php echo $s['total_enrollments']; ?></div>
                    <div class="text-sm text-green-600">Completed: <?php echo $s['completed_courses']; ?></div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-2xl font-bold text-blue-600"><?php echo number_format($s['cgpa'], 2); ?></span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
