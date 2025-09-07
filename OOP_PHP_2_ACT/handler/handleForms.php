<?php
require_once '../classes/user.php';
require_once '../classes/student.php';
require_once '../classes/attendance.php';

session_start();


class FormHandler {
    private $user;
    private $student;
    private $attendance;

    public function __construct() {
        $this->user = new User();
        $this->student = new Student();
        $this->attendance = new Attendance();
    }

    /**
     * Handle user registration
     */
    public function handleRegistration() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'student';

        // Validation
        if (empty($full_name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }

        if ($password !== $confirm_password) {
            return ['success' => false, 'message' => 'Passwords do not match'];
        }

        if ($this->user->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        // Handle student registration
        if ($role === 'student') {
            $student_id = trim($_POST['student_id'] ?? '');
            $course = trim($_POST['course'] ?? '');
            $year_level = trim($_POST['year_level'] ?? '');

            if (empty($student_id) || empty($course) || empty($year_level)) {
                return ['success' => false, 'message' => 'Student ID, course, and year level are required'];
            }

            if ($this->student->studentIdExists($student_id)) {
                return ['success' => false, 'message' => 'Student ID already exists'];
            }

            if ($this->student->registerStudent($full_name, $email, $password, $student_id, $course, $year_level)) {
                return ['success' => true, 'message' => 'Student registered successfully'];
            }
        } else {
            // Handle admin registration
            if ($this->user->register($full_name, $email, $password, 'admin')) {
                return ['success' => true, 'message' => 'Admin registered successfully'];
            }
        }

        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }

    /**
     * Handle user login
     */
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password are required'];
        }

        if ($this->user->login($email, $password)) {
            $this->user->startSession();
            
            // If student, get additional student info
            if ($this->user->getRole() === 'student') {
                $this->student->getStudentByUserId($this->user->getId());
                $_SESSION['student_id'] = $this->student->getStudentId();
                $_SESSION['course'] = $this->student->getCourse();
                $_SESSION['year_level'] = $this->student->getYearLevel();
            }

            $redirect_url = $this->user->getRole() === 'admin' ? '../admin/dashboard.php' : '../student/dashboard.php';
            return ['success' => true, 'message' => 'Login successful', 'redirect' => $redirect_url];
        }

        return ['success' => false, 'message' => 'Invalid email or password'];
    }

    /**
     * Handle logout
     */
    public function handleLogout() {
        User::logout();
    }

    /**
     * Handle profile update
     */
    public function handleProfileUpdate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Invalid request method'];
        }

        if (!User::isLoggedIn()) {
            return ['success' => false, 'message' => 'Not logged in'];
        }

        $user_id = $_SESSION['user_id'];
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($full_name) || empty($email)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        // Check if email is already taken by another user
        $existing_user = new User();
        if ($existing_user->emailExists($email)) {
            $existing_user->getUserById($user_id);
            if ($existing_user->getEmail() !== $email) {
                return ['success' => false, 'message' => 'Email already exists'];
            }
        }

        if ($_SESSION['user_role'] === 'student') {
            $student_id = trim($_POST['student_id'] ?? '');
            $course = trim($_POST['course'] ?? '');
            $year_level = trim($_POST['year_level'] ?? '');

            if (empty($student_id) || empty($course) || empty($year_level)) {
                return ['success' => false, 'message' => 'Student ID, course, and year level are required'];
            }

            // Check if student ID is already taken by another student
            if ($this->student->studentIdExists($student_id)) {
                $current_student = new Student();
                $current_student->getStudentByUserId($user_id);
                if ($current_student->getStudentId() !== $student_id) {
                    return ['success' => false, 'message' => 'Student ID already exists'];
                }
            }

            if ($this->student->updateStudentProfile($user_id, $full_name, $email, $student_id, $course, $year_level)) {
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_email'] = $email;
                $_SESSION['student_id'] = $student_id;
                $_SESSION['course'] = $course;
                $_SESSION['year_level'] = $year_level;
                return ['success' => true, 'message' => 'Profile updated successfully'];
            }
        } else {
            if ($this->user->updateProfile($user_id, $full_name, $email)) {
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_email'] = $email;
                return ['success' => true, 'message' => 'Profile updated successfully'];
            }
        }

        return ['success' => false, 'message' => 'Profile update failed. Please try again.'];
    }

    /**
     * Handle marking attendance (Student)
     */
    public function handleMarkAttendance() {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'student') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        // Get student information
        $this->student->getStudentByUserId($_SESSION['user_id']);
        
        if (!$this->student->getId()) {
            return ['success' => false, 'message' => 'Student not found'];
        }

        // Mark attendance
        $result = $this->attendance->markAttendance(
            $this->student->getId(),
            $this->student->getCourse(),
            $this->student->getYearLevel(),
            'Present'
        );

        if ($result) {
            return ['success' => true, 'message' => 'Attendance marked successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to mark attendance. You may have already marked attendance today.'];
        }
    }

    /**
     * Handle getting attendance history (Student)
     */
    public function handleGetAttendanceHistory() {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'student') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        // Get student information
        $this->student->getStudentByUserId($_SESSION['user_id']);
        
        if (!$this->student->getId()) {
            return ['success' => false, 'message' => 'Student not found'];
        }

        $history = $this->attendance->getStudentAttendanceHistory($this->student->getId());
        return ['success' => true, 'data' => $history];
    }

    /**
     * Handle getting attendance statistics (Student)
     */
    public function handleGetAttendanceStats() {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'student') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        // Get student information
        $this->student->getStudentByUserId($_SESSION['user_id']);
        
        if (!$this->student->getId()) {
            return ['success' => false, 'message' => 'Student not found'];
        }

        $stats = $this->attendance->getStudentAttendanceStats($this->student->getId());
        return ['success' => true, 'data' => $stats];
    }

    /**
     * Handle getting student attendance (Admin)
     */
    public function handleGetStudentAttendance($student_id) {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $history = $this->attendance->getStudentAttendanceHistory($student_id);
        return ['success' => true, 'data' => $history];
    }

    /**
     * Handle getting attendance by course and year level (Admin)
     */
    public function handleGetAttendanceByCourseAndYear($course, $year_level, $date = null) {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $attendance = $this->attendance->getAttendanceByCourseAndYear($course, $year_level, $date);
        return ['success' => true, 'data' => $attendance];
    }

    /**
     * Handle getting attendance statistics by course and year level (Admin)
     */
    public function handleGetAttendanceStatsByCourseAndYear($course, $year_level) {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $stats = $this->attendance->getAttendanceStatsByCourseAndYear($course, $year_level);
        return ['success' => true, 'data' => $stats];
    }

    /**
     * Handle updating attendance record (Admin)
     */
    public function handleUpdateAttendance($id, $status, $remarks = '') {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $result = $this->attendance->updateAttendance($id, $status, $remarks);
        if ($result) {
            return ['success' => true, 'message' => 'Attendance updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update attendance'];
        }
    }

    /**
     * Handle deleting attendance record (Admin)
     */
    public function handleDeleteAttendance($id) {
        if (!User::isLoggedIn() || $_SESSION['user_role'] !== 'admin') {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }

        $result = $this->attendance->deleteAttendance($id);
        if ($result) {
            return ['success' => true, 'message' => 'Attendance record deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete attendance record'];
        }
    }
}

