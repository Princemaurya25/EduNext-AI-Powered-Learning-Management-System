<?php
require_once dirname(__DIR__) . '/core/Model.php';

class Quiz extends Model {
    
    /**
     * Find quizzes by course ID
     */
    public function getQuizzesByCourse($courseId) {
        return $this->query("SELECT * FROM quizzes WHERE course_id = :course_id", ['course_id' => $courseId])->fetchAll();
    }

    /**
     * Find quiz by ID
     */
    public function findById($id) {
        return $this->query("SELECT * FROM quizzes WHERE id = :id", ['id' => $id])->fetch();
    }

    /**
     * Create a quiz
     */
    public function create($courseId, $title, $durationMinutes, $passingScore) {
        $this->query(
            "INSERT INTO quizzes (course_id, title, duration_minutes, passing_score) 
             VALUES (:course_id, :title, :duration_minutes, :passing_score)",
            [
                'course_id' => $courseId,
                'title' => $title,
                'duration_minutes' => $durationMinutes,
                'passing_score' => $passingScore
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Get quiz questions
     */
    public function getQuestions($quizId) {
        return $this->query("SELECT * FROM quiz_questions WHERE quiz_id = :quiz_id ORDER BY id ASC", ['quiz_id' => $quizId])->fetchAll();
    }

    /**
     * Add question to a quiz
     */
    public function addQuestion($quizId, $question, $optA, $optB, $optC, $optD, $correct) {
        $this->query(
            "INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option) 
             VALUES (:quiz_id, :question, :option_a, :option_b, :option_c, :option_d, :correct_option)",
            [
                'quiz_id' => $quizId,
                'question' => $question,
                'option_a' => $optA,
                'option_b' => $optB,
                'option_c' => $optC,
                'option_d' => $optD,
                'correct_option' => $correct
            ]
        );
    }

    /**
     * Save quiz attempt
     */
    public function saveAttempt($studentId, $quizId, $score, $passed) {
        $this->query(
            "INSERT INTO quiz_attempts (student_id, quiz_id, score, passed) 
             VALUES (:student_id, :quiz_id, :score, :passed)",
            [
                'student_id' => $studentId,
                'quiz_id' => $quizId,
                'score' => $score,
                'passed' => $passed ? 1 : 0
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Get student attempts for a quiz
     */
    public function getAttempts($studentId, $quizId) {
        return $this->query(
            "SELECT * FROM quiz_attempts WHERE student_id = :student_id AND quiz_id = :quiz_id ORDER BY attempted_at DESC",
            ['student_id' => $studentId, 'quiz_id' => $quizId]
        )->fetchAll();
    }

    /**
     * Check if student passed a quiz
     */
    public function hasPassed($studentId, $quizId) {
        $stmt = $this->query(
            "SELECT 1 FROM quiz_attempts WHERE student_id = :student_id AND quiz_id = :quiz_id AND passed = 1",
            ['student_id' => $studentId, 'quiz_id' => $quizId]
        );
        return (bool)$stmt->fetch();
    }

    /**
     * Get best score for a student on a quiz
     */
    public function getBestScore($studentId, $quizId) {
        $stmt = $this->query(
            "SELECT MAX(score) as best_score FROM quiz_attempts WHERE student_id = :student_id AND quiz_id = :quiz_id",
            ['student_id' => $studentId, 'quiz_id' => $quizId]
        );
        return $stmt->fetch()['best_score'] ?? null;
    }
}
?>
