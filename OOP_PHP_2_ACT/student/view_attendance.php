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

// Get attendance history
$attendanceHistory = $attendance->getStudentAttendanceHistory($student->getId());

// Get attendance statistics
$stats = $attendance->getStudentAttendanceStats($student->getId());

// Filter parameters
$filter_status = $_GET['status'] ?? '';
$filter_month = $_GET['month'] ?? '';
$filter_year = $_GET['year'] ?? date('Y');

// Apply filters
if ($filter_status || $filter_month || $filter_year) {
    $filteredHistory = [];
    foreach ($attendanceHistory as $record) {
        $record_date = strtotime($record['date']);
        $record_month = date('m', $record_date);
        $record_year = date('Y', $record_date);
        
        $status_match = !$filter_status || $record['status'] === $filter_status;
        $month_match = !$filter_month || $record_month === $filter_month;
        $year_match = $record_year === $filter_year;
        
        if ($status_match && $month_match && $year_match) {
            $filteredHistory[] = $record;
        }
    }
    $attendanceHistory = $filteredHistory;
}

// Get unique months and years for filter dropdowns
$months = [];
$years = [];
foreach ($attendanceHistory as $record) {
    $date = strtotime($record['date']);
    $month = date('m', $date);
    $year = date('Y', $date);
    
    if (!in_array($month, $months)) {
        $months[] = $month;
    }
    if (!in_array($year, $years)) {
        $years[] = $year;
    }
}
sort($months);
rsort($years);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance History - Attendance System</title>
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
            <h1 class="text-3xl font-bold text-text mb-2">Attendance History</h1>
            <p class="text-gray-600">View your complete attendance record</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $stats['present_days'] ?? 0; ?></div>
                <div class="text-sm text-gray-600">Present Days</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-red-600 mb-2"><?php echo $stats['absent_days'] ?? 0; ?></div>
                <div class="text-sm text-gray-600">Absent Days</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-yellow-600 mb-2"><?php echo $stats['excused_days'] ?? 0; ?></div>
                <div class="text-sm text-gray-600">Excused Days</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-orange-600 mb-2"><?php echo $stats['late_days'] ?? 0; ?></div>
                <div class="text-sm text-gray-600">Late Days</div>
            </div>
        </div>

     
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-text mb-4">Filter Records</h3>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Status</option>
                        <option value="Present" <?php echo $filter_status === 'Present' ? 'selected' : ''; ?>>Present</option>
                        <option value="Absent" <?php echo $filter_status === 'Absent' ? 'selected' : ''; ?>>Absent</option>
                        <option value="Excused" <?php echo $filter_status === 'Excused' ? 'selected' : ''; ?>>Excused</option>
                    </select>
                </div>
                <div>
                    <label for="month" class="block text-sm font-medium text-gray-700 mb-2">Month</label>
                    <select id="month" name="month" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Months</option>
                        <?php foreach ($months as $month): ?>
                            <option value="<?php echo $month; ?>" <?php echo $filter_month === $month ? 'selected' : ''; ?>>
                                <?php echo date('F', mktime(0, 0, 0, $month, 1)); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                    <select id="year" name="year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <?php foreach ($years as $year): ?>
                            <option value="<?php echo $year; ?>" <?php echo $filter_year === $year ? 'selected' : ''; ?>>
                                <?php echo $year; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                        Apply Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Attendance Records -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-text">Attendance Records</h3>
                <p class="text-sm text-gray-600">Showing <?php echo count($attendanceHistory); ?> record(s)</p>
            </div>

            <?php if (empty($attendanceHistory)): ?>
                <div class="p-8 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p>No attendance records found</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year Level</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($attendanceHistory as $record): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo date('M d, Y', strtotime($record['date'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo date('h:i A', strtotime($record['time'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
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
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($record['is_late']): ?>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">Yes</span>
                                        <?php else: ?>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($record['course']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($record['year_level']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php echo htmlspecialchars($record['remarks'] ?? ''); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        
        <?php if (!empty($attendanceHistory)): ?>
            <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-text mb-4">Summary</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-text"><?php echo count($attendanceHistory); ?></div>
                        <div class="text-sm text-gray-600">Total Records</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-text">
                            <?php 
                            $present_count = 0;
                            foreach ($attendanceHistory as $record) {
                                if ($record['status'] === 'Present') $present_count++;
                            }
                            echo $present_count;
                            ?>
                        </div>
                        <div class="text-sm text-gray-600">Present Days</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-text">
                            <?php 
                            $late_count = 0;
                            foreach ($attendanceHistory as $record) {
                                if ($record['is_late']) $late_count++;
                            }
                            echo $late_count;
                            ?>
                        </div>
                        <div class="text-sm text-gray-600">Late Days</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
