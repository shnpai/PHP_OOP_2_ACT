<?php
require_once 'database.php';


class Course {
    private $db;
    private $id;
    private $code;
    private $name;
    private $year_levels;
    private $description;
    private $date_added;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getCode() { return $this->code; }
    public function getName() { return $this->name; }
    public function getYearLevels() { return $this->year_levels; }
    public function getDescription() { return $this->description; }
    public function getDateAdded() { return $this->date_added; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setCode($code) { $this->code = $code; }
    public function setName($name) { $this->name = $name; }
    public function setYearLevels($year_levels) { $this->year_levels = $year_levels; }
    public function setDescription($description) { $this->description = $description; }

  
    public function addCourse($code, $name, $year_levels, $description = '') {
        try {
            $sql = "INSERT INTO courses (code, name, year_levels, description) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([$code, $name, $year_levels, $description]);
            
            if ($result) {
                $this->id = $this->db->lastInsertId();
                $this->code = $code;
                $this->name = $name;
                $this->year_levels = $year_levels;
                $this->description = $description;
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Add course error: " . $e->getMessage());
            return false;
        }
    }

   
    public function updateCourse($id, $code, $name, $year_levels, $description = '') {
        try {
            $sql = "UPDATE courses SET code = ?, name = ?, year_levels = ?, description = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$code, $name, $year_levels, $description, $id]);
        } catch (PDOException $e) {
            error_log("Update course error: " . $e->getMessage());
            return false;
        }
    }

    
    public function deleteCourse($id) {
        try {
            $sql = "DELETE FROM courses WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Delete course error: " . $e->getMessage());
            return false;
        }
    }

    
    public function getCourseById($id) {
        try {
            $sql = "SELECT * FROM courses WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $course = $stmt->fetch();

            if ($course) {
                $this->id = $course['id'];
                $this->code = $course['code'];
                $this->name = $course['name'];
                $this->year_levels = $course['year_levels'];
                $this->description = $course['description'];
                $this->date_added = $course['date_added'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Get course by ID error: " . $e->getMessage());
            return false;
        }
    }

   
    public function getCourseByCode($code) {
        try {
            $sql = "SELECT * FROM courses WHERE code = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$code]);
            $course = $stmt->fetch();

            if ($course) {
                $this->id = $course['id'];
                $this->code = $course['code'];
                $this->name = $course['name'];
                $this->year_levels = $course['year_levels'];
                $this->description = $course['description'];
                $this->date_added = $course['date_added'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Get course by code error: " . $e->getMessage());
            return false;
        }
    }

   
    public function getAllCourses() {
        try {
            $sql = "SELECT * FROM courses ORDER BY code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get all courses error: " . $e->getMessage());
            return [];
        }
    }

  
    public function getCoursesByYearLevel($year_level) {
        try {
            $sql = "SELECT * FROM courses WHERE year_levels = ? ORDER BY code";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$year_level]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Get courses by year level error: " . $e->getMessage());
            return [];
        }
    }

    
    public function courseCodeExists($code, $exclude_id = null) {
        try {
            $sql = "SELECT COUNT(*) FROM courses WHERE code = ?";
            $params = [$code];
            
            if ($exclude_id) {
                $sql .= " AND id != ?";
                $params[] = $exclude_id;
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Course code check error: " . $e->getMessage());
            return false;
        }
    }

    public function getUniqueYearLevels() {
        try {
            $sql = "SELECT DISTINCT year_levels FROM courses ORDER BY year_levels";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Get unique year levels error: " . $e->getMessage());
            return [];
        }
    }

    
    public function getUniqueCourses() {
        try {
            $sql = "SELECT DISTINCT name FROM courses ORDER BY name";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Get unique courses error: " . $e->getMessage());
            return [];
        }
    }
}
?>