// Handle form submissions and AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $handler = new FormHandler();
    $response = [];

    // Check if it's a JSON request (AJAX) or form submission
    $input = json_decode(file_get_contents('php://input'), true);
    
    if ($input !== null) {
        // Handle AJAX requests
        if (isset($input['action'])) {
            switch ($input['action']) {
                case 'mark_attendance':
                    $response = $handler->handleMarkAttendance();
                    break;
                case 'get_attendance_history':
                    $response = $handler->handleGetAttendanceHistory();
                    break;
                case 'get_attendance_stats':
                    $response = $handler->handleGetAttendanceStats();
                    break;
                case 'get_student_attendance':
                    if (isset($input['student_id'])) {
                        $response = $handler->handleGetStudentAttendance($input['student_id']);
                    } else {
                        $response = ['success' => false, 'message' => 'Student ID required'];
                    }
                    break;
                case 'get_attendance_by_course_year':
                    if (isset($input['course']) && isset($input['year_level'])) {
                        $date = $input['date'] ?? null;
                        $response = $handler->handleGetAttendanceByCourseAndYear($input['course'], $input['year_level'], $date);
                    } else {
                        $response = ['success' => false, 'message' => 'Course and year level required'];
                    }
                    break;
                case 'get_attendance_stats_by_course_year':
                    if (isset($input['course']) && isset($input['year_level'])) {
                        $response = $handler->handleGetAttendanceStatsByCourseAndYear($input['course'], $input['year_level']);
                    } else {
                        $response = ['success' => false, 'message' => 'Course and year level required'];
                    }
                    break;
                case 'update_attendance':
                    if (isset($input['id']) && isset($input['status'])) {
                        $remarks = $input['remarks'] ?? '';
                        $response = $handler->handleUpdateAttendance($input['id'], $input['status'], $remarks);
                    } else {
                        $response = ['success' => false, 'message' => 'ID and status required'];
                    }
                    break;
                case 'delete_attendance':
                    if (isset($input['id'])) {
                        $response = $handler->handleDeleteAttendance($input['id']);
                    } else {
                        $response = ['success' => false, 'message' => 'ID required'];
                    }
                    break;
                default:
                    $response = ['success' => false, 'message' => 'Invalid action'];
            }
        } else {
            $response = ['success' => false, 'message' => 'No action specified'];
        }
    } else {
        // Handle regular form submissions
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'register':
                    $response = $handler->handleRegistration();
                    break;
                case 'login':
                    $response = $handler->handleLogin();
                    break;
                case 'logout':
                    $handler->handleLogout();
                    break;
                case 'update_profile':
                    $response = $handler->handleProfileUpdate();
                    break;
                default:
                    $response = ['success' => false, 'message' => 'Invalid action'];
            }
        } else {
            $response = ['success' => false, 'message' => 'No action specified'];
        }
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Handle GET requests for admin operations
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $handler = new FormHandler();
    $response = [];

    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'get_student_attendance':
                if (isset($_GET['student_id'])) {
                    $response = $handler->handleGetStudentAttendance($_GET['student_id']);
                } else {
                    $response = ['success' => false, 'message' => 'Student ID required'];
                }
                break;
            case 'get_attendance_by_course_year':
                if (isset($_GET['course']) && isset($_GET['year_level'])) {
                    $date = $_GET['date'] ?? null;
                    $response = $handler->handleGetAttendanceByCourseAndYear($_GET['course'], $_GET['year_level'], $date);
                } else {
                    $response = ['success' => false, 'message' => 'Course and year level required'];
                }
                break;
            case 'get_attendance_stats':
                if (isset($_GET['course']) && isset($_GET['year_level'])) {
                    $response = $handler->handleGetAttendanceStatsByCourseAndYear($_GET['course'], $_GET['year_level']);
                } else {
                    $response = ['success' => false, 'message' => 'Course and year level required'];
                }
                break;
            default:
                $response = ['success' => false, 'message' => 'Invalid action'];
        }
    } else {
        $response = ['success' => false, 'message' => 'No action specified'];
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>
