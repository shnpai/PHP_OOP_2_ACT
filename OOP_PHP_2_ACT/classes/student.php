<?php
require_once 'user.php';


class Student extends User {
    private $student_id;
    private $course;
    private $year_level;

    // Getters
    public function getStudentId() { return $this->student_id; }
    public function getCourse() { return $this->course; }
    public function getYearLevel() { return $this->year_level; }

    // Setters
    public function setStudentId($student_id) { $this->student_id = $student_id; }
    public function setCourse($course) { $this->course = $course; }
    public function setYearLevel($year_level) { $this->year_level = $year_level; }

  
    public function registerStudent($full_name, $email, $password, $student_id, $course, $year_level) {
        try {
            // First register as user
            if ($this->register($full_name, $email, $password, 'student')) {
                // Then add student-specific information
                $sql = "INSERT INTO students (user_id, full_name, student_id, course, year_level) VALUES (?, ?, ?, ?, ?)";
                $stmt = $this->db->prepare($sql);
                $result = $stmt->execute([$this->id, $full_name, $student_id, $course, $year_level]);
                
                if ($result) {
                    $this->student_id = $student_id;
                    $this->course = $course;
                    $this->year_level = $year_level;
                    return true;
                }
            }
            return false;
        } catch (PDOException $e) {
            error_log("Student registration error: " . $e->getMessage());
            return false;
        }
    }

  
    public function getStudentByUserId($user_id) {
        try {
            $sql = "SELECT s.*, u.email, u.role FROM students s 
                    JOIN users u ON s.user_id = u.id 
                    WHERE s.user_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            $student = $stmt->fetch();

        if ($student) {
            $this->id = $student['id']; // Use the students table ID, not user_id
            $this->full_name = $student['full_name'];
            $this->email = $student['email'];
            $this->role = $student['role'];
            $this->student_id = $student['student_id'];
            $this->course = $student['course'];
            $this->year_level = $student['year_level'];
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Get student error: " . $e->getMessage());
        return false;
    }
}

    
    public function getStudentByStudentId($student_id) {
        try {
            $sql = "SELECT s.*, u.email, u.role FROM students s 
                    JOIN users u ON s.user_id = u.id 
                    WHERE s.student_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$student_id]);
            $student = $stmt->fetch();

        if ($student) {
            $this->id = $student['id']; // Use the students table ID, not user_id
            $this->full_name = $student['full_name'];
            $this->email = $student['email'];
            $this->role = $student['role'];
            $this->student_id = $student['student_id'];
            $this->course = $student['course'];
            $this->year_level = $student['year_level'];
            return true;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Get student by student ID error: " . $e->getMessage());
        return false;
    }
}

    
    public function studentIdExists($student_id) {
        try {
            $sql = "SELECT COUNT(*) FROM students WHERE student_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$student_id]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Student ID check error: " . $e->getMessage());
            return false;
        }
    }

   
    public function updateStudentProfile($user_id, $full_name, $email, $student_id, $course, $year_level) {
        try {
            $this->db->getConnection()->beginTransaction();
            
            // Update user table
            $sql1 = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
            $stmt1 = $this->db->prepare($sql1);
            $stmt1->execute([$full_name, $email, $user_id]);
            
            // Update students table
            $sql2 = "UPDATE students SET full_name = ?, student_id = ?, course = ?, year_level = ? WHERE user_id = ?";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute([$full_name, $student_id, $course, $year_level, $user_id]);
            
            $this->db->getConnection()->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->getConnection()->rollBack();
            error_log("Update student profile error: " . $e->getMessage());
            return false;
        }
    }

    
    public function getAllStudents() {
        try {
            $sql = "SELECT s.*, u.email FROM students s 
                    JOIN users u ON s.user_id = u.id 
                    ORDER BY s.full_name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get all students error: " . $e->getMessage());
            return [];
        }
    }

    
    public function getStudentsByCourseAndYear($course, $year_level) {
        try {
            $sql = "SELECT s.*, u.email FROM students s 
                    JOIN users u ON s.user_id = u.id 
                    WHERE s.course = ? AND s.year_level = ?
                    ORDER BY s.full_name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$course, $year_level]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get students by course and year error: " . $e->getMessage());
            return [];
        }
    }

   
    public function deleteStudent($user_id) {
        try {
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$user_id]);
        } catch (PDOException $e) {
            error_log("Delete student error: " . $e->getMessage());
            return false;
        }
    }
}
?>
