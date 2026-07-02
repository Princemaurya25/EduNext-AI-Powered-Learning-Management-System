<?php
require_once dirname(__DIR__) . '/core/Model.php';

class Assignment extends Model {
    
    /**
     * Find assignments by course ID
     */
    public function getAssignmentsByCourse($courseId) {
        return $this->query("SELECT * FROM assignments WHERE course_id = :course_id ORDER BY due_date ASC", ['course_id' => $courseId])->fetchAll();
    }

    /**
     * Find assignment by ID
     */
    public function findById($id) {
        return $this->query("SELECT * FROM assignments WHERE id = :id", ['id' => $id])->fetch();
    }

    /**
     * Create an assignment
     */
    public function create($courseId, $title, $description, $filePath, $dueDate) {
        $this->query(
            "INSERT INTO assignments (course_id, title, description, file_path, due_date) 
             VALUES (:course_id, :title, :description, :file_path, :due_date)",
            [
                'course_id' => $courseId,
                'title' => $title,
                'description' => $description,
                'file_path' => $filePath,
                'due_date' => $dueDate
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Get all student submissions for an assignment
     */
    public function getSubmissions($assignmentId) {
        return $this->query(
            "SELECT s.*, u.name as student_name, u.email as student_email 
             FROM submissions s 
             JOIN users u ON s.student_id = u.id 
             WHERE s.assignment_id = :assignment_id 
             ORDER BY s.submitted_at DESC",
            ['assignment_id' => $assignmentId]
        )->fetchAll();
    }

    /**
     * Get submissions for grading on teacher's courses
     */
    public function getPendingSubmissionsForTeacher($teacherId) {
        return $this->query(
            "SELECT s.*, a.title as assignment_title, c.title as course_title, u.name as student_name 
             FROM submissions s 
             JOIN assignments a ON s.assignment_id = a.id 
             JOIN courses c ON a.course_id = c.id 
             JOIN users u ON s.student_id = u.id 
             WHERE c.teacher_id = :teacher_id AND s.grade IS NULL 
             ORDER BY s.submitted_at ASC",
            ['teacher_id' => $teacherId]
        )->fetchAll();
    }

    /**
     * Get a student's specific submission
     */
    public function getStudentSubmission($studentId, $assignmentId) {
        return $this->query(
            "SELECT * FROM submissions WHERE student_id = :student_id AND assignment_id = :assignment_id",
            ['student_id' => $studentId, 'assignment_id' => $assignmentId]
        )->fetch();
    }

    /**
     * Submit an assignment response
     */
    public function submit($assignmentId, $studentId, $submittedFile, $submissionText) {
        $this->query(
            "INSERT INTO submissions (assignment_id, student_id, submitted_file, submission_text) 
             VALUES (:assignment_id, :student_id, :submitted_file, :submission_text) 
             ON DUPLICATE KEY UPDATE submitted_file = :submitted_file, submission_text = :submission_text, submitted_at = CURRENT_TIMESTAMP, grade = NULL, feedback = NULL, graded_at = NULL",
            [
                'assignment_id' => $assignmentId,
                'student_id' => $studentId,
                'submitted_file' => $submittedFile,
                'submission_text' => $submissionText
            ]
        );
    }

    /**
     * Grade a submission
     */
    public function grade($submissionId, $grade, $feedback) {
        $this->query(
            "UPDATE submissions SET grade = :grade, feedback = :feedback, graded_at = CURRENT_TIMESTAMP WHERE id = :id",
            [
                'grade' => $grade,
                'feedback' => $feedback,
                'id' => $submissionId
            ]
        );
    }
}
?>
