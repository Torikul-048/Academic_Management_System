<?php
/**
 * Attendance Module - SQL: Stored Procedures, Triggers, CURSORS
 */
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'mark') {
        $sql = "INSERT INTO attendance (student_id, class_id, attendance_date, status, remarks) 
                VALUES (?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE status = ?, remarks = ?";
        $params = [
            sanitize($_POST['student_id']), sanitize($_POST['class_id']), sanitize($_POST['attendance_date']),
            sanitize($_POST['status']), sanitize($_POST['remarks']), sanitize($_POST['status']), sanitize($_POST['remarks'])
        ];
        if (executeUpdate($sql, 'iisssss', $params)) {
            $message = "Attendance marked successfully!";
        }
    }
}

// SQL: Complex query with attendance summary
$sql = "
    SELECT 
        a.att_id, a.attendance_date, a.status, a.remarks,
        CONCAT(s.f_name, ' ', s.l_name) as student_name, s.student_id,
        c.course_code, c.course_name, cl.class_id, cl.room,
        CONCAT(f.f_name, ' ', f.l_name) as faculty_name
    FROM attendance a
    INNER JOIN students s ON a.student_id = s.student_id
    INNER JOIN classes cl ON a.class_id = cl.class_id
    INNER JOIN courses c ON cl.course_id = c.course_id
    INNER JOIN faculty f ON cl.faculty_id = f.faculty_id
    ORDER BY a.attendance_date DESC, c.course_code
    LIMIT 100
";
$attendance_records = getAllRows($sql);

// Get students and classes for form
$students = getAllRows("SELECT student_id, CONCAT(f_name, ' ', l_name) as name FROM students WHERE status = 'Active' ORDER BY l_name");
$classes = getAllRows("
    SELECT cl.class_id, c.course_code, c.course_name, cl.schedule_day, cl.room
    FROM classes cl
    INNER JOIN courses c ON cl.course_id = c.course_id
    WHERE cl.semester = 'Fall' AND cl.academic_year = '2024-2025'
    ORDER BY c.course_code
");

// Attendance summary using VIEW
$summary_sql = "SELECT * FROM vw_attendance_summary ORDER BY attendance_percentage ASC LIMIT 10";
$low_attendance = getAllRows($summary_sql);
?>

<h1 class="text-3xl font-bold mb-6"><i class="fas fa-clipboard-check text-blue-600 mr-3"></i>Attendance Tracking</h1>

<div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <span class="sql-badge sql-procedure tooltip">Stored Procedures<span class="tooltiptext">sp_record_bulk_attendance, sp_attendance_report</span></span>
        <span class="sql-badge sql-procedure tooltip">CURSOR<span class="tooltiptext">Row-by-row processing in bulk attendance</span></span>
        <span class="sql-badge sql-procedure tooltip">LOOP<span class="tooltiptext">WHILE loop in procedures</span></span>
        <span class="sql-badge sql-view tooltip">VIEW<span class="tooltiptext">vw_attendance_summary</span></span>
        <span class="sql-badge sql-advanced tooltip">ON DUPLICATE KEY<span class="tooltiptext">INSERT...ON DUPLICATE KEY UPDATE</span></span>
    </div>
</div>

<?php if ($message): echo getAlert($message); endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Mark Attendance -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Mark Attendance</h2>
        <form method="POST">
            <input type="hidden" name="action" value="mark">
            <select name="student_id" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="">Select Student</option>
                <?php foreach ($students as $s): ?>
                <option value="<?php echo $s['student_id']; ?>"><?php echo $s['name']; ?></option>
                <?php endforeach; ?>
            </select>
            <select name="class_id" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="">Select Class</option>
                <?php foreach ($classes as $cl): ?>
                <option value="<?php echo $cl['class_id']; ?>">
                    <?php echo $cl['course_code']; ?> - <?php echo $cl['schedule_day']; ?> (<?php echo $cl['room']; ?>)
                </option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="attendance_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full px-3 py-2 border rounded-md mb-3">
            <select name="status" required class="w-full px-3 py-2 border rounded-md mb-3">
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Late">Late</option>
                <option value="Excused">Excused</option>
            </select>
            <input type="text" name="remarks" placeholder="Remarks (optional)" class="w-full px-3 py-2 border rounded-md mb-3">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                <i class="fas fa-check mr-2"></i>Mark Attendance
            </button>
        </form>
    </div>
    
    <!-- Low Attendance Alert -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4 text-red-600">
            <i class="fas fa-exclamation-triangle mr-2"></i>Low Attendance Alert
        </h2>
        <div class="space-y-2 max-h-96 overflow-y-auto">
            <?php foreach ($low_attendance as $la): ?>
            <div class="border-l-4 border-red-500 pl-3 py-2 bg-red-50">
                <div class="font-medium"><?php echo htmlspecialchars($la['student_name']); ?></div>
                <div class="text-sm text-gray-600"><?php echo $la['course_code']; ?> - <?php echo $la['course_name']; ?></div>
                <div class="flex justify-between items-center mt-1">
                    <span class="text-xs text-gray-500">
                        <?php echo $la['present_count']; ?>/<?php echo $la['total_sessions']; ?> sessions
                    </span>
                    <span class="font-bold <?php echo $la['attendance_percentage'] < 60 ? 'text-red-600' : 'text-yellow-600'; ?>">
                        <?php echo number_format($la['attendance_percentage'], 1); ?>%
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Attendance Records -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b">
        <h2 class="text-xl font-bold">Recent Attendance Records</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Faculty</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Room</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php 
                $status_colors = [
                    'Present' => 'bg-green-100 text-green-800',
                    'Absent' => 'bg-red-100 text-red-800',
                    'Late' => 'bg-yellow-100 text-yellow-800',
                    'Excused' => 'bg-blue-100 text-blue-800'
                ];
                foreach ($attendance_records as $record): 
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium"><?php echo formatDate($record['attendance_date']); ?></td>
                    <td class="px-4 py-3"><?php echo htmlspecialchars($record['student_name']); ?></td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-blue-600"><?php echo $record['course_code']; ?></div>
                        <div class="text-xs text-gray-500"><?php echo $record['course_name']; ?></div>
                    </td>
                    <td class="px-4 py-3 text-xs"><?php echo htmlspecialchars($record['faculty_name']); ?></td>
                    <td class="px-4 py-3"><?php echo $record['room']; ?></td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium <?php echo $status_colors[$record['status']]; ?>">
                            <?php echo $record['status']; ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-500"><?php echo htmlspecialchars($record['remarks'] ?? ''); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Note about Stored Procedures -->
<div class="bg-blue-50 border-l-4 border-blue-500 p-4 mt-6">
    <h3 class="font-bold text-blue-900 mb-2">
        <i class="fas fa-info-circle mr-2"></i>Available Stored Procedures:
    </h3>
    <ul class="list-disc list-inside text-sm text-blue-800 space-y-1">
        <li><code>CALL sp_record_bulk_attendance(class_id, date, 'Present')</code> - Mark attendance for all enrolled students</li>
        <li><code>CALL sp_attendance_report(student_id, 'Fall', '2024-2025')</code> - Generate attendance report</li>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>
