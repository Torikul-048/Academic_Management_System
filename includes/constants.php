<?php
/**
 * System Constants and Helper Functions
 */

// Application settings
define('APP_NAME', 'Academic Management System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/Academic_Management_System/');

// Pagination settings
define('RECORDS_PER_PAGE', 10);

// Grade mappings
const GRADE_POINTS = [
    'A' => 4.00,
    'A-' => 3.75,
    'B+' => 3.50,
    'B' => 3.00,
    'B-' => 2.75,
    'C+' => 2.50,
    'C' => 2.00,
    'C-' => 1.75,
    'D' => 1.00,
    'F' => 0.00
];

// SQL Feature categories for documentation
const SQL_FEATURES = [
    'Basic Operations' => [
        'SELECT' => 'Basic data retrieval',
        'INSERT' => 'Adding new records',
        'UPDATE' => 'Modifying existing records',
        'DELETE' => 'Removing records',
        'WHERE' => 'Filtering data'
    ],
    'Joins' => [
        'INNER JOIN' => 'Matching records from both tables',
        'LEFT JOIN' => 'All records from left table',
        'RIGHT JOIN' => 'All records from right table',
        'FULL JOIN' => 'All records from both tables (emulated)',
        'CROSS JOIN' => 'Cartesian product',
        'SELF JOIN' => 'Joining table to itself'
    ],
    'Aggregate Functions' => [
        'COUNT' => 'Count records',
        'SUM' => 'Calculate total',
        'AVG' => 'Calculate average',
        'MIN' => 'Find minimum value',
        'MAX' => 'Find maximum value',
        'GROUP_CONCAT' => 'Concatenate grouped values'
    ],
    'Grouping & Filtering' => [
        'GROUP BY' => 'Group records',
        'HAVING' => 'Filter grouped records',
        'DISTINCT' => 'Unique values',
        'ORDER BY' => 'Sort results'
    ],
    'Subqueries' => [
        'Scalar Subquery' => 'Single value subquery',
        'Correlated Subquery' => 'Dependent subquery',
        'EXISTS' => 'Check for existence',
        'NOT EXISTS' => 'Check for non-existence',
        'IN' => 'Check against list',
        'ANY/ALL' => 'Compare with subquery values'
    ],
    'Advanced Features' => [
        'UNION' => 'Combine result sets',
        'UNION ALL' => 'Combine with duplicates',
        'CASE' => 'Conditional expressions',
        'COALESCE' => 'Return first non-null',
        'NULLIF' => 'Return null if equal',
        'CAST/CONVERT' => 'Type conversion'
    ],
    'Window Functions' => [
        'ROW_NUMBER' => 'Assign row numbers',
        'RANK' => 'Ranking with gaps',
        'DENSE_RANK' => 'Ranking without gaps',
        'OVER' => 'Window specification',
        'PARTITION BY' => 'Divide into partitions'
    ],
    'CTEs & Advanced' => [
        'WITH (CTE)' => 'Common Table Expressions',
        'Recursive CTE' => 'Self-referencing CTEs',
        'Temporary Tables' => 'Session-specific tables'
    ],
    'Database Objects' => [
        'VIEW' => 'Virtual tables',
        'STORED PROCEDURE' => 'Reusable SQL code',
        'TRIGGER' => 'Automatic actions',
        'INDEX' => 'Performance optimization',
        'FOREIGN KEY' => 'Referential integrity',
        'CHECK Constraint' => 'Data validation'
    ],
    'PL/SQL Features' => [
        'IF-ELSE' => 'Conditional logic',
        'CASE Statement' => 'Multiple conditions',
        'WHILE Loop' => 'Iteration',
        'CURSOR' => 'Row-by-row processing',
        'DECLARE' => 'Variable declaration',
        'SIGNAL' => 'Error handling'
    ],
    'Date/Time Functions' => [
        'CURDATE' => 'Current date',
        'CURRENT_TIMESTAMP' => 'Current timestamp',
        'TIMESTAMPDIFF' => 'Date difference',
        'DATE_FORMAT' => 'Format dates',
        'YEAR/MONTH/DAY' => 'Extract date parts'
    ],
    'String Functions' => [
        'CONCAT' => 'Concatenate strings',
        'SUBSTRING' => 'Extract substring',
        'UPPER/LOWER' => 'Case conversion',
        'TRIM' => 'Remove whitespace',
        'LENGTH' => 'String length'
    ]
];

/**
 * Get page title based on current page
 */
function getPageTitle() {
    $page = basename($_SERVER['PHP_SELF'], '.php');
    $titles = [
        'index' => 'Dashboard',
        'departments' => 'Department Management',
        'faculty' => 'Faculty Management',
        'students' => 'Student Management',
        'courses' => 'Course Management',
        'enrollments' => 'Enrollment Management',
        'classes' => 'Class Schedule',
        'attendance' => 'Attendance Tracking',
        'reports' => 'Reports & Analytics',
        'sql_features' => 'SQL Features Index'
    ];
    return $titles[$page] ?? 'Academic Management System';
}

/**
 * Format date for display
 */
function formatDate($date) {
    return $date ? date('M d, Y', strtotime($date)) : 'N/A';
}

/**
 * Format datetime for display
 */
function formatDateTime($datetime) {
    return $datetime ? date('M d, Y h:i A', strtotime($datetime)) : 'N/A';
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

/**
 * Get alert HTML
 */
function getAlert($message, $type = 'success') {
    $colors = [
        'success' => 'bg-green-100 border-green-400 text-green-700',
        'error' => 'bg-red-100 border-red-400 text-red-700',
        'warning' => 'bg-yellow-100 border-yellow-400 text-yellow-700',
        'info' => 'bg-blue-100 border-blue-400 text-blue-700'
    ];
    
    $color = $colors[$type] ?? $colors['info'];
    
    return "<div class='border-l-4 p-4 mb-4 {$color}' role='alert'>
        <p>{$message}</p>
    </div>";
}

/**
 * Calculate age from date of birth
 */
function calculateAge($dob) {
    $birthDate = new DateTime($dob);
    $today = new DateTime('today');
    return $birthDate->diff($today)->y;
}
?>
