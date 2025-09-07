<?php
require_once '../classes/student.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit();
}

$student = new Student();
$student->getStudentByUserId($_SESSION['user_id']);

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Form submission is handled by JavaScript AJAX
    // No server-side processing needed here
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Attendance System</title>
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

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-text mb-2">Profile Settings</h1>
            <p class="text-gray-600">Update your personal information and account details</p>
        </div>

        <!-- Profile Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form id="profileForm" class="space-y-6">
                <input type="hidden" name="action" value="update_profile">
                
                <!-- Personal Information -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-text mb-4">Personal Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($student->getFullName()); ?>" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($student->getEmail()); ?>" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Student Information -->
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-text mb-4">Student Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                            <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($student->getStudentId()); ?>" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>

                        <div>
                            <label for="course" class="block text-sm font-medium text-gray-700 mb-2">Course/Program</label>
                            <select id="course" name="course" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Select Course</option>
                                <option value="Computer Science" <?php echo $student->getCourse() === 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                                <option value="Information Technology" <?php echo $student->getCourse() === 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                                <option value="Software Engineering" <?php echo $student->getCourse() === 'Software Engineering' ? 'selected' : ''; ?>>Software Engineering</option>
                                <option value="Data Science" <?php echo $student->getCourse() === 'Data Science' ? 'selected' : ''; ?>>Data Science</option>
                                <option value="Cybersecurity" <?php echo $student->getCourse() === 'Cybersecurity' ? 'selected' : ''; ?>>Cybersecurity</option>
                            </select>
                        </div>

                        <div>
                            <label for="year_level" class="block text-sm font-medium text-gray-700 mb-2">Year Level</label>
                            <select id="year_level" name="year_level" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Select Year Level</option>
                                <option value="1st Year" <?php echo $student->getYearLevel() === '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                                <option value="2nd Year" <?php echo $student->getYearLevel() === '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                                <option value="3rd Year" <?php echo $student->getYearLevel() === '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                                <option value="4th Year" <?php echo $student->getYearLevel() === '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="pb-6">
                    <h3 class="text-lg font-semibold text-text mb-4">Account Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">User Role</label>
                            <div class="px-3 py-2 bg-gray-100 rounded-md text-gray-600">
                                <?php echo ucfirst($student->getRole()); ?>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
                            <div class="px-3 py-2 bg-gray-100 rounded-md text-gray-600">
                                <?php echo date('M d, Y', strtotime($student->getDateAdded())); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="dashboard.php" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-primary text-white rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('../handler/handleForms.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    // Update session data if needed
                    location.reload();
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
