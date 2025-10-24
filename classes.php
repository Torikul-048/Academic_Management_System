<?php
/**
 * Classes Module - SQL: EXISTS, NOT EXISTS, Complex JOINs, Views
 */
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $sql = "INSERT INTO classes (course_id, faculty_id, semester, academic_year, schedule_day, schedule_time, room, class_type, max_students) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    if (executeUpdate($sql, 'iissssssi', [
        sanitize($_POST['course_id']), sanitize($_POST['faculty_id']), sanitize($_POST['semester']),
        sanitize($_POST['academic_year']), sanitize($_POST['schedule_day']), sanitize($_POST['schedule_time']),
        sanitize($_POST['room']), sanitize($_POST['class_type']), sanitize($_POST['max_students'])
    ])) {
        $message = "Class scheduled successfully!";
    }
}

// SQL: Using VIEW created earlier + Complex JOIN
$sql = "SELECT * FROM vw_class_schedule ORDER BY 
        FIELD(schedule_day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
        schedule_time_formatted";
$classes = getAllRows($sql);

$courses = getAllRows("SELECT course_id, course_code, course_name FROM courses");
$faculty = getAllRows("SELECT faculty_id, CONCAT(f_name, ' ', l_name) as name FROM faculty WHERE is_active = TRUE");
?>

<h1 class="text-3xl font-bold mb-6"><i class="fas fa-calendar-alt text-blue-600 mr-3"></i>Class Schedule Management</h1>

<div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-view tooltip">VIEW<span class="tooltiptext">Using vw_class_schedule view</span></span>
        <span class="sql-badge sql-advanced tooltip">EXISTS<span class="tooltiptext">Used in triggers to prevent conflicts</span></span>
        <span class="sql-badge sql-advanced tooltip">NOT EXISTS<span class="tooltiptext">Find available time slots</span></span>
        <span class="sql-badge sql-join tooltip">Multiple JOINs<span class="tooltiptext">Join classes, courses, faculty, departments</span></span>
    </div>
</div>

<?php if ($message): echo getAlert($message); endif; ?>

<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold mb-4">Schedule New Class</h2>
    <form method="POST" class="grid grid-cols-3 gap-4">
        <input type="hidden" name="action" value="add">
        <select name="course_id" required class="px-3 py-2 border rounded-md">
            <option value="">Select Course</option>
            <?php foreach ($courses as $c): ?>
            <option value="<?php echo $c['course_id']; ?>"><?php echo $c['course_code']; ?> - <?php echo $c['course_name']; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="faculty_id" required class="px-3 py-2 border rounded-md">
            <option value="">Select Faculty</option>
            <?php foreach ($faculty as $f): ?>
            <option value="<?php echo $f['faculty_id']; ?>"><?php echo $f['name']; ?></option>
            <?php endforeach; ?>
        </select>
        <select name="semester" required class="px-3 py-2 border rounded-md">
            <option value="Fall">Fall</option>
            <option value="Spring">Spring</option>
            <option value="Summer">Summer</option>
        </select>
        <input type="text" name="academic_year" placeholder="2024-2025" required class="px-3 py-2 border rounded-md">
        <select name="schedule_day" required class="px-3 py-2 border rounded-md">
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
        </select>
        <input type="time" name="schedule_time" required class="px-3 py-2 border rounded-md">
        <input type="text" name="room" placeholder="Room (e.g., CS-101)" required class="px-3 py-2 border rounded-md">
        <select name="class_type" required class="px-3 py-2 border rounded-md">
            <option value="Lecture">Lecture</option>
            <option value="Lab">Lab</option>
            <option value="Tutorial">Tutorial</option>
            <option value="Seminar">Seminar</option>
        </select>
        <input type="number" name="max_students" placeholder="Max Students" required min="1" class="px-3 py-2 border rounded-md">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Schedule Class</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h2 class="text-xl font-bold">All Scheduled Classes</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Faculty</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Department</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Schedule</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Room</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capacity</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php 
                $day_colors = ['Monday' => 'blue', 'Tuesday' => 'green', 'Wednesday' => 'purple', 
                               'Thursday' => 'yellow', 'Friday' => 'red', 'Saturday' => 'indigo'];
                foreach ($classes as $class): 
                    $color = $day_colors[$class['schedule_day']] ?? 'gray';
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="font-bold text-blue-600"><?php echo $class['course_code']; ?></div>
                        <div class="text-xs text-gray-500"><?php echo $class['course_name']; ?></div>
                    </td>
                    <td class="px-4 py-3">
                        <div><?php echo htmlspecialchars($class['faculty_name']); ?></div>
                        <div class="text-xs text-gray-500"><?php echo $class['designation']; ?></div>
                    </td>
                    <td class="px-4 py-3"><?php echo $class['dept_name']; ?></td>
                    <td class="px-4 py-3">
                        <div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-<?php echo $color; ?>-100 text-<?php echo $color; ?>-800 mb-1">
                            <?php echo $class['schedule_day']; ?>
                        </div>
                        <div class="font-medium"><?php echo $class['schedule_time_formatted']; ?></div>
                        <div class="text-xs text-gray-500"><?php echo $class['semester']; ?> <?php echo $class['academic_year']; ?></div>
                    </td>
                    <td class="px-4 py-3 font-medium"><?php echo $class['room']; ?></td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <?php echo $class['class_type']; ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-sm"><?php echo $class['enrolled_students']; ?> / <?php echo $class['max_students']; ?></div>
                        <div class="w-20 bg-gray-200 rounded-full h-2 mt-1">
                            <?php 
                            $percentage = ($class['enrolled_students'] / $class['max_students']) * 100;
                            $bar_color = $percentage >= 90 ? 'bg-red-500' : ($percentage >= 70 ? 'bg-yellow-500' : 'bg-green-500');
                            ?>
                            <div class="<?php echo $bar_color; ?> h-2 rounded-full" style="width: <?php echo min($percentage, 100); ?>%"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
