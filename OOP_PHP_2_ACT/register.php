<?php
session_start();


if (isset($_SESSION['user_id'])) {
    $redirect_url = $_SESSION['user_role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php';
    header("Location: $redirect_url");
    exit();
}


require_once 'classes/student_course.php';
$course = new Course();
$allCourses = $course->getAllCourses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Student Registration</title>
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
<body class="bg-background min-h-screen flex items-center justify-center py-8">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-text mb-2">Student Registration</h1>
                <p class="text-gray-600">Create your student account</p>
            </div>

         
            <form id="registerForm" class="space-y-6">
                <input type="hidden" name="role" value="student">
                
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                    <input type="text" id="student_id" name="student_id" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                    <select id="course" name="course" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">Select Course</option>
                        <?php foreach ($allCourses as $courseData): ?>
                            <option value="<?php echo htmlspecialchars($courseData['name']); ?>">
                                <?php echo htmlspecialchars($courseData['code'] . ' - ' . $courseData['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                    <select id="year_level" name="year_level" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        <option value="">Select Year Level</option>
                        <option value="1st Year">1st Year</option>
                        <option value="2nd Year">2nd Year</option>
                        <option value="3rd Year">3rd Year</option>
                        <option value="4th Year">4th Year</option>
                    </select>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <button type="submit" 
                        class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                    Register as Student
                </button>
            </form>

            
            <div class="mt-6 text-center">
                <a href="index.php" class="text-primary hover:text-opacity-80 font-medium">Back to Login</a>
            </div>
        </div>
    </div>

    <script>
       
        const courses = <?php echo json_encode($allCourses); ?>;
        
       
        document.getElementById('course').addEventListener('change', function() {
            const selectedCourseName = this.value;
            const yearLevelSelect = document.getElementById('year_level');
            
            // Clear existing options except the first one
            yearLevelSelect.innerHTML = '<option value="">Select Year Level</option>';
            
            if (selectedCourseName) {
                // Find the selected course data
                const selectedCourse = courses.find(course => course.name === selectedCourseName);
                
                if (selectedCourse) {
                    // Add the year level option for this course
                    const option = document.createElement('option');
                    option.value = selectedCourse.year_levels;
                    option.textContent = selectedCourse.year_levels;
                    yearLevelSelect.appendChild(option);
                }
            } else {
                // If no course selected, show all year levels
                const allYearLevels = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
                allYearLevels.forEach(year => {
                    const option = document.createElement('option');
                    option.value = year;
                    option.textContent = year;
                    yearLevelSelect.appendChild(option);
                });
            }
        });
        
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'register');
            
            try {
                const response = await fetch('handler/handleForms.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    window.location.href = 'index.php';
                } else {
                    alert(result.message);
                }
            } catch (error) {
                alert('An error occurred. Please try again.');
            }
        });
    </script>
</body>
</html>
