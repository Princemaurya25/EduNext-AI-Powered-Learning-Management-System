<?php
require_once dirname(__DIR__) . '/core/Model.php';

class Certificate extends Model {
    
    /**
     * Generate or find a certificate for a student in a course
     */
    public function generate($studentId, $courseId) {
        // Check if certificate already exists
        $cert = $this->findByStudentAndCourse($studentId, $courseId);
        if ($cert) {
            return $cert;
        }

        // Generate unique 12-char alphanumeric code (e.g. EN-XXXX-XXXX)
        $code = 'EN-' . strtoupper(bin2hex(random_bytes(2))) . '-' . strtoupper(bin2hex(random_bytes(2)));
        
        $this->query(
            "INSERT INTO certificates (student_id, course_id, certificate_code) VALUES (:student_id, :course_id, :code)",
            [
                'student_id' => $studentId,
                'course_id' => $courseId,
                'code' => $code
            ]
        );

        return $this->findByStudentAndCourse($studentId, $courseId);
    }

    /**
     * Find certificate by student and course
     */
    public function findByStudentAndCourse($studentId, $courseId) {
        return $this->query(
            "SELECT cert.*, c.title as course_title, u.name as student_name, t.name as teacher_name 
             FROM certificates cert
             JOIN courses c ON cert.course_id = c.id
             JOIN users u ON cert.student_id = u.id
             JOIN users t ON c.teacher_id = t.id
             WHERE cert.student_id = :student_id AND cert.course_id = :course_id",
            ['student_id' => $studentId, 'course_id' => $courseId]
        )->fetch();
    }

    /**
     * Verify a certificate by its unique code
     */
    public function verify($code) {
        return $this->query(
            "SELECT cert.*, c.title as course_title, u.name as student_name, t.name as teacher_name 
             FROM certificates cert
             JOIN courses c ON cert.course_id = c.id
             JOIN users u ON cert.student_id = u.id
             JOIN users t ON c.teacher_id = t.id
             WHERE cert.certificate_code = :code",
            ['code' => $code]
        )->fetch();
    }

    /**
     * Get all certificates awarded to a student
     */
    public function getStudentCertificates($studentId) {
        return $this->query(
            "SELECT cert.*, c.title as course_title, c.thumbnail as course_thumbnail
             FROM certificates cert
             JOIN courses c ON cert.course_id = c.id
             WHERE cert.student_id = :student_id
             ORDER BY cert.issued_at DESC",
            ['student_id' => $studentId]
        )->fetchAll();
    }
}
?>
