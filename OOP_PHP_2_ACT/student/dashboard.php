<?php
require_once '../classes/student.php';
require_once '../classes/attendance.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit();
}

$student = new Student();
$attendance = new Attendance();

// Get student information
$student->getStudentByUserId($_SESSION['user_id']);

// Get student attendance statistics
$stats = $attendance->getStudentAttendanceStats($student->getId());

// Get today's attendance status
$today = date('Y-m-d');
$hasAttendanceToday = $attendance->hasAttendanceToday($student->getId(), $today);

// Get recent attendance history (last 5 records)
$recentAttendance = $attendance->getStudentAttendanceHistory($student->getId());
$recentAttendance = array_slice($recentAttendance, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#A2D5C6',
                        'secondary': '#CFFFE2',
                        'background': '#F6F6F6',
                        'text': '#000000'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background min-h-screen">
    <?php include 'navbar.php'; ?>

    <div class="max-w-7xl mx-auto px-4 py-8">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-text mb-2">Welcome, <?php echo htmlspecialchars($student->getFullName()); ?>!</h1>
            <p class="text-gray-600">Student ID: <?php echo htmlspecialchars($student->getStudentId()); ?> | <?php echo htmlspecialchars($student->getCourse()); ?> - <?php echo htmlspecialchars($student->getYearLevel()); ?></p>
        </div>

      
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
          
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-text">Mark Attendance</h3>
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-gray-600 mb-4">Mark your attendance for today</p>
                <?php if ($hasAttendanceToday): ?>
                    <div class="bg-green-100 text-green-800 px-3 py-2 rounded-md text-sm font-medium">
                        ✓ Attendance already marked for today
                    </div>
                <?php else: ?>
                    <button onclick="markAttendance()" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                        Mark Attendance
                    </button>
                <?php endif; ?>
            </div>

           
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-text">Attendance History</h3>
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-gray-600 mb-4">View your complete attendance record</p>
                <a href="view_attendance.php" class="block w-full bg-secondary text-text py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium text-center">
                    View History
                </a>
            </div>

           
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-text">Profile</h3>
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <p class="text-gray-600 mb-4">Update your profile information</p>
                <a href="profile.php" class="block w-full bg-secondary text-text py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium text-center">
                    Edit Profile
                </a>
            </div>
        </div>
 <!-- Statistics and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Attendance Statistics -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-text mb-6">Attendance Statistics</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <div class="text-2xl font-bold text-green-600"><?php echo $stats['present_days'] ?? 0; ?></div>
                        <div class="text-sm text-gray-600">Present Days</div>
                    </div>
                    <div class="text-center p-4 bg-red-50 rounded-lg">
                        <div class="text-2xl font-bold text-red-600"><?php echo $stats['absent_days'] ?? 0; ?></div>
                        <div class="text-sm text-gray-600">Absent Days</div>
                    </div>
                    <div class="text-center p-4 bg-yellow-50 rounded-lg">
                        <div class="text-2xl font-bold text-yellow-600"><?php echo $stats['excused_days'] ?? 0; ?></div>
                        <div class="text-sm text-gray-600">Excused Days</div>
                    </div>
                    <div class="text-center p-4 bg-orange-50 rounded-lg">
                        <div class="text-2xl font-bold text-orange-600"><?php echo $stats['late_days'] ?? 0; ?></div>
                        <div class="text-sm text-gray-600">Late Days</div>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Days:</span>
                        <span class="font-semibold text-text"><?php echo $stats['total_days'] ?? 0; ?></span>
                    </div>
                    <?php if (($stats['total_days'] ?? 0) > 0): ?>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-sm text-gray-600">Attendance Rate:</span>
                        <span class="font-semibold text-text">
                            <?php echo round((($stats['present_days'] ?? 0) / $stats['total_days']) * 100, 1); ?>%
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-text mb-6">Recent Attendance</h3>
                <?php if (empty($recentAttendance)): ?>
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p>No attendance records found</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentAttendance as $record): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <div class="font-medium text-text"><?php echo date('M d, Y', strtotime($record['date'])); ?></div>
                                    <div class="text-sm text-gray-600"><?php echo date('h:i A', strtotime($record['time'])); ?></div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full
                                            <?php 
                                            switch($record['status']) {
                                                case 'Present': echo 'bg-green-100 text-green-800'; break;
                                                case 'Absent': echo 'bg-red-100 text-red-800'; break;
                                                case 'Excused': echo 'bg-yellow-100 text-yellow-800'; break;
                                                default: echo 'bg-gray-100 text-gray-800';
                                            }
                                            ?>">
                                            <?php echo $record['status']; ?>
                                        </span>
                                        <?php if ($record['is_late']): ?>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">Late</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="view_attendance.php" class="text-primary hover:text-opacity-80 font-medium text-sm">View All Records</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function markAttendance() {
            if (confirm('Mark your attendance for today?')) {
                fetch('../handler/handleForms.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'mark_attendance'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    alert('An error occurred. Please try again.');
                });
            }
        }
    </script>
</body>
</html>
