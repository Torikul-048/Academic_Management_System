<?php
/**
 * Faculty Management Module
 * SQL Features: INNER JOIN, LEFT JOIN, Subqueries, UPDATE with conditions
 */
include 'includes/header.php';

$message = '';
$message_type = 'success';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $f_name = sanitize($_POST['f_name']);
        $l_name = sanitize($_POST['l_name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']);
        $dept_id = sanitize($_POST['dept_id']);
        $designation = sanitize($_POST['designation']);
        $salary = sanitize($_POST['salary']);
        
        $sql = "INSERT INTO faculty (f_name, l_name, email, phone, dept_id, designation, salary) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        if (executeUpdate($sql, 'ssssisi', [$f_name, $l_name, $email, $phone, $dept_id, $designation, $salary])) {
            $message = "Faculty member added successfully!";
        } else {
            $message = "Error adding faculty member.";
            $message_type = 'error';
        }
    } elseif ($action == 'delete') {
        $faculty_id = sanitize($_POST['faculty_id']);
        $sql = "DELETE FROM faculty WHERE faculty_id = ?";
        if (executeUpdate($sql, 'i', [$faculty_id])) {
            $message = "Faculty member deleted successfully!";
        } else {
            $message = "Error deleting faculty member.";
            $message_type = 'error';
        }
    }
}

