<?php
/**
 * Department Management Module
 * SQL Features: SELECT, INSERT, UPDATE, DELETE, INNER JOIN, LEFT JOIN, 
 * Aggregate functions, subqueries
 */
include 'includes/header.php';

$message = '';
$message_type = 'success';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add') {
            // SQL Feature: INSERT statement
            $dept_name = sanitize($_POST['dept_name']);
            $established_year = sanitize($_POST['established_year']);
            $budget = sanitize($_POST['budget']);
            // Note: hod_name is informational only, hod_id can be set later via edit
            
            $sql = "INSERT INTO departments (dept_name, established_year, budget) VALUES (?, ?, ?)";
            if (executeUpdate($sql, 'sid', [$dept_name, $established_year, $budget])) {
                $message = "Department added successfully!";
                $message_type = 'success';
            } else {
                $message = "Error adding department.";
                $message_type = 'error';
            }
        }
        elseif ($action == 'update') {
            // SQL Feature: UPDATE statement with WHERE clause
            $dept_id = sanitize($_POST['dept_id']);
            $dept_name = sanitize($_POST['dept_name']);
            $established_year = sanitize($_POST['established_year']);
            $budget = sanitize($_POST['budget']);
            $hod_id = !empty($_POST['hod_id']) ? sanitize($_POST['hod_id']) : null;
            
            $sql = "UPDATE departments SET dept_name = ?, established_year = ?, budget = ?, hod_id = ? WHERE dept_id = ?";
            if (executeUpdate($sql, 'sdiii', [$dept_name, $established_year, $budget, $hod_id, $dept_id])) {
                $message = "Department updated successfully!";
                $message_type = 'success';
            } else {
                $message = "Error updating department.";
                $message_type = 'error';
            }
        }
        elseif ($action == 'delete') {
            // SQL Feature: DELETE statement with WHERE clause
            $dept_id = sanitize($_POST['dept_id']);
            
            $sql = "DELETE FROM departments WHERE dept_id = ?";
            if (executeUpdate($sql, 'i', [$dept_id])) {
                $message = "Department deleted successfully!";
                $message_type = 'success';
            } else {
                $message = "Error deleting department. May have associated records.";
                $message_type = 'error';
            }
        }
    }
}

