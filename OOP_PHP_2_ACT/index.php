<?php
session_start();


if (isset($_SESSION['user_id'])) {
    $redirect_url = $_SESSION['user_role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php';
    header("Location: $redirect_url");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Login</title>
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
<body class="bg-background min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-text mb-2">COMSCI - Attendance System</h1>
                <p class="text-gray-600">Sign in to your account</p>
            </div>

            <!-- Login Form -->
            <form id="loginForm" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <button type="submit" 
                        class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-opacity-90 transition duration-200 font-medium">
                    Sign In
                </button>
            </form>

        
            <div class="mt-6 text-center">
                <p class="text-gray-600">Don't have an account?</p>
                <div class="mt-2 space-x-4">
                    <a href="register.php" class="text-primary hover:text-opacity-80 font-medium">Register as Student</a>
                    <span class="text-gray-400">|</span>
                    <a href="admin/register.php" class="text-primary hover:text-opacity-80 font-medium">Register as Admin</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'login');
            
            try {
                const response = await fetch('handler/handleForms.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.href = result.redirect;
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
