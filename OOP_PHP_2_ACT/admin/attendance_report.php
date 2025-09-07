<?php
require_once '../classes/attendance.php';
require_once '../classes/student.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$attendance = new Attendance();
$student = new Student();

// Get filter parameters
$course = $_GET['course'] ?? '';
$year_level = $_GET['year_level'] ?? '';
$date = $_GET['date'] ?? '';

// Get attendance data
$attendanceData = [];
$stats = [];

if ($course && $year_level) {
    $attendanceData = $attendance->getAttendanceByCourseAndYear($course, $year_level, $date);
    $stats = $attendance->getAttendanceStatsByCourseAndYear($course, $year_level);
}


$students = $student->getStudentsByCourseAndYear($course, $year_level);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report - <?php echo htmlspecialchars($course); ?> <?php echo htmlspecialchars($year_level); ?></title>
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
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-text mb-2">Attendance Report</h1>
                    <p class="text-gray-600">
                        <?php if ($course && $year_level): ?>
                            <?php echo htmlspecialchars($course); ?> - <?php echo htmlspecialchars($year_level); ?>
                        <?php else: ?>
                            Select course and year level to view attendance
                        <?php endif; ?>
                    </p>
                </div>
                <a href="dashboard.php" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition duration-200">
                    Back to Dashboard
                </a>
            </div>
        </div>

        <?php if (!$course || !$year_level): ?>
       
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-lg font-semibold text-text mb-6">Select Course and Year Level</h3>
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="course" class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                        <select id="course" name="course" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Course</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Software Engineering">Software Engineering</option>
                            <option value="Data Science">Data Science</option>
                            <option value="Cybersecurity">Cybersecurity</option>
                        </select>
                    </div>
                    <div>
                        <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                        <select id="year_level" name="year_level" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Year Level</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                            View Report
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
        
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-3xl font-bold text-text mb-2"><?php echo $stats['total_students'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Total Students</div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $stats['present_count'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Present</div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-3xl font-bold text-red-600 mb-2"><?php echo $stats['absent_count'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Absent</div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-3xl font-bold text-orange-600 mb-2"><?php echo $stats['late_count'] ?? 0; ?></div>
                    <div class="text-sm text-gray-600">Late</div>
                </div>
            </div>

      
            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <h3 class="text-lg font-semibold text-text mb-4">Additional Filters</h3>
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="hidden" name="course" value="<?php echo htmlspecialchars($course); ?>">
                    <input type="hidden" name="year_level" value="<?php echo htmlspecialchars($year_level); ?>">
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Specific Date (Optional)</label>
                        <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                            Apply Filter
                        </button>
                        <a href="attendance_report.php?course=<?php echo urlencode($course); ?>&year_level=<?php echo urlencode($year_level); ?>" 
                           class="bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition duration-200 font-medium">
                            Clear Date
                        </a>
                    </div>
                </form>
            </div>

            <!-- Attendance Records -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-text">Attendance Records</h3>
                    <p class="text-sm text-gray-600">Showing <?php echo count($attendanceData); ?> record(s)</p>
                </div>

                <?php if (empty($attendanceData)): ?>
                    <div class="p-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p>No attendance records found for the selected criteria</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($attendanceData as $record): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?php echo htmlspecialchars($record['full_name']); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php echo htmlspecialchars($record['student_number']); ?>
                                        </td>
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
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            <?php echo htmlspecialchars($record['remarks'] ?? ''); ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="editAttendance(<?php echo $record['id']; ?>, '<?php echo htmlspecialchars($record['status']); ?>', '<?php echo htmlspecialchars($record['remarks'] ?? ''); ?>')" 
                                                    class="text-primary hover:text-opacity-80 transition duration-200 mr-3">
                                                Edit
                                            </button>
                                            <button onclick="deleteAttendance(<?php echo $record['id']; ?>)" 
                                                    class="text-red-600 hover:text-opacity-80 transition duration-200">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Edit Attendance Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-text mb-4">Edit Attendance</h3>
                <form id="editForm" class="space-y-4">
                    <input type="hidden" id="edit_id" name="id">
                    <div>
                        <label for="edit_status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="edit_status" name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="Present">Present</option>
                            <option value="Absent">Absent</option>
                            <option value="Excused">Excused</option>
                        </select>
                    </div>
                    <div>
                        <label for="edit_remarks" class="block text-sm font-medium text-gray-700 mb-2">Remarks</label>
                        <textarea id="edit_remarks" name="remarks" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideEditModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition duration-200">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editAttendance(id, status, remarks) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_remarks').value = remarks;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function hideEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function deleteAttendance(id) {
            if (confirm('Are you sure you want to delete this attendance record?')) {
                fetch('../handler/handleForms.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete_attendance',
                        id: id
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

        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                action: 'update_attendance',
                id: document.getElementById('edit_id').value,
                status: document.getElementById('edit_status').value,
                remarks: document.getElementById('edit_remarks').value
            };
            
            fetch('../handler/handleForms.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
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
        });

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideEditModal();
            }
        });
    </script>
</body>
</html>
