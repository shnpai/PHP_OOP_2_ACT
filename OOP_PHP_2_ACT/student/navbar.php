<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit();
}
?>
<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
          
            <div class="flex items-center">
                <a href="dashboard.php" class="text-xl font-bold text-text">COMSCI - Attendance System</a>
            </div>

        
            <div class="hidden md:flex items-center space-x-8">
                <a href="dashboard.php" class="text-gray-700 hover:text-primary transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'text-primary font-medium' : ''; ?>">
                    Dashboard
                </a>
                <a href="profile.php" class="text-gray-700 hover:text-primary transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'text-primary font-medium' : ''; ?>">
                    Profile
                </a>
                <a href="view_attendance.php" class="text-gray-700 hover:text-primary transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'view_attendance.php' ? 'text-primary font-medium' : ''; ?>">
                    Attendance History
                </a>
            </div>

       
            <div class="flex items-center space-x-4">
                <div class="hidden md:block">
                    <span class="text-sm text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
                <div class="relative">
                    <button id="userMenuButton" class="flex items-center text-gray-700 hover:text-primary transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                   
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-secondary">Profile Settings</a>
                        <form method="POST" action="../handler/handleForms.php" class="block">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-secondary">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            
            <div class="md:hidden">
                <button id="mobileMenuButton" class="text-gray-700 hover:text-primary transition duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

     
        <div id="mobileMenu" class="hidden md:hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="dashboard.php" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-primary transition duration-200">Dashboard</a>
                <a href="profile.php" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-primary transition duration-200">Profile</a>
                <a href="view_attendance.php" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-primary transition duration-200">Attendance History</a>
                <div class="border-t border-gray-200 pt-4">
                    <div class="px-3 py-2 text-sm text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                    <a href="profile.php" class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-primary transition duration-200">Profile Settings</a>
                    <form method="POST" action="../handler/handleForms.php">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="w-full text-left px-3 py-2 text-base font-medium text-gray-700 hover:text-primary transition duration-200">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    
    document.getElementById('userMenuButton').addEventListener('click', function() {
        const menu = document.getElementById('userMenu');
        menu.classList.toggle('hidden');
    });

    
    document.addEventListener('click', function(event) {
        const button = document.getElementById('userMenuButton');
        const menu = document.getElementById('userMenu');
        
        if (!button.contains(event.target) && !menu.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

 
    document.getElementById('mobileMenuButton').addEventListener('click', function() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    });
</script>
