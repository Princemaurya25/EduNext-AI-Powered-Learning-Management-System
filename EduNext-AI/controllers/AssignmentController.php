<?php

class AssignmentController extends Controller {

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
    }

    /**
     * Create and store a new assignment (teacher action)
     */
    public function store() {
        requireRole(['teacher', 'admin']);

        $courseId = (int)($_POST['course_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $dueDate = $_POST['due_date'] ?? '';

        if ($courseId <= 0 || empty($title) || empty($description) || empty($dueDate)) {
            setFlash('error', 'Please fill in all required fields.');
            redirect($courseId > 0 ? '/course/view/' . $courseId : '/dashboard');
        }

        $courseModel = $this->model('Course');
        $course = $courseModel->findById($courseId);

        if (!$course || (getUserRole() !== 'admin' && $course['teacher_id'] != $_SESSION['user_id'])) {
            redirect('/error?msg=Unauthorized assignment creation.');
        }

        // Upload reference guide if any
        $filePath = null;
        if (isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['assignment_file']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['assignment_file']['name']);
            $uploadTarget = UPLOAD_DIR . '/pdfs/' . $fileName;

            if (!is_dir(UPLOAD_DIR . '/pdfs/')) {
                mkdir(UPLOAD_DIR . '/pdfs/', 0777, true);
            }

            if (move_uploaded_file($fileTmp, $uploadTarget)) {
                $filePath = 'pdfs/' . $fileName;
            }
        }

        $assignModel = $this->model('Assignment');
        $assignModel->create($courseId, $title, $description, $filePath, $dueDate);

        setFlash('success', 'Assignment created successfully.');
        redirect('/course/view/' . $courseId);
    }

    /**
     * Submit assignment response (student action)
     */
    public function submit() {
        requireRole('student');

        $assignmentId = (int)($_POST['assignment_id'] ?? 0);
        $submissionText = trim($_POST['submission_text'] ?? '');
        $studentId = $_SESSION['user_id'];

        $assignModel = $this->model('Assignment');
        $assignment = $assignModel->findById($assignmentId);

        if (!$assignment) {
            redirect('/error?msg=Assignment not found.');
        }

        // Upload homework file
        $submittedFile = null;
        if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['submission_file']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['submission_file']['name']);
            $uploadTarget = UPLOAD_DIR . '/submissions/' . $fileName;

            if (!is_dir(UPLOAD_DIR . '/submissions/')) {
                mkdir(UPLOAD_DIR . '/submissions/', 0777, true);
            }

            if (move_uploaded_file($fileTmp, $uploadTarget)) {
                $submittedFile = 'submissions/' . $fileName;
            }
        }

        if (empty($submittedFile)) {
            setFlash('error', 'Please upload a file for submission.');
            redirect('/course/view/' . $assignment['course_id']);
        }

        // Save submission
        $assignModel->submit($assignmentId, $studentId, $submittedFile, $submissionText);

        // Add Notification
        $notifModel = $this->model('Notification');
        $notifModel->add($studentId, 'Assignment Submitted', "You submitted your solution for assignment: '{$assignment['title']}'.");

        // Notify teacher
        $courseModel = $this->model('Course');
        $course = $courseModel->findById($assignment['course_id']);
        $notifModel->add($course['teacher_id'], 'New Assignment Submission', "Student {$_SESSION['user_name']} submitted assignment: '{$assignment['title']}'.");

        setFlash('success', 'Assignment submitted successfully.');
        redirect('/course/view/' . $assignment['course_id']);
    }

    /**
     * Grade student submission (teacher action)
     */
    public function grade() {
        requireRole(['teacher', 'admin']);

        $submissionId = (int)($_POST['submission_id'] ?? 0);
        $grade = (int)($_POST['grade'] ?? 0);
        $feedback = trim($_POST['feedback'] ?? '');
        $courseId = (int)($_POST['course_id'] ?? 0);

        if ($submissionId <= 0 || $grade < 0 || $grade > 100) {
            setFlash('error', 'Please input a valid grade between 0 and 100.');
            redirect($courseId > 0 ? '/course/view/' . $courseId : '/dashboard');
        }

        // Verify assignment owner
        $assignModel = $this->model('Assignment');
        
        // Update grade
        $assignModel->grade($submissionId, $grade, $feedback);

        // Fetch submission to notify student
        $stmt = $this->query("SELECT student_id, assignment_id FROM submissions WHERE id = :id", ['id' => $submissionId]);
        $sub = $stmt->fetch();
        
        if ($sub) {
            $assignment = $assignModel->findById($sub['assignment_id']);
            $notifModel = $this->model('Notification');
            $notifModel->add($sub['student_id'], 'Assignment Graded', "Your submission for '{$assignment['title']}' was graded. Score: {$grade}/100.");
        }

        setFlash('success', 'Submission graded successfully.');
        redirect($courseId > 0 ? '/course/view/' . $courseId : '/dashboard');
    }

    // Helper query executor inside Controller context (as Model requires PDO)
    private function query($sql, $params = []) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
?>
