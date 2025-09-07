<?php
require_once '../classes/student_course.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$course = new Course();


$allCourses = $course->getAllCourses();


$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_course') {
        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $year_levels = trim($_POST['year_levels'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($code) || empty($name) || empty($year_levels)) {
            $message = 'Code, name, and year levels are required';
            $messageType = 'error';
        } elseif ($course->courseCodeExists($code)) {
            $message = 'Course code already exists';
            $messageType = 'error';
        } else {
            if ($course->addCourse($code, $name, $year_levels, $description)) {
                $message = 'Course added successfully';
                $messageType = 'success';
                $allCourses = $course->getAllCourses(); // Refresh the list
            } else {
                $message = 'Failed to add course';
                $messageType = 'error';
            }
        }
    } elseif ($action === 'edit_course') {
        $id = $_POST['course_id'] ?? '';
        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $year_levels = trim($_POST['year_levels'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($id) || empty($code) || empty($name) || empty($year_levels)) {
            $message = 'All fields are required';
            $messageType = 'error';
        } elseif ($course->courseCodeExists($code, $id)) {
            $message = 'Course code already exists';
            $messageType = 'error';
        } else {
            if ($course->updateCourse($id, $code, $name, $year_levels, $description)) {
                $message = 'Course updated successfully';
                $messageType = 'success';
                $allCourses = $course->getAllCourses(); // Refresh the list
            } else {
                $message = 'Failed to update course';
                $messageType = 'error';
            }
        }
    } elseif ($action === 'delete_course') {
        $id = $_POST['course_id'] ?? '';
        
        if (empty($id)) {
            $message = 'Course ID is required';
            $messageType = 'error';
        } else {
            if ($course->deleteCourse($id)) {
                $message = 'Course deleted successfully';
                $messageType = 'success';
                $allCourses = $course->getAllCourses(); // Refresh the list
            } else {
                $message = 'Failed to delete course';
                $messageType = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management - Attendance System</title>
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
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-text mb-2">Course Management</h1>
            <p class="text-gray-600">Add, edit, and manage courses/programs in the system</p>
        </div>

        <!-- Message Display -->
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-md <?php echo $messageType === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Add Course Form -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-text mb-4">Add New Course</h3>
            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="action" value="add_course">
                
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                    <input type="text" id="code" name="code" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="CS101">
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                    <input type="text" id="name" name="name" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Introduction to Computer Science">
                </div>

                <div>
                    <label for="year_levels" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                    <select id="year_levels" name="year_levels" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">Select Year Level</option>
                        <option value="1st Year">1st Year</option>
                        <option value="2nd Year">2nd Year</option>
                        <option value="3rd Year">3rd Year</option>
                        <option value="4th Year">4th Year</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                        Add Course
                    </button>
                </div>
            </form>
            
            <div class="mt-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                <textarea id="description" name="description" rows="2" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                          placeholder="Course description..."></textarea>
            </div>
        </div>

        <!-- Courses List -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-text">Existing Courses</h3>
                <p class="text-sm text-gray-600">Showing <?php echo count($allCourses); ?> course(s)</p>
            </div>

            <?php if (empty($allCourses)): ?>
                <div class="p-8 text-center text-gray-500">
                    <p>No courses found</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year Level</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Added</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($allCourses as $courseData): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($courseData['code']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($courseData['name']); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo htmlspecialchars($courseData['year_levels']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <?php echo htmlspecialchars($courseData['description'] ?? ''); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?php echo date('M d, Y', strtotime($courseData['date_added'])); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editCourse(<?php echo htmlspecialchars(json_encode($courseData)); ?>)" 
                                                class="text-primary hover:text-opacity-80 transition duration-200 mr-3">
                                            Edit
                                        </button>
                                        <button onclick="deleteCourse(<?php echo $courseData['id']; ?>)" 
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
    </div>

    <!-- Edit Course Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-text mb-4">Edit Course</h3>
                <form id="editForm" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="edit_course">
                    <input type="hidden" id="edit_course_id" name="course_id">
                    
                    <div>
                        <label for="edit_code" class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                        <input type="text" id="edit_code" name="code" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                        <input type="text" id="edit_name" name="name" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div>
                        <label for="edit_year_levels" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                        <select id="edit_year_levels" name="year_levels" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Select Year Level</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="edit_description" name="description" rows="2" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="hideEditModal()" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition duration-200">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-primary text-white rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                            Update Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-text mb-4">Delete Course</h3>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this course? This action cannot be undone.</p>
                <form id="deleteForm" method="POST" class="flex justify-end space-x-3">
                    <input type="hidden" name="action" value="delete_course">
                    <input type="hidden" id="delete_course_id" name="course_id">
                    
                    <button type="button" onclick="hideDeleteModal()" 
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition duration-200">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200 font-medium">
                        Delete Course
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editCourse(courseData) {
            document.getElementById('edit_course_id').value = courseData.id;
            document.getElementById('edit_code').value = courseData.code;
            document.getElementById('edit_name').value = courseData.name;
            document.getElementById('edit_year_levels').value = courseData.year_levels;
            document.getElementById('edit_description').value = courseData.description || '';
            document.getElementById('editModal').classList.remove('hidden');
        }

        function hideEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function deleteCourse(courseId) {
            document.getElementById('delete_course_id').value = courseId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function hideDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideEditModal();
            }
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideDeleteModal();
            }
        });
    </script>
</body>
</html>