// Get filter and sort parameters
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'f.l_name';
$sort_order = isset($_GET['order']) ? sanitize($_GET['order']) : 'ASC';
$filter_dept = isset($_GET['dept_id']) ? sanitize($_GET['dept_id']) : '';
$filter_designation = isset($_GET['designation']) ? sanitize($_GET['designation']) : '';
$filter_hod = isset($_GET['is_hod']) ? sanitize($_GET['is_hod']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// SQL: Complex SELECT with LEFT JOIN, subquery, WHERE filtering, ORDER BY sorting
$sql_faculty = "
    SELECT 
        f.*,
        d.dept_name,
        CONCAT(f.f_name, ' ', f.l_name) as full_name,
        TIMESTAMPDIFF(YEAR, f.hire_date, CURDATE()) as years_of_service,
        (SELECT COUNT(*) FROM classes c WHERE c.faculty_id = f.faculty_id) as total_classes,
        CASE WHEN d.hod_id = f.faculty_id THEN 'Yes' ELSE 'No' END as is_hod
    FROM faculty f
    LEFT JOIN departments d ON f.dept_id = d.dept_id
    WHERE 1=1
";

// Apply search filter
if (!empty($search)) {
    $sql_faculty .= " AND (f.f_name LIKE '%" . $search . "%' OR f.l_name LIKE '%" . $search . "%' OR f.email LIKE '%" . $search . "%')";
}

// Apply department filter
if (!empty($filter_dept)) {
    $sql_faculty .= " AND f.dept_id = " . intval($filter_dept);
}

// Apply designation filter
if (!empty($filter_designation)) {
    $sql_faculty .= " AND f.designation = '" . $filter_designation . "'";
}

// Apply HOD filter
if ($filter_hod === 'yes') {
    $sql_faculty .= " AND d.hod_id = f.faculty_id";
} elseif ($filter_hod === 'no') {
    $sql_faculty .= " AND (d.hod_id != f.faculty_id OR d.hod_id IS NULL)";
}

// Apply sorting
$allowed_sorts = ['f.l_name', 'f.f_name', 'f.salary', 'f.hire_date', 'f.designation', 'd.dept_name', 'years_of_service'];
$sort_column = in_array($sort_by, $allowed_sorts) ? $sort_by : 'f.l_name';
$order = ($sort_order === 'DESC') ? 'DESC' : 'ASC';

$sql_faculty .= " ORDER BY " . $sort_column . " " . $order . ", f.f_name " . $order;

$faculty_list = getAllRows($sql_faculty);

$departments = getAllRows("SELECT dept_id, dept_name FROM departments ORDER BY dept_name");
?>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        <i class="fas fa-chalkboard-teacher text-blue-600 mr-3"></i>Faculty Management
    </h1>
</div>

<div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
    <h3 class="font-bold text-purple-900 mb-2"><i class="fas fa-database mr-2"></i>SQL Features:</h3>
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-select">SELECT</span>
        <span class="sql-badge sql-insert">INSERT</span>
        <span class="sql-badge sql-delete">DELETE</span>
        <span class="sql-badge sql-join tooltip">LEFT JOIN<span class="tooltiptext">LEFT JOIN departments ON faculty.dept_id = departments.dept_id</span></span>
        <span class="sql-badge sql-advanced tooltip">Subquery<span class="tooltiptext">(SELECT COUNT(*) FROM classes WHERE faculty_id = f.faculty_id)</span></span>
        <span class="sql-badge sql-advanced tooltip">TIMESTAMPDIFF<span class="tooltiptext">Calculate years of service</span></span>
        <span class="sql-badge sql-advanced tooltip">CASE<span class="tooltiptext">Determine if faculty is HOD</span></span>
        <span class="sql-badge sql-select tooltip">LIKE<span class="tooltiptext">Search: WHERE name LIKE '%keyword%'</span></span>
        <span class="sql-badge sql-select tooltip">ORDER BY<span class="tooltiptext">Sort with ASC/DESC</span></span>
    </div>
</div>

<?php if ($message): echo getAlert($message, $message_type); endif; ?>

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
            <label class="block text-sm font-medium text-gray-700 mb-2">Designation</label>
            <select name="designation" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="Professor" <?php echo $filter_designation === 'Professor' ? 'selected' : ''; ?>>Professor</option>
                <option value="Associate Professor" <?php echo $filter_designation === 'Associate Professor' ? 'selected' : ''; ?>>Associate Professor</option>
                <option value="Assistant Professor" <?php echo $filter_designation === 'Assistant Professor' ? 'selected' : ''; ?>>Assistant Professor</option>
                <option value="Lecturer" <?php echo $filter_designation === 'Lecturer' ? 'selected' : ''; ?>>Lecturer</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">HOD Status</label>
            <select name="is_hod" class="w-full px-3 py-2 border rounded-md">
                <option value="">All</option>
                <option value="yes" <?php echo $filter_hod === 'yes' ? 'selected' : ''; ?>>Yes</option>
                <option value="no" <?php echo $filter_hod === 'no' ? 'selected' : ''; ?>>No</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select name="sort" class="w-full px-3 py-2 border rounded-md">
                <option value="f.l_name" <?php echo $sort_by === 'f.l_name' ? 'selected' : ''; ?>>Name</option>
                <option value="f.salary" <?php echo $sort_by === 'f.salary' ? 'selected' : ''; ?>>Salary</option>
                <option value="f.hire_date" <?php echo $sort_by === 'f.hire_date' ? 'selected' : ''; ?>>Hire Date</option>
                <option value="years_of_service" <?php echo $sort_by === 'years_of_service' ? 'selected' : ''; ?>>Experience</option>
                <option value="d.dept_name" <?php echo $sort_by === 'd.dept_name' ? 'selected' : ''; ?>>Department</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Order</label>
            <div class="flex gap-2">
                <select name="order" class="flex-1 px-3 py-2 border rounded-md">
                    <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>↑ Ascending</option>
                    <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>↓ Descending</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                    <i class="fas fa-search"></i>
                </button>
                <a href="faculty.php" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md inline-flex items-center">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Add Faculty Form -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold mb-4"><i class="fas fa-plus-circle text-green-600 mr-2"></i>Add Faculty Member</h2>
    <form method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="hidden" name="action" value="add">
        <input type="text" name="f_name" placeholder="First Name" required class="px-3 py-2 border rounded-md">
        <input type="text" name="l_name" placeholder="Last Name" required class="px-3 py-2 border rounded-md">
        <input type="email" name="email" placeholder="Email" required class="px-3 py-2 border rounded-md">
        <input type="text" name="phone" placeholder="Phone" class="px-3 py-2 border rounded-md">
        <select name="dept_id" required class="px-3 py-2 border rounded-md">
            <option value="">Select Department</option>
            <?php foreach ($departments as $dept): ?>
            <option value="<?php echo $dept['dept_id']; ?>"><?php echo htmlspecialchars($dept['dept_name']); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="designation" required class="px-3 py-2 border rounded-md">
            <option value="Professor">Professor</option>
            <option value="Associate Professor">Associate Professor</option>
            <option value="Assistant Professor">Assistant Professor</option>
            <option value="Lecturer">Lecturer</option>
            <option value="Instructor">Instructor</option>
        </select>
        <input type="number" name="salary" placeholder="Salary" required step="0.01" class="px-3 py-2 border rounded-md">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md tooltip">
            <i class="fas fa-save mr-2"></i>Add Faculty
            <span class="tooltiptext">SQL: INSERT INTO faculty VALUES (...)</span>
        </button>
    </form>
</div>

<!-- Faculty Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h2 class="text-xl font-bold">
            <i class="fas fa-list mr-2"></i>All Faculty Members
            <span class="text-sm font-normal text-gray-500">(<?php echo count($faculty_list); ?> results)</span>
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('f.l_name')">
                        Name 
                        <?php if ($sort_by === 'f.l_name' || $sort_by === 'f.f_name'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('d.dept_name')">
                        Department 
                        <?php if ($sort_by === 'd.dept_name'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('f.designation')">
                        Designation 
                        <?php if ($sort_by === 'f.designation'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('f.salary')">
                        Salary 
                        <?php if ($sort_by === 'f.salary'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer hover:bg-gray-100" onclick="sortBy('f.hire_date')">
                        Info 
                        <?php if ($sort_by === 'f.hire_date' || $sort_by === 'years_of_service'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($faculty_list as $faculty): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-bold"><?php echo htmlspecialchars($faculty['full_name']); ?></div>
                        <?php if ($faculty['is_hod'] == 'Yes'): ?>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            HOD
                        </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div><?php echo htmlspecialchars($faculty['email']); ?></div>
                        <div class="text-gray-500"><?php echo htmlspecialchars($faculty['phone']); ?></div>
                    </td>
                    <td class="px-6 py-4"><?php echo htmlspecialchars($faculty['dept_name']); ?></td>
                    <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($faculty['designation']); ?></td>
                    <td class="px-6 py-4 font-medium text-green-600"><?php echo formatCurrency($faculty['salary']); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <div>Hired: <?php echo formatDate($faculty['hire_date']); ?></div>
                        <div class="text-gray-500"><?php echo $faculty['years_of_service']; ?> years</div>
                        <div class="text-blue-600"><?php echo $faculty['total_classes']; ?> classes</div>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" class="inline" onsubmit="return confirmDelete();">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="faculty_id" value="<?php echo $faculty['faculty_id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-900 tooltip">
                                <i class="fas fa-trash"></i>
                                <span class="tooltiptext">DELETE FROM faculty WHERE faculty_id = <?php echo $faculty['faculty_id']; ?></span>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
