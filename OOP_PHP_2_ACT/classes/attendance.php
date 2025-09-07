<?php
require_once 'database.php';

class Attendance {
    private $db;
    private $id;
    private $student_id;
    private $course;
    private $year_level;
    private $date;
    private $time;
    private $status;
    private $is_late;
    private $remarks;
    private $date_added;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getStudentId() { return $this->student_id; }
    public function getCourse() { return $this->course; }
    public function getYearLevel() { return $this->year_level; }
    public function getDate() { return $this->date; }
    public function getTime() { return $this->time; }
    public function getStatus() { return $this->status; }
    public function getIsLate() { return $this->is_late; }
    public function getRemarks() { return $this->remarks; }
    public function getDateAdded() { return $this->date_added; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setStudentId($student_id) { $this->student_id = $student_id; }
    public function setCourse($course) { $this->course = $course; }
    public function setYearLevel($year_level) { $this->year_level = $year_level; }
    public function setDate($date) { $this->date = $date; }
    public function setTime($time) { $this->time = $time; }
    public function setStatus($status) { $this->status = $status; }
    public function setIsLate($is_late) { $this->is_late = $is_late; }
    public function setRemarks($remarks) { $this->remarks = $remarks; }

   
    public function markAttendance($student_id, $course, $year_level, $status = 'Present', $remarks = '') {
        try {
            $current_time = date('H:i:s');
            $current_date = date('Y-m-d');
            
            // Check if attendance already exists for today
            if ($this->hasAttendanceToday($student_id, $current_date)) {
                return false; // Already marked attendance today
            }
            
            // Determine if student is late (assuming class starts at 8:00 AM)
            $is_late = $this->isLate($current_time);
            
            $sql = "INSERT INTO attendance (student_id, course, year_level, date, time, status, is_late, remarks) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([$student_id, $course, $year_level, $current_date, $current_time, $status, $is_late, $remarks]);
            
            if ($result) {
                $this->id = $this->db->lastInsertId();
                $this->student_id = $student_id;
                $this->course = $course;
                $this->year_level = $year_level;
                $this->date = $current_date;
                $this->time = $current_time;
                $this->status = $status;
                $this->is_late = $is_late;
                $this->remarks = $remarks;
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Mark attendance error: " . $e->getMessage());
            return false;
        }
    }

    
    public function hasAttendanceToday($student_id, $date) {
        try {
            $sql = "SELECT COUNT(*) FROM attendance WHERE student_id = ? AND date = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$student_id, $date]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Check attendance today error: " . $e->getMessage());
            return false;
        }
    }

    
    private function isLate($time) {
        $class_start_time = '08:00:00';
        return $time > $class_start_time;
    }

    
    public function getStudentAttendanceHistory($student_id) {
        try {
            $sql = "SELECT a.*, s.full_name, s.student_id as student_number 
                    FROM attendance a 
                    JOIN students s ON a.student_id = s.id 
                    WHERE a.student_id = ? 
                    ORDER BY a.date DESC, a.time DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$student_id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get student attendance history error: " . $e->getMessage());
            return [];
        }
    }

    
    public function getAttendanceByCourseAndYear($course, $year_level, $date = null) {
        try {
            $sql = "SELECT a.*, s.full_name, s.student_id as student_number 
                    FROM attendance a 
                    JOIN students s ON a.student_id = s.id 
                    WHERE a.course = ? AND a.year_level = ?";
            $params = [$course, $year_level];
            
            if ($date) {
                $sql .= " AND a.date = ?";
                $params[] = $date;
            }
            
            $sql .= " ORDER BY a.date DESC, s.full_name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get attendance by course and year error: " . $e->getMessage());
            return [];
        }
    }

   
    public function getStudentAttendanceStats($student_id) {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_days,
                        SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
                        SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
                        SUM(CASE WHEN status = 'Excused' THEN 1 ELSE 0 END) as excused_days,
                        SUM(CASE WHEN is_late = 1 THEN 1 ELSE 0 END) as late_days
                    FROM attendance 
                    WHERE student_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$student_id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get student attendance stats error: " . $e->getMessage());
            return [];
        }
    }

    
    
    public function getAttendanceStatsByCourseAndYear($course, $year_level) {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_records,
                        COUNT(DISTINCT student_id) as total_students,
                        SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_count,
                        SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
                        SUM(CASE WHEN status = 'Excused' THEN 1 ELSE 0 END) as excused_count,
                        SUM(CASE WHEN is_late = 1 THEN 1 ELSE 0 END) as late_count
                    FROM attendance 
                    WHERE course = ? AND year_level = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$course, $year_level]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Get attendance stats by course and year error: " . $e->getMessage());
            return [];
        }
    }

   
    public function updateAttendance($id, $status, $remarks = '') {
        try {
            $sql = "UPDATE attendance SET status = ?, remarks = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$status, $remarks, $id]);
        } catch (PDOException $e) {
            error_log("Update attendance error: " . $e->getMessage());
            return false;
        }
    }

   
    public function deleteAttendance($id) {
        try {
            $sql = "DELETE FROM attendance WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Delete attendance error: " . $e->getMessage());
            return false;
        }
    }

    
    public function getAttendanceByDateRange($start_date, $end_date, $course = null, $year_level = null) {
        try {
            $sql = "SELECT a.*, s.full_name, s.student_id as student_number 
                    FROM attendance a 
                    JOIN students s ON a.student_id = s.id 
                    WHERE a.date BETWEEN ? AND ?";
            $params = [$start_date, $end_date];
            
            if ($course) {
                $sql .= " AND a.course = ?";
                $params[] = $course;
            }
            
            if ($year_level) {
                $sql .= " AND a.year_level = ?";
                $params[] = $year_level;
            }
            
            $sql .= " ORDER BY a.date DESC, s.full_name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get attendance by date range error: " . $e->getMessage());
            return [];
        }
    }

   
    public function getTodaysAttendance($course = null, $year_level = null) {
        $today = date('Y-m-d');
        return $this->getAttendanceByDateRange($today, $today, $course, $year_level);
    }
}
?>
