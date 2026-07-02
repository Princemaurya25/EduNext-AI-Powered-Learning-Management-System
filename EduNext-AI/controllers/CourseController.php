<?php

class CourseController extends Controller {

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
    }

    /**
     * Show courses catalog (student portal)
     */
    public function catalog() {
        $search = trim($_GET['search'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $difficulty = trim($_GET['difficulty'] ?? '');

        $courseModel = $this->model('Course');
        $courses = $courseModel->getCatalog($search, $category, $difficulty);
        $categories = $courseModel->getCategories();

        $notifModel = $this->model('Notification');
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        $this->view('student/catalog', [
            'title' => 'Course Catalog',
            'courses' => $courses,
            'categories' => $categories,
            'search' => $search,
            'selected_category' => $category,
            'selected_difficulty' => $difficulty,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Show teacher/admin list of courses
     */
    public function index() {
        $role = getUserRole();
        if ($role === 'student') {
            redirect('/catalog');
        }

        $courseModel = $this->model('Course');
        if ($role === 'admin') {
            $courses = $courseModel->getCatalog(); // Admins see all
        } else {
            $courses = $courseModel->getCoursesByTeacher($_SESSION['user_id']);
        }

        $notifModel = $this->model('Notification');
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        $this->view('teacher/courses', [
            'title' => 'Course Management',
            'courses' => $courses,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * View detailed course page
     */
    public function viewCourse($id) {
        $courseModel = $this->model('Course');
        $course = $courseModel->findById($id);

        if (!$course) {
            redirect('/error?msg=Course not found.');
        }

        $role = getUserRole();
        $notifModel = $this->model('Notification');
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        if ($role === 'student') {
            // Check enrollment status
            $isEnrolled = $courseModel->isEnrolled($_SESSION['user_id'], $id);
            if (!$isEnrolled) {
                // Show landing enrollment page
                $this->view('student/course_landing', [
                    'title' => $course['title'],
                    'course' => $course,
                    'unreadCount' => $unreadCount
                ]);
                return;
            }

            // Student is enrolled - load study classroom
            $lessonModel = $this->model('Lesson');
            $quizModel = $this->model('Quiz');
            $assignModel = $this->model('Assignment');
            $certModel = $this->model('Certificate');

            $lessons = $lessonModel->getLessonsByCourse($id);
            $quizzes = $quizModel->getQuizzesByCourse($id);
            $assignments = $assignModel->getAssignmentsByCourse($id);
            
            // Fetch completions
            $completedLessonIds = $lessonModel->getCompletedLessonIds($_SESSION['user_id'], $id);
            $enrollment = $courseModel->getEnrollment($_SESSION['user_id'], $id);

            // Fetch quiz states
            $quizStates = [];
            foreach ($quizzes as $qz) {
                $quizStates[$qz['id']] = [
                    'passed' => $quizModel->hasPassed($_SESSION['user_id'], $qz['id']),
                    'best_score' => $quizModel->getBestScore($_SESSION['user_id'], $qz['id'])
                ];
            }

            // Fetch assignment submissions
            $submissions = [];
            foreach ($assignments as $as) {
                $submissions[$as['id']] = $assignModel->getStudentSubmission($_SESSION['user_id'], $as['id']);
            }

            // Check if certificate exists
            $certificate = $certModel->findByStudentAndCourse($_SESSION['user_id'], $id);

            $this->view('student/classroom', [
                'title' => $course['title'],
                'course' => $course,
                'lessons' => $lessons,
                'quizzes' => $quizzes,
                'assignments' => $assignments,
                'completedLessonIds' => $completedLessonIds,
                'enrollment' => $enrollment,
                'quizStates' => $quizStates,
                'submissions' => $submissions,
                'certificate' => $certificate,
                'unreadCount' => $unreadCount
            ]);
        } else {
            // Teacher / Admin: load manage/edit view
            $lessonModel = $this->model('Lesson');
            $quizModel = $this->model('Quiz');
            $assignModel = $this->model('Assignment');

            // Authenticate ownership unless admin
            if ($role !== 'admin' && $course['teacher_id'] != $_SESSION['user_id']) {
                redirect('/error?msg=Unauthorized course modification.');
            }

            $lessons = $lessonModel->getLessonsByCourse($id);
            $quizzes = $quizModel->getQuizzesByCourse($id);
            $assignments = $assignModel->getAssignmentsByCourse($id);

            $this->view('teacher/course_edit', [
                'title' => 'Manage: ' . $course['title'],
                'course' => $course,
                'lessons' => $lessons,
                'quizzes' => $quizzes,
                'assignments' => $assignments,
                'unreadCount' => $unreadCount
            ]);
        }
    }

    /**
     * Show Course Creation form
     */
    public function create() {
        requireRole(['teacher', 'admin']);
        $notifModel = $this->model('Notification');
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        $this->view('teacher/course_create', [
            'title' => 'Create Course',
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Store new course
     */
    public function store() {
        requireRole(['teacher', 'admin']);

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $difficulty = $_POST['difficulty'] ?? 'beginner';

        if (empty($title) || empty($description) || empty($category)) {
            setFlash('error', 'Please fill in all required fields.');
            redirect('/course/create');
        }

        // Handle thumbnail upload
        $thumbnailName = 'default_course.jpg';
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['thumbnail']['tmp_name'];
            $thumbnailName = time() . '_' . basename($_FILES['thumbnail']['name']);
            $uploadTarget = UPLOAD_DIR . '/thumbnails/' . $thumbnailName;

            if (!is_dir(UPLOAD_DIR . '/thumbnails/')) {
                mkdir(UPLOAD_DIR . '/thumbnails/', 0777, true);
            }

            move_uploaded_file($fileTmp, $uploadTarget);
        }

        $courseModel = $this->model('Course');
        $courseId = $courseModel->create($_SESSION['user_id'], $title, $description, $category, $difficulty, $thumbnailName);

        if ($courseId) {
            setFlash('success', 'Course created successfully.');
            redirect('/course/view/' . $courseId);
        } else {
            setFlash('error', 'Failed to create course.');
            redirect('/course/create');
        }
    }

    /**
     * Edit course metadata POST update handler
     */
    public function update($id) {
        requireRole(['teacher', 'admin']);
        $courseModel = $this->model('Course');
        $course = $courseModel->findById($id);

        if (!$course) {
            redirect('/error?msg=Course not found.');
        }

        if (getUserRole() !== 'admin' && $course['teacher_id'] != $_SESSION['user_id']) {
            redirect('/error?msg=Unauthorized course modification.');
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $difficulty = $_POST['difficulty'] ?? 'beginner';

        if (empty($title) || empty($description) || empty($category)) {
            setFlash('error', 'Please fill in all required fields.');
            redirect('/course/view/' . $id);
        }

        // Handle thumbnail upload if updated
        $thumbnailName = null;
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['thumbnail']['tmp_name'];
            $thumbnailName = time() . '_' . basename($_FILES['thumbnail']['name']);
            $uploadTarget = UPLOAD_DIR . '/thumbnails/' . $thumbnailName;

            if (!is_dir(UPLOAD_DIR . '/thumbnails/')) {
                mkdir(UPLOAD_DIR . '/thumbnails/', 0777, true);
            }

            move_uploaded_file($fileTmp, $uploadTarget);
        }

        $courseModel->update($id, $title, $description, $category, $difficulty, $thumbnailName);
        setFlash('success', 'Course settings updated.');
        redirect('/course/view/' . $id);
    }

    /**
     * Delete course
     */
    public function delete($id) {
        requireRole(['teacher', 'admin']);
        $courseModel = $this->model('Course');
        $course = $courseModel->findById($id);

        if (!$course) {
            redirect('/error?msg=Course not found.');
        }

        if (getUserRole() !== 'admin' && $course['teacher_id'] != $_SESSION['user_id']) {
            redirect('/error?msg=Unauthorized deletion request.');
        }

        $courseModel->delete($id);
        setFlash('success', 'Course deleted.');
        redirect('/dashboard');
    }

    /**
     * Enroll student in a course
     */
    public function enroll($id) {
        requireRole('student');
        $courseModel = $this->model('Course');
        $course = $courseModel->findById($id);

        if (!$course) {
            redirect('/error?msg=Course not found.');
        }

        $courseModel->enroll($_SESSION['user_id'], $id);
        
        // Add log notifications
        $notifModel = $this->model('Notification');
        $notifModel->add($_SESSION['user_id'], 'Enrolled in ' . $course['title'], 'You successfully enrolled in ' . $course['title'] . '. You can start studying lessons now!');

        setFlash('success', 'You have enrolled in ' . $course['title'] . '!');
        redirect('/course/view/' . $id);
    }

    /**
     * View dynamic certificate details
     */
    public function viewCertificate($code) {
        $certModel = $this->model('Certificate');
        $certificate = $certModel->verify($code);

        if (!$certificate) {
            redirect('/error?msg=Certificate code verification failed.');
        }

        $this->view('student/certificate', [
            'title' => 'Certificate Verification',
            'certificate' => $certificate
        ]);
    }
}
?>
