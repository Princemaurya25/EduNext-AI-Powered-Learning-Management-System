<?php

class LessonController extends Controller {

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
    }

    /**
     * Create and store a lesson
     */
    public function store() {
        requireRole(['teacher', 'admin']);

        $courseId = (int)($_POST['course_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        if ($courseId <= 0 || empty($title)) {
            setFlash('error', 'Lesson title is required.');
            redirect($courseId > 0 ? '/course/view/' . $courseId : '/dashboard');
        }

        $courseModel = $this->model('Course');
        $course = $courseModel->findById($courseId);

        if (!$course || (getUserRole() !== 'admin' && $course['teacher_id'] != $_SESSION['user_id'])) {
            redirect('/error?msg=Unauthorized lesson insertion.');
        }

        // Upload Video
        $videoUrl = null;
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['video']['tmp_name'];
            $videoName = time() . '_' . basename($_FILES['video']['name']);
            $uploadTarget = UPLOAD_DIR . '/videos/' . $videoName;

            if (!is_dir(UPLOAD_DIR . '/videos/')) {
                mkdir(UPLOAD_DIR . '/videos/', 0777, true);
            }

            if (move_uploaded_file($fileTmp, $uploadTarget)) {
                $videoUrl = 'videos/' . $videoName;
            }
        } else if (!empty($_POST['video_embed_url'])) {
            $videoUrl = trim($_POST['video_embed_url']); // YouTube or Vimeo link option
        }

        // Upload PDF
        $pdfPath = null;
        if (isset($_FILES['pdf_notes']) && $_FILES['pdf_notes']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['pdf_notes']['tmp_name'];
            $pdfName = time() . '_' . basename($_FILES['pdf_notes']['name']);
            $uploadTarget = UPLOAD_DIR . '/pdfs/' . $pdfName;

            if (!is_dir(UPLOAD_DIR . '/pdfs/')) {
                mkdir(UPLOAD_DIR . '/pdfs/', 0777, true);
            }

            if (move_uploaded_file($fileTmp, $uploadTarget)) {
                $pdfPath = 'pdfs/' . $pdfName;
            }
        }

        $lessonModel = $this->model('Lesson');
        $lessonModel->create($courseId, $title, $content, $videoUrl, $pdfPath, $sortOrder);

        // Notify enrolled students of new lesson additions
        // (Just basic notification log or system notification could be added if needed)

        setFlash('success', 'Lesson added successfully.');
        redirect('/course/view/' . $courseId);
    }

    /**
     * Delete a lesson
     */
    public function delete($id) {
        requireRole(['teacher', 'admin']);
        $lessonModel = $this->model('Lesson');
        $lesson = $lessonModel->findById($id);

        if (!$lesson) {
            redirect('/error?msg=Lesson not found.');
        }

        $courseModel = $this->model('Course');
        $course = $courseModel->findById($lesson['course_id']);

        if (getUserRole() !== 'admin' && $course['teacher_id'] != $_SESSION['user_id']) {
            redirect('/error?msg=Unauthorized lesson deletion.');
        }

        $lessonModel->delete($id);
        setFlash('success', 'Lesson deleted.');
        redirect('/course/view/' . $lesson['course_id']);
    }

    /**
     * Toggle lesson completion (AJAX Endpoint)
     */
    public function toggleCompletion() {
        // We only allow POST AJAX requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        header('Content-Type: application/json');

        $input = json_decode(file_get_contents('php://input'), true);
        $lessonId = (int)($input['lesson_id'] ?? 0);
        $completed = (bool)($input['completed'] ?? false);
        $studentId = $_SESSION['user_id'] ?? 0;

        if ($lessonId <= 0 || $studentId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid parameters']);
            return;
        }

        $lessonModel = $this->model('Lesson');
        $lesson = $lessonModel->findById($lessonId);

        if (!$lesson) {
            http_response_code(404);
            echo json_encode(['error' => 'Lesson not found']);
            return;
        }

        $courseId = $lesson['course_id'];
        $courseModel = $this->model('Course');

        // Check enrollment
        if (!$courseModel->isEnrolled($studentId, $courseId)) {
            http_response_code(403);
            echo json_encode(['error' => 'Not enrolled in this course']);
            return;
        }

        if ($completed) {
            $lessonModel->complete($studentId, $lessonId);
        } else {
            $lessonModel->uncomplete($studentId, $lessonId);
        }

        // Recalculate progress percentage
        $progress = $courseModel->updateProgress($studentId, $courseId);

        // Automatic certificate generation if progress is 100%
        $certificateGenerated = false;
        $certificateCode = '';
        if ($progress == 100) {
            $certModel = $this->model('Certificate');
            $cert = $certModel->generate($studentId, $courseId);
            if ($cert) {
                $certificateGenerated = true;
                $certificateCode = $cert['certificate_code'];
                
                // Add notification
                $notifModel = $this->model('Notification');
                $notifModel->add($studentId, 'Certificate Unlocked!', 'Congratulations! You completed the course ' . $course['title'] . ' and earned your Certificate.');
            }
        }

        echo json_encode([
            'success' => true,
            'completed' => $completed,
            'progress' => $progress,
            'certificate_unlocked' => $certificateGenerated,
            'certificate_code' => $certificateCode
        ]);
    }
}
?>
