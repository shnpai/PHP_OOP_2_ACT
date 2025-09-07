<?php
require_once '../classes/student.php';
require_once '../classes/attendance.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$student = new Student();
$attendance = new Attendance();


$allStudents = $student->getAllStudents();


$filter_course = $_GET['course'] ?? '';
$filter_year = $_GET['year'] ?? '';


if ($filter_course || $filter_year) {
    $filteredStudents = [];
    foreach ($allStudents as $studentData) {
        $course_match = !$filter_course || $studentData['course'] === $filter_course;
        $year_match = !$filter_year || $studentData['year_level'] === $filter_year;
        
        if ($course_match && $year_match) {
            $filteredStudents[] = $studentData;
        }
    }
    $allStudents = $filteredStudents;
}


$courses = [];
$yearLevels = [];
foreach ($allStudents as $studentData) {
    if (!in_array($studentData['course'], $courses)) {
        $courses[] = $studentData['course'];
    }
    if (!in_array($studentData['year_level'], $yearLevels)) {
        $yearLevels[] = $studentData['year_level'];
    }
}
sort($courses);
sort($yearLevels);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List - Attendance System</title>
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
            <h1 class="text-3xl font-bold text-text mb-2">Students Management</h1>
            <p class="text-gray-600">View and manage all student records</p>
        </div>

      
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-text mb-2"><?php echo count($allStudents); ?></div>
                <div class="text-sm text-gray-600">Total Students</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-text mb-2"><?php echo count($courses); ?></div>
                <div class="text-sm text-gray-600">Courses</div>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-3xl font-bold text-text mb-2"><?php echo count($yearLevels); ?></div>
                <div class="text-sm text-gray-600">Year Levels</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-text mb-4">Filter Students</h3>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                    <select id="course" name="course" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo htmlspecialchars($course); ?>" <?php echo $filter_course === $course ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                    <select id="year" name="year" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">All Year Levels</option>
                        <?php foreach ($yearLevels as $year): ?>
                            <option value="<?php echo htmlspecialchars($year); ?>" <?php echo $filter_year === $year ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($year); ?>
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

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-text">Students List</h3>
                <p class="text-sm text-gray-600">Showing <?php echo count($allStudents); ?> student(s)</p>
            </div>

            <?php if (empty($allStudents)): ?>
                <div class="p-8 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <p>No students found</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Full Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year Level</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attendance Stats</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($allStudents as $studentData): ?>
                                <?php
                                // Get attendance stats for this student
                                $studentStats = $attendance->getStudentAttendanceStats($studentData['id']);
                                ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($studentData['student_id']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($studentData['full_name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($studentData['email']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($studentData['course']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($studentData['year_level']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-2">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                                P: <?php echo $studentStats['present_days'] ?? 0; ?>
                                            </span>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">
                                                A: <?php echo $studentStats['absent_days'] ?? 0; ?>
                                            </span>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">
                                                L: <?php echo $studentStats['late_days'] ?? 0; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="viewStudentAttendance(<?php echo $studentData['id']; ?>, '<?php echo htmlspecialchars($studentData['full_name']); ?>')" 
                                                class="text-primary hover:text-opacity-80 transition duration-200">
                                            View Attendance
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

   
    <div id="studentAttendanceModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-text">Student Attendance History</h3>
                    <button onclick="hideStudentAttendanceModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div id="studentAttendanceContent" class="max-h-96 overflow-y-auto">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewStudentAttendance(studentId, studentName) {
            document.getElementById('studentAttendanceModal').classList.remove('hidden');
            document.querySelector('#studentAttendanceModal h3').textContent = `${studentName} - Attendance History`;
            
         
            document.getElementById('studentAttendanceContent').innerHTML = '<div class="text-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary mx-auto"></div><p class="mt-2 text-gray-600">Loading...</p></div>';
            
            // Fetch attendance data
            fetch(`../handler/handleForms.php?action=get_student_attendance&student_id=${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayStudentAttendance(data.data);
                    } else {
                        document.getElementById('studentAttendanceContent').innerHTML = '<div class="text-center py-8 text-red-600">Error loading attendance data</div>';
                    }
                })
                .catch(error => {
                    document.getElementById('studentAttendanceContent').innerHTML = '<div class="text-center py-8 text-red-600">Error loading attendance data</div>';
                });
        }

        function displayStudentAttendance(attendanceData) {
            if (attendanceData.length === 0) {
                document.getElementById('studentAttendanceContent').innerHTML = '<div class="text-center py-8 text-gray-500">No attendance records found</div>';
                return;
            }

            let html = '<div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr>';
            html += '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>';
            html += '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>';
            html += '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>';
            html += '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late</th>';
            html += '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>';
            html += '<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>';
            html += '</tr></thead><tbody class="bg-white divide-y divide-gray-200">';

            attendanceData.forEach(record => {
                const statusClass = record.status === 'Present' ? 'bg-green-100 text-green-800' : 
                                  record.status === 'Absent' ? 'bg-red-100 text-red-800' : 
                                  'bg-yellow-100 text-yellow-800';
                
                html += `<tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${new Date(record.date).toLocaleDateString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${new Date('1970-01-01T' + record.time).toLocaleTimeString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium rounded-full ${statusClass}">${record.status}</span></td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium rounded-full ${record.is_late ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800'}">${record.is_late ? 'Yes' : 'No'}</span></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${record.course}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">${record.remarks || ''}</td>
                </tr>`;
            });

            html += '</tbody></table></div>';
            document.getElementById('studentAttendanceContent').innerHTML = html;
        }

        function hideStudentAttendanceModal() {
            document.getElementById('studentAttendanceModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('studentAttendanceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideStudentAttendanceModal();
            }
        });
    </script>
</body>
</html>
