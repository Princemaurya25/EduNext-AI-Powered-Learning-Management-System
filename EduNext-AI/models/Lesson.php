<?php
require_once dirname(__DIR__) . '/core/Model.php';

class Lesson extends Model {
    
    /**
     * Get all lessons of a course, sorted
     */
    public function getLessonsByCourse($courseId) {
        return $this->query(
            "SELECT * FROM lessons WHERE course_id = :course_id ORDER BY sort_order ASC, id ASC",
            ['course_id' => $courseId]
        )->fetchAll();
    }

    /**
     * Find a lesson by ID
     */
    public function findById($id) {
        return $this->query("SELECT * FROM lessons WHERE id = :id", ['id' => $id])->fetch();
    }

    /**
     * Create a new lesson
     */
    public function create($courseId, $title, $content, $videoUrl, $pdfPath, $sortOrder = 0) {
        $this->query(
            "INSERT INTO lessons (course_id, title, content, video_url, pdf_path, sort_order) 
             VALUES (:course_id, :title, :content, :video_url, :pdf_path, :sort_order)",
            [
                'course_id' => $courseId,
                'title' => $title,
                'content' => $content,
                'video_url' => $videoUrl,
                'pdf_path' => $pdfPath,
                'sort_order' => $sortOrder
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Delete a lesson
     */
    public function delete($id) {
        $this->query("DELETE FROM lessons WHERE id = :id", ['id' => $id]);
    }

    /**
     * Check if lesson is completed by student
     */
    public function isCompleted($studentId, $lessonId) {
        $stmt = $this->query(
            "SELECT 1 FROM lesson_progress WHERE student_id = :student_id AND lesson_id = :lesson_id",
            ['student_id' => $studentId, 'lesson_id' => $lessonId]
        );
        return (bool)$stmt->fetch();
    }

    /**
     * Complete a lesson
     */
    public function complete($studentId, $lessonId) {
        $this->query(
            "INSERT IGNORE INTO lesson_progress (student_id, lesson_id) VALUES (:student_id, :lesson_id)",
            ['student_id' => $studentId, 'lesson_id' => $lessonId]
        );
    }

    /**
     * Uncomplete a lesson
     */
    public function uncomplete($studentId, $lessonId) {
        $this->query(
            "DELETE FROM lesson_progress WHERE student_id = :student_id AND lesson_id = :lesson_id",
            ['student_id' => $studentId, 'lesson_id' => $lessonId]
        );
    }

    /**
     * Get completed lesson IDs for a student in a course
     */
    public function getCompletedLessonIds($studentId, $courseId) {
        return $this->query(
            "SELECT lp.lesson_id 
             FROM lesson_progress lp 
             JOIN lessons l ON lp.lesson_id = l.id 
             WHERE lp.student_id = :student_id AND l.course_id = :course_id",
            ['student_id' => $studentId, 'course_id' => $courseId]
        )->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>
