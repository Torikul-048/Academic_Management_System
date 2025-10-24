<?php
require_once 'includes/config.php';
require_once 'includes/constants.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getPageTitle(); ?> - <?php echo APP_NAME; ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .tooltip {
            position: relative;
            display: inline-block;
        }
        .tooltip .tooltiptext {
            visibility: hidden;
            width: auto;
            min-width: 200px;
            max-width: 400px;
            background-color: #1f2937;
            color: #fff;
            text-align: left;
            border-radius: 6px;
            padding: 8px 12px;
            position: absolute;
            z-index: 1000;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
            white-space: pre-wrap;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .tooltip .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #1f2937 transparent transparent transparent;
        }
        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
        .sql-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin: 2px;
            cursor: help;
        }
        .sql-select { background-color: #dbeafe; color: #1e40af; }
        .sql-insert { background-color: #dcfce7; color: #166534; }
        .sql-update { background-color: #fef3c7; color: #92400e; }
        .sql-delete { background-color: #fee2e2; color: #991b1b; }
        .sql-join { background-color: #e9d5ff; color: #6b21a8; }
        .sql-aggregate { background-color: #fed7aa; color: #9a3412; }
        .sql-procedure { background-color: #fecaca; color: #7f1d1d; }
        .sql-view { background-color: #bfdbfe; color: #1e3a8a; }
        .sql-advanced { background-color: #d1fae5; color: #065f46; }
        
        /* Ensure content boxes align with main container edges */
        .max-w-7xl > .bg-white.rounded-lg.shadow-md,
        .max-w-7xl > div > .bg-white.rounded-lg.shadow-md {
            margin-left: 0;
            margin-right: 0;
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Navigation Bar -->
    <nav class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="flex items-center">
                        <i class="fas fa-graduation-cap text-white text-2xl mr-3"></i>
                        <span class="text-white text-xl font-bold"><?php echo APP_NAME; ?></span>
                    </a>
                </div>
                
                <div class="hidden md:flex items-center space-x-1">
                    <a href="index.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="departments.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-building mr-1"></i> Departments
                    </a>
                    <a href="faculty.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-chalkboard-teacher mr-1"></i> Faculty
                    </a>
                    <a href="students.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-user-graduate mr-1"></i> Students
                    </a>
                    <a href="courses.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-book mr-1"></i> Courses
                    </a>
                    <a href="enrollments.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-user-plus mr-1"></i> Enrollments
                    </a>
                    <a href="classes.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-calendar-alt mr-1"></i> Classes
                    </a>
                    <a href="attendance.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-clipboard-check mr-1"></i> Attendance
                    </a>
                    <a href="reports.php" class="text-white hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-chart-bar mr-1"></i> Reports
                    </a>
                    <a href="sql_features.php" class="text-yellow-300 hover:bg-blue-700 px-3 py-2 rounded-md text-sm font-medium transition">
                        <i class="fas fa-database mr-1"></i> SQL Features
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