// Get filter and sort parameters
$sort_by = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'dept_name';
$sort_order = isset($_GET['order']) ? sanitize($_GET['order']) : 'ASC';
$filter_hod = isset($_GET['has_hod']) ? sanitize($_GET['has_hod']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// SQL Feature: Complex SELECT with multiple LEFT JOINs, subqueries, WHERE filtering, ORDER BY sorting
$sql_departments = "
    SELECT 
        d.dept_id,
        d.dept_name,
        d.established_year,
        d.budget,
        d.hod_id,
        CONCAT(h.f_name, ' ', h.l_name) as hod_name,
        (SELECT COUNT(*) FROM students s WHERE s.dept_id = d.dept_id AND s.status = 'Active') as student_count,
        (SELECT COUNT(*) FROM faculty f WHERE f.dept_id = d.dept_id AND f.is_active = TRUE) as faculty_count,
        (SELECT COUNT(*) FROM courses c WHERE c.dept_id = d.dept_id) as course_count,
        (SELECT ROUND(AVG(s.cgpa), 2) FROM students s WHERE s.dept_id = d.dept_id AND s.status = 'Active') as avg_cgpa
    FROM departments d
    LEFT JOIN faculty h ON d.hod_id = h.faculty_id
    WHERE 1=1
";

// Apply search filter
if (!empty($search)) {
    $sql_departments .= " AND d.dept_name LIKE '%" . $search . "%'";
}

// Apply HOD filter
if ($filter_hod === 'yes') {
    $sql_departments .= " AND d.hod_id IS NOT NULL";
} elseif ($filter_hod === 'no') {
    $sql_departments .= " AND d.hod_id IS NULL";
}

// Apply sorting
$allowed_sorts = ['dept_name', 'established_year', 'budget', 'student_count', 'faculty_count'];
$sort_column = in_array($sort_by, $allowed_sorts) ? $sort_by : 'dept_name';
$order = ($sort_order === 'DESC') ? 'DESC' : 'ASC';

if (in_array($sort_by, ['student_count', 'faculty_count'])) {
    // For subquery columns, need to repeat the subquery
    if ($sort_by === 'student_count') {
        $sql_departments .= " ORDER BY (SELECT COUNT(*) FROM students s WHERE s.dept_id = d.dept_id AND s.status = 'Active') " . $order;
    } else {
        $sql_departments .= " ORDER BY (SELECT COUNT(*) FROM faculty f WHERE f.dept_id = d.dept_id AND f.is_active = TRUE) " . $order;
    }
} else {
    $sql_departments .= " ORDER BY d." . $sort_column . " " . $order;
}

$departments = getAllRows($sql_departments);

// SQL Feature: SELECT for dropdown - Get all faculty for HOD selection
$sql_faculty = "
    SELECT faculty_id, CONCAT(f_name, ' ', l_name) as name, dept_id 
    FROM faculty 
    WHERE is_active = TRUE 
    ORDER BY l_name, f_name
";
$faculty_list = getAllRows($sql_faculty);
?>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        <i class="fas fa-building text-blue-600 mr-3"></i>Department Management
    </h1>
    <p class="text-gray-600">Manage academic departments, assign HODs, and track statistics</p>
</div>

<!-- SQL Features Used -->
<div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-4 mb-6 rounded-r-lg">
    <h3 class="font-bold text-purple-900 mb-2">
        <i class="fas fa-database mr-2"></i>SQL Features on This Page:
    </h3>
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-select tooltip">SELECT<span class="tooltiptext">Retrieve department data</span></span>
        <span class="sql-badge sql-insert tooltip">INSERT<span class="tooltiptext">INSERT INTO departments VALUES (...)</span></span>
        <span class="sql-badge sql-update tooltip">UPDATE<span class="tooltiptext">UPDATE departments SET ... WHERE dept_id = ?</span></span>
        <span class="sql-badge sql-delete tooltip">DELETE<span class="tooltiptext">DELETE FROM departments WHERE dept_id = ?</span></span>
        <span class="sql-badge sql-join tooltip">LEFT JOIN<span class="tooltiptext">LEFT JOIN faculty ON dept.hod_id = faculty.faculty_id</span></span>
        <span class="sql-badge sql-advanced tooltip">Subqueries<span class="tooltiptext">(SELECT COUNT(*) FROM students WHERE dept_id = d.dept_id)</span></span>
        <span class="sql-badge sql-aggregate tooltip">COUNT<span class="tooltiptext">COUNT(*) - Count students, faculty, courses</span></span>
        <span class="sql-badge sql-aggregate tooltip">AVG<span class="tooltiptext">AVG(cgpa) - Average student CGPA</span></span>
        <span class="sql-badge sql-advanced tooltip">CONCAT<span class="tooltiptext">CONCAT(f_name, ' ', l_name)</span></span>
        <span class="sql-badge sql-select tooltip">WHERE<span class="tooltiptext">Filter with WHERE clause</span></span>
        <span class="sql-badge sql-select tooltip">ORDER BY<span class="tooltiptext">Sort results by department name</span></span>
        <span class="sql-badge sql-select tooltip">LIKE<span class="tooltiptext">Search: WHERE dept_name LIKE '%keyword%'</span></span>
        <span class="sql-badge sql-select tooltip">IS NULL<span class="tooltiptext">Filter: WHERE hod_id IS NULL / IS NOT NULL</span></span>
    </div>
</div>

<?php if ($message): ?>
    <?php echo getAlert($message, $message_type); ?>
<?php endif; ?>

<!-- Add Department Form -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">
        <i class="fas fa-plus-circle text-green-600 mr-2"></i>Add New Department
    </h2>
    <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="hidden" name="action" value="add">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
            <input type="text" name="dept_name" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Established Year *</label>
            <input type="number" name="established_year" required min="1900" max="2100"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Budget ($) *</label>
            <input type="number" name="budget" required step="0.01" min="0"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Head of Department</label>
            <input type="text" name="hod_name" placeholder="Enter HOD name"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex items-end md:col-span-4">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition tooltip">
                <i class="fas fa-save mr-2"></i>Add Department
                <span class="tooltiptext">SQL: INSERT INTO departments (dept_name, established_year, budget) VALUES (?, ?, ?)</span>
            </button>
        </div>
    </form>
</div>

<!-- Sorting and Filtering -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">
        <i class="fas fa-filter text-purple-600 mr-2"></i>Filter & Sort
    </h2>
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Department</label>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Search by name..."
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Has HOD</label>
            <select name="has_hod" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All</option>
                <option value="yes" <?php echo $filter_hod === 'yes' ? 'selected' : ''; ?>>Yes</option>
                <option value="no" <?php echo $filter_hod === 'no' ? 'selected' : ''; ?>>No</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="dept_name" <?php echo $sort_by === 'dept_name' ? 'selected' : ''; ?>>Name</option>
                <option value="established_year" <?php echo $sort_by === 'established_year' ? 'selected' : ''; ?>>Year</option>
                <option value="budget" <?php echo $sort_by === 'budget' ? 'selected' : ''; ?>>Budget</option>
                <option value="student_count" <?php echo $sort_by === 'student_count' ? 'selected' : ''; ?>>Students</option>
                <option value="faculty_count" <?php echo $sort_by === 'faculty_count' ? 'selected' : ''; ?>>Faculty</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Order</label>
            <div class="flex gap-2">
                <select name="order" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="ASC" <?php echo $sort_order === 'ASC' ? 'selected' : ''; ?>>ASC ↑</option>
                    <option value="DESC" <?php echo $sort_order === 'DESC' ? 'selected' : ''; ?>>DESC ↓</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                    <i class="fas fa-search"></i>
                </button>
                <a href="departments.php" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md transition inline-flex items-center">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Departments Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-900">
            <i class="fas fa-list text-blue-600 mr-2"></i>All Departments 
            <span class="text-sm font-normal text-gray-500">(<?php echo count($departments); ?> results)</span>
        </h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortBy('dept_name')">
                        Department 
                        <?php if ($sort_by === 'dept_name'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">HOD</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortBy('established_year')">
                        Established 
                        <?php if ($sort_by === 'established_year'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortBy('budget')">
                        Budget 
                        <?php if ($sort_by === 'budget'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100" onclick="sortBy('student_count')">
                        Statistics 
                        <?php if ($sort_by === 'student_count' || $sort_by === 'faculty_count'): ?>
                            <i class="fas fa-sort-<?php echo $sort_order === 'ASC' ? 'up' : 'down'; ?> text-blue-600"></i>
                        <?php else: ?>
                            <i class="fas fa-sort text-gray-400"></i>
                        <?php endif; ?>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($departments as $dept): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900"><?php echo htmlspecialchars($dept['dept_name']); ?></div>
                        <div class="text-xs text-gray-500">ID: <?php echo $dept['dept_id']; ?></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            <?php echo $dept['hod_name'] ? htmlspecialchars($dept['hod_name']) : '<span class="text-gray-400">Not Assigned</span>'; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo $dept['established_year']; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-green-600"><?php echo formatCurrency($dept['budget']); ?></span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <?php echo $dept['student_count']; ?> Students
                            </span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <?php echo $dept['faculty_count']; ?> Faculty
                            </span>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <?php echo $dept['course_count']; ?> Courses
                            </span>
                            <?php if ($dept['avg_cgpa']): ?>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Avg CGPA: <?php echo $dept['avg_cgpa']; ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <button onclick="editDepartment(<?php echo htmlspecialchars(json_encode($dept)); ?>)" 
                                class="text-blue-600 hover:text-blue-900 mr-3 tooltip">
                            <i class="fas fa-edit"></i>
                            <span class="tooltiptext">Edit department details</span>
                        </button>
                        <form method="POST" class="inline" onsubmit="return confirmDelete('Delete this department?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="dept_id" value="<?php echo $dept['dept_id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-900 tooltip">
                                <i class="fas fa-trash"></i>
                                <span class="tooltiptext">SQL: DELETE FROM departments WHERE dept_id = <?php echo $dept['dept_id']; ?></span>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">
                <i class="fas fa-edit text-blue-600 mr-2"></i>Edit Department
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="dept_id" id="edit_dept_id">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Department Name *</label>
                    <input type="text" name="dept_name" id="edit_dept_name" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Established Year *</label>
                    <input type="number" name="established_year" id="edit_established_year" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Budget ($) *</label>
                    <input type="number" name="budget" id="edit_budget" required step="0.01" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Head of Department</label>
                    <select name="hod_id" id="edit_hod_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Select HOD --</option>
                        <?php foreach ($faculty_list as $faculty): ?>
                        <option value="<?php echo $faculty['faculty_id']; ?>">
                            <?php echo htmlspecialchars($faculty['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeModal()" 
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition tooltip">
                    <i class="fas fa-save mr-2"></i>Update Department
                    <span class="tooltiptext">SQL: UPDATE departments SET ... WHERE dept_id = ?</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editDepartment(dept) {
    document.getElementById('edit_dept_id').value = dept.dept_id;
    document.getElementById('edit_dept_name').value = dept.dept_name;
    document.getElementById('edit_established_year').value = dept.established_year;
    document.getElementById('edit_budget').value = dept.budget;
    document.getElementById('edit_hod_id').value = dept.hod_id || '';
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>

<?php include 'includes/footer.php'; ?>
