<?php
/**
 * Courses Module - SQL: SELF JOIN, UNION, CROSS JOIN concepts
 */
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $sql = "INSERT INTO courses (course_code, course_name, dept_id, credit, prerequisite_id, course_level, max_capacity) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $prereq = !empty($_POST['prerequisite_id']) ? sanitize($_POST['prerequisite_id']) : null;
    if (executeUpdate($sql, 'ssiissi', [
        sanitize($_POST['course_code']), sanitize($_POST['course_name']), sanitize($_POST['dept_id']),
        sanitize($_POST['credit']), $prereq, sanitize($_POST['course_level']), sanitize($_POST['max_capacity'])
    ])) {
        $message = "Course added successfully!";
    }
}

// Get filter and sort parameters
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'c.course_code';
$sort_order = isset($_GET['order']) ? sanitize($_GET['order']) : 'ASC';
$filter_dept = isset($_GET['dept_id']) ? sanitize($_GET['dept_id']) : '';
$filter_level = isset($_GET['course_level']) ? sanitize($_GET['course_level']) : '';
$filter_prereq = isset($_GET['has_prereq']) ? sanitize($_GET['has_prereq']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// SQL: SELF JOIN to show prerequisite courses with filtering and sorting
$sql = "
    SELECT 
        c.course_id, c.course_code, c.course_name, c.credit, c.course_level, c.max_capacity,
        d.dept_name,
        prereq.course_code as prereq_code, prereq.course_name as prereq_name,
        (SELECT COUNT(*) FROM enrollments WHERE course_id = c.course_id) as enrollment_count
    FROM courses c
    INNER JOIN departments d ON c.dept_id = d.dept_id
    LEFT JOIN courses prereq ON c.prerequisite_id = prereq.course_id
    WHERE 1=1
";

// Apply search filter
if (!empty($search)) {
    $sql .= " AND (c.course_code LIKE '%" . $search . "%' OR c.course_name LIKE '%" . $search . "%')";
}

// Apply department filter
if (!empty($filter_dept)) {
    $sql .= " AND c.dept_id = " . intval($filter_dept);
}

// Apply level filter
if (!empty($filter_level)) {
    $sql .= " AND c.course_level = '" . $filter_level . "'";
}

// Apply prerequisite filter
if ($filter_prereq === 'yes') {
    $sql .= " AND c.prerequisite_id IS NOT NULL";
} elseif ($filter_prereq === 'no') {
    $sql .= " AND c.prerequisite_id IS NULL";
}

// Apply sorting
$allowed_sorts = ['c.course_code', 'c.course_name', 'c.credit', 'd.dept_name', 'c.course_level', 'enrollment_count'];
$sort_column = in_array($sort_by, $allowed_sorts) ? $sort_by : 'c.course_code';
$order = ($sort_order === 'DESC') ? 'DESC' : 'ASC';

$sql .= " ORDER BY " . $sort_column . " " . $order;

$courses = getAllRows($sql);
$departments = getAllRows("SELECT dept_id, dept_name FROM departments");
$all_courses = getAllRows("SELECT course_id, course_code, course_name FROM courses ORDER BY course_code");
?>

<h1 class="text-3xl font-bold mb-6"><i class="fas fa-book text-blue-600 mr-3"></i>Course Management</h1>

<div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-join tooltip">SELF JOIN<span class="tooltiptext">LEFT JOIN courses ON c.prerequisite_id = prereq.course_id</span></span>
        <span class="sql-badge sql-join tooltip">INNER JOIN<span class="tooltiptext">Join with departments table</span></span>
        <span class="sql-badge sql-advanced tooltip">Subquery<span class="tooltiptext">(SELECT COUNT(*) FROM enrollments)</span></span>
        <span class="sql-badge sql-select tooltip">LIKE<span class="tooltiptext">Search with pattern matching</span></span>
        <span class="sql-badge sql-select tooltip">IS NULL<span class="tooltiptext">Filter: WHERE prerequisite_id IS NULL</span></span>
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
                   placeholder="Code or name..."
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
            <label class="block text-sm font-medium text-gray-700 mb-2">Level</label>
            <select name="course_level" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="Undergraduate" <?php echo $filter_level === 'Undergraduate' ? 'selected' : ''; ?>>Undergraduate</option>
                <option value="Graduate" <?php echo $filter_level === 'Graduate' ? 'selected' : ''; ?>>Graduate</option>
                <option value="Postgraduate" <?php echo $filter_level === 'Postgraduate' ? 'selected' : ''; ?>>Postgraduate</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Has Prerequisite</label>
            <select name="has_prereq" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="yes" <?php echo $filter_prereq === 'yes' ? 'selected' : ''; ?>>Yes</option>
                <option value="no" <?php echo $filter_prereq === 'no' ? 'selected' : ''; ?>>No</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select name="sort" class="w-full px-3 py-2 border rounded-md">
                <option value="c.course_code" <?php echo $sort_by === 'c.course_code' ? 'selected' : ''; ?>>Code</option>
                <option value="c.course_name" <?php echo $sort_by === 'c.course_name' ? 'selected' : ''; ?>>Name</option>
                <option value="c.credit" <?php echo $sort_by === 'c.credit' ? 'selected' : ''; ?>>Credits</option>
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
                <a href="courses.php" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md inline-flex items-center">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Add Course Form -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold mb-4"><i class="fas fa-plus-circle text-green-600 mr-2"></i>Add Course</h2>
    <form method="POST" class="grid grid-cols-3 gap-4">
        <input type="hidden" name="action" value="add">
        <input type="text" name="course_code" placeholder="Course Code (e.g., CS101)" required class="px-3 py-2 border rounded-md">
        <input type="text" name="course_name" placeholder="Course Name" required class="px-3 py-2 border rounded-md">
        <select name="dept_id" required class="px-3 py-2 border rounded-md">
            <option value="">Department</option>
            <?php foreach ($departments as $d): ?>
            <option value="<?php echo $d['dept_id']; ?>"><?php echo $d['dept_name']; ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="credit" placeholder="Credits" required min="1" max="6" class="px-3 py-2 border rounded-md">
        <select name="prerequisite_id" class="px-3 py-2 border rounded-md">
            <option value="">No Prerequisite</option>
            <?php foreach ($all_courses as $c): ?>
            <option value="<?php echo $c['course_id']; ?>"><?php echo $c['course_code']; ?> - <?php echo $c['course_name']; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="course_level" required class="px-3 py-2 border rounded-md">
            <option value="Undergraduate">Undergraduate</option>
            <option value="Graduate">Graduate</option>
            <option value="Postgraduate">Postgraduate</option>
        </select>
        <input type="number" name="max_capacity" placeholder="Max Capacity" required min="1" class="px-3 py-2 border rounded-md">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Add Course</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h2 class="text-xl font-bold">
            All Courses 
            <span class="text-sm font-normal text-gray-500">(<?php echo count($courses); ?> results)</span>
        </h2>
    </div>
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('c.course_code')">
                    Code 
                    <?php if ($sort_by === 'c.course_code'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('c.course_name')">
                    Course Name 
                    <?php if ($sort_by === 'c.course_name'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('d.dept_name')">
                    Department 
                    <?php if ($sort_by === 'd.dept_name'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('c.credit')">
                    Credits 
                    <?php if ($sort_by === 'c.credit'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('c.course_level')">
                    Level 
                    <?php if ($sort_by === 'c.course_level'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prerequisite</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capacity</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('enrollment_count')">
                    Enrolled 
                    <?php if ($sort_by === 'enrollment_count'): ?>
                        <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sort text-gray-400"></i>
                    <?php endif; ?>
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            <?php foreach ($courses as $course): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-bold text-blue-600"><?php echo htmlspecialchars($course['course_code']); ?></td>
                <td class="px-4 py-3"><?php echo htmlspecialchars($course['course_name']); ?></td>
                <td class="px-4 py-3"><?php echo htmlspecialchars($course['dept_name']); ?></td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        <?php echo $course['credit']; ?> credits
                    </span>
                </td>
                <td class="px-4 py-3 text-xs"><?php echo $course['course_level']; ?></td>
                <td class="px-4 py-3 text-xs">
                    <?php if ($course['prereq_code']): ?>
                        <span class="text-orange-600"><?php echo $course['prereq_code']; ?></span>
                    <?php else: ?>
                        <span class="text-gray-400">None</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3"><?php echo $course['max_capacity']; ?></td>
                <td class="px-4 py-3">
                    <span class="font-medium <?php echo $course['enrollment_count'] >= $course['max_capacity'] ? 'text-red-600' : 'text-green-600'; ?>">
                        <?php echo $course['enrollment_count']; ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
