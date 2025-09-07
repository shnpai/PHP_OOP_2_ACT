<?php
require_once '../classes/student.php';
require_once '../classes/attendance.php';
require_once '../classes/student_course.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$student = new Student();
$attendance = new Attendance();
$course = new Course();

// Get statistics
$allStudents = $student->getAllStudents();
$allCourses = $course->getAllCourses();
$todaysAttendance = $attendance->getTodaysAttendance();

// Calculate statistics
$totalStudents = count($allStudents);
$totalCourses = count($allCourses);
$todaysPresent = 0;
$todaysAbsent = 0;
$todaysLate = 0;

foreach ($todaysAttendance as $record) {
    if ($record['status'] === 'Present') $todaysPresent++;
    if ($record['status'] === 'Absent') $todaysAbsent++;
    if ($record['is_late']) $todaysLate++;
}


$attendanceByCourse = [];
foreach ($allCourses as $courseData) {
    $courseStats = $attendance->getAttendanceStatsByCourseAndYear($courseData['name'], $courseData['year_levels']);
    $attendanceByCourse[] = [
        'course' => $courseData['name'],
        'year_level' => $courseData['year_levels'],
        'stats' => $courseStats
    ];
}


$recentAttendance = [];
foreach ($allStudents as $studentData) {
    $studentAttendance = $attendance->getStudentAttendanceHistory($studentData['id']);
    if (!empty($studentAttendance)) {
        $recentAttendance = array_merge($recentAttendance, array_slice($studentAttendance, 0, 2));
    }
}


usort($recentAttendance, function($a, $b) {
    return strtotime($b['date']) - strtotime($a['date']);
});
$recentAttendance = array_slice($recentAttendance, 0, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Attendance System</title>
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
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-text mb-2">Admin Dashboard</h1>
            <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Students</p>
                        <p class="text-3xl font-bold text-text"><?php echo $totalStudents; ?></p>
                    </div>
                   
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Courses</p>
                        <p class="text-3xl font-bold text-text"><?php echo $totalCourses; ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Today's Present</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $todaysPresent; ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Today's Late</p>
                        <p class="text-3xl font-bold text-orange-600"><?php echo $todaysLate; ?></p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-text">Manage Students</h3>
                   
                </div>
                <p class="text-gray-600 mb-4">View and manage student records</p>
                <a href="students_list.php" class="block w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium text-center">
                    View Students
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-text">Check Attendance</h3>
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <p class="text-gray-600 mb-4">View attendance by course and year level</p>
                <button onclick="showAttendanceModal()" class="w-full bg-secondary text-text py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                    Check Attendance
                </button>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-text">Manage Courses</h3>
                    <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <p class="text-gray-600 mb-4">Add and manage courses/programs</p>
                <a href="course_management.php" class="block w-full bg-secondary text-text py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium text-center">
                    Manage Courses
                </a>
            </div>
        </div>

        <!-- Attendance Overview and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Attendance by Course -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-text mb-6">Attendance by Course</h3>
                <?php if (empty($attendanceByCourse)): ?>
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p>No attendance data available</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($attendanceByCourse as $courseData): ?>
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="font-medium text-text"><?php echo htmlspecialchars($courseData['course']); ?></h4>
                                    <span class="text-sm text-gray-600"><?php echo htmlspecialchars($courseData['year_level']); ?></span>
                                </div>
                                <div class="grid grid-cols-3 gap-4 text-center">
                                    <div>
                                        <div class="text-lg font-bold text-green-600"><?php echo $courseData['stats']['present_count'] ?? 0; ?></div>
                                        <div class="text-xs text-gray-600">Present</div>
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-red-600"><?php echo $courseData['stats']['absent_count'] ?? 0; ?></div>
                                        <div class="text-xs text-gray-600">Absent</div>
                                    </div>
                                    <div>
                                        <div class="text-lg font-bold text-orange-600"><?php echo $courseData['stats']['late_count'] ?? 0; ?></div>
                                        <div class="text-xs text-gray-600">Late</div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Attendance -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-text mb-6">Recent Attendance</h3>
                <?php if (empty($recentAttendance)): ?>
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p>No recent attendance records</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentAttendance as $record): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <div class="font-medium text-text"><?php echo htmlspecialchars($record['full_name']); ?></div>
                                    <div class="text-sm text-gray-600"><?php echo date('M d, Y h:i A', strtotime($record['date'] . ' ' . $record['time'])); ?></div>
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
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Attendance Check Modal -->
    <div id="attendanceModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-text mb-4">Check Attendance</h3>
                <form id="attendanceForm" class="space-y-4">
                    <div>
                        <label for="modal_course" class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                        <select id="modal_course" name="course" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Course</option>
                            <?php foreach ($allCourses as $courseData): ?>
                                <option value="<?php echo htmlspecialchars($courseData['name']); ?>"><?php echo htmlspecialchars($courseData['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="modal_year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                        <select id="modal_year_level" name="year_level" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Year Level</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideAttendanceModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition duration-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                            Check Attendance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showAttendanceModal() {
            document.getElementById('attendanceModal').classList.remove('hidden');
        }

        function hideAttendanceModal() {
            document.getElementById('attendanceModal').classList.add('hidden');
        }

        document.getElementById('attendanceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const course = document.getElementById('modal_course').value;
            const yearLevel = document.getElementById('modal_year_level').value;
            
            if (course && yearLevel) {
                window.location.href = `attendance_report.php?course=${encodeURIComponent(course)}&year_level=${encodeURIComponent(yearLevel)}`;
            }
        });

        // Close modal when clicking outside
        document.getElementById('attendanceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideAttendanceModal();
            }
        });
    </script>
</body>
</html>
