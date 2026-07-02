<?php
require_once dirname(__DIR__) . '/core/Model.php';

class Course extends Model {
    
    /**
     * Get courses with filter and search options
     */
    public function getCatalog($search = '', $category = '', $difficulty = '') {
        $sql = "SELECT c.*, u.name as teacher_name, 
                (SELECT COUNT(*) FROM lessons WHERE course_id = c.id) as total_lessons
                FROM courses c 
                JOIN users u ON c.teacher_id = u.id 
                WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (c.title LIKE :search OR c.description LIKE :search)";
            $params['search'] = '%' . $search . '%';
        }
        if (!empty($category)) {
            $sql .= " AND c.category = :category";
            $params['category'] = $category;
        }
        if (!empty($difficulty)) {
            $sql .= " AND c.difficulty = :difficulty";
            $params['difficulty'] = $difficulty;
        }

        $sql .= " ORDER BY c.id DESC";
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Find a course by ID
     */
    public function findById($id) {
        $stmt = $this->query(
            "SELECT c.*, u.name as teacher_name, u.bio as teacher_bio, u.profile_pic as teacher_pic 
             FROM courses c 
             JOIN users u ON c.teacher_id = u.id 
             WHERE c.id = :id", 
            ['id' => $id]
        );
        return $stmt->fetch();
    }

    /**
     * Get all courses managed by a specific teacher
     */
    public function getCoursesByTeacher($teacherId) {
        return $this->query(
            "SELECT c.*, 
             (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count,
             (SELECT COUNT(*) FROM lessons WHERE course_id = c.id) as total_lessons
             FROM courses c 
             WHERE c.teacher_id = :teacher_id 
             ORDER BY c.id DESC",
            ['teacher_id' => $teacherId]
        )->fetchAll();
    }

    /**
     * Create a new course
     */
    public function create($teacherId, $title, $description, $category, $difficulty, $thumbnail) {
        $this->query(
            "INSERT INTO courses (teacher_id, title, description, category, difficulty, thumbnail) 
             VALUES (:teacher_id, :title, :description, :category, :difficulty, :thumbnail)",
            [
                'teacher_id' => $teacherId,
                'title' => $title,
                'description' => $description,
                'category' => $category,
                'difficulty' => $difficulty,
                'thumbnail' => $thumbnail
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Update an existing course
     */
    public function update($id, $title, $description, $category, $difficulty, $thumbnail = null) {
        if ($thumbnail) {
            $this->query(
                "UPDATE courses SET title = :title, description = :description, category = :category, 
                 difficulty = :difficulty, thumbnail = :thumbnail WHERE id = :id",
                [
                    'title' => $title,
                    'description' => $description,
                    'category' => $category,
                    'difficulty' => $difficulty,
                    'thumbnail' => $thumbnail,
                    'id' => $id
                ]
            );
        } else {
            $this->query(
                "UPDATE courses SET title = :title, description = :description, category = :category, 
                 difficulty = :difficulty WHERE id = :id",
                [
                    'title' => $title,
                    'description' => $description,
                    'category' => $category,
                    'difficulty' => $difficulty,
                    'id' => $id
                ]
            );
        }
    }

    /**
     * Delete course
     */
    public function delete($id) {
        $this->query("DELETE FROM courses WHERE id = :id", ['id' => $id]);
    }

    /**
     * Get enrollments for a specific student
     */
    public function getStudentEnrollments($studentId) {
        return $this->query(
            "SELECT e.*, c.title, c.category, c.thumbnail, u.name as teacher_name 
             FROM enrollments e 
             JOIN courses c ON e.course_id = c.id 
             JOIN users u ON c.teacher_id = u.id 
             WHERE e.student_id = :student_id 
             ORDER BY e.enrolled_at DESC",
            ['student_id' => $studentId]
        )->fetchAll();
    }

    /**
     * Check if student is enrolled in a course
     */
    public function isEnrolled($studentId, $courseId) {
        $stmt = $this->query(
            "SELECT 1 FROM enrollments WHERE student_id = :student_id AND course_id = :course_id",
            ['student_id' => $studentId, 'course_id' => $courseId]
        );
        return (bool)$stmt->fetch();
    }

    /**
     * Get details of enrollment
     */
    public function getEnrollment($studentId, $courseId) {
        return $this->query(
            "SELECT * FROM enrollments WHERE student_id = :student_id AND course_id = :course_id",
            ['student_id' => $studentId, 'course_id' => $courseId]
        )->fetch();
    }

    /**
     * Enroll student in a course
     */
    public function enroll($studentId, $courseId) {
        $this->query(
            "INSERT IGNORE INTO enrollments (student_id, course_id, progress_percent) VALUES (:student_id, :course_id, 0)",
            ['student_id' => $studentId, 'course_id' => $courseId]
        );
    }

    /**
     * Update enrollment progress percentage
     */
    public function updateProgress($studentId, $courseId) {
        // Total lessons count
        $stmt = $this->query("SELECT COUNT(*) as total FROM lessons WHERE course_id = :course_id", ['course_id' => $courseId]);
        $totalLessons = $stmt->fetch()['total'] ?? 0;

        if ($totalLessons == 0) {
            $progressPercent = 100;
        } else {
            // Completed lessons count
            $stmt = $this->query(
                "SELECT COUNT(DISTINCT lp.lesson_id) as completed 
                 FROM lesson_progress lp 
                 JOIN lessons l ON lp.lesson_id = l.id 
                 WHERE lp.student_id = :student_id AND l.course_id = :course_id",
                ['student_id' => $studentId, 'course_id' => $courseId]
            );
            $completedLessons = $stmt->fetch()['completed'] ?? 0;
            $progressPercent = min(100, round(($completedLessons / $totalLessons) * 100));
        }

        $completedAt = ($progressPercent == 100) ? date('Y-m-d H:i:s') : null;

        $this->query(
            "UPDATE enrollments SET progress_percent = :progress, completed_at = :completed_at 
             WHERE student_id = :student_id AND course_id = :course_id",
            [
                'progress' => $progressPercent,
                'completed_at' => $completedAt,
                'student_id' => $studentId,
                'course_id' => $courseId
            ]
        );

        return $progressPercent;
    }

    /**
     * Get distinct categories
     */
    public function getCategories() {
        return $this->query("SELECT DISTINCT category FROM courses WHERE category IS NOT NULL AND category != ''")->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Count courses
     */
    public function countAll() {
        return $this->query("SELECT COUNT(*) as count FROM courses")->fetch()['count'] ?? 0;
    }

    /**
     * Count enrollments
     */
    public function countEnrollments() {
        return $this->query("SELECT COUNT(*) as count FROM enrollments")->fetch()['count'] ?? 0;
    }
}
?>
