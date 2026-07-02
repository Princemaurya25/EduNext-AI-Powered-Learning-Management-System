<?php

class DashboardController extends Controller {

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
    }

    /**
     * Redirect to the correct role dashboard
     */
    public function index() {
        $role = getUserRole();
        $notifModel = $this->model('Notification');
        $notifications = $notifModel->getNotificationsByUser($_SESSION['user_id']);
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        if ($role === 'admin') {
            $this->adminDashboard($notifications, $unreadCount);
        } elseif ($role === 'teacher') {
            $this->teacherDashboard($notifications, $unreadCount);
        } else {
            $this->studentDashboard($notifications, $unreadCount);
        }
    }

    /**
     * Render Admin Dashboard
     */
    private function adminDashboard($notifications, $unreadCount) {
        $userModel = $this->model('User');
        $courseModel = $this->model('Course');

        $metrics = [
            'students' => $userModel->countByRole('student'),
            'teachers' => $userModel->countByRole('teacher'),
            'courses' => $courseModel->countAll(),
            'enrollments' => $courseModel->countEnrollments()
        ];

        // Fetch users for list view
        $usersList = $userModel->getAllUsers();

        $this->view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'metrics' => $metrics,
            'users' => $usersList,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Render Teacher Dashboard
     */
    private function teacherDashboard($notifications, $unreadCount) {
        $courseModel = $this->model('Course');
        $assignModel = $this->model('Assignment');
        
        $myCourses = $courseModel->getCoursesByTeacher($_SESSION['user_id']);
        
        // Sum total students enrolled in all of this teacher's courses
        $totalStudents = 0;
        foreach ($myCourses as $c) {
            $totalStudents += $c['enrollment_count'];
        }

        // Fetch submissions waiting for grading
        $pendingSubmissions = $assignModel->getPendingSubmissionsForTeacher($_SESSION['user_id']);

        $metrics = [
            'courses' => count($myCourses),
            'students' => $totalStudents,
            'pending_grades' => count($pendingSubmissions)
        ];

        $this->view('teacher/dashboard', [
            'title' => 'Teacher Dashboard',
            'courses' => $myCourses,
            'pending_submissions' => $pendingSubmissions,
            'metrics' => $metrics,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Render Student Dashboard
     */
    private function studentDashboard($notifications, $unreadCount) {
        $courseModel = $this->model('Course');
        $certModel = $this->model('Certificate');

        $enrollments = $courseModel->getStudentEnrollments($_SESSION['user_id']);
        $certificates = $certModel->getStudentCertificates($_SESSION['user_id']);

        $this->view('student/dashboard', [
            'title' => 'Student Dashboard',
            'enrollments' => $enrollments,
            'certificates' => $certificates,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Display and edit Profile info
     */
    public function profile() {
        $userModel = $this->model('User');
        $user = $userModel->findById($_SESSION['user_id']);

        $notifModel = $this->model('Notification');
        $notifications = $notifModel->getNotificationsByUser($_SESSION['user_id']);
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        $this->view('auth/profile', [
            'title' => 'My Profile',
            'user' => $user,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Update profile post details
     */
    public function updateProfile() {
        $name = trim($_POST['name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name)) {
            setFlash('error', 'Name cannot be empty.');
            redirect('/profile');
        }

        $userModel = $this->model('User');
        
        // Handle avatar upload
        $profilePicPath = null;
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['profile_pic']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['profile_pic']['name']);
            $uploadTarget = UPLOAD_DIR . '/avatars/' . $fileName;

            // Ensure dir exists
            if (!is_dir(UPLOAD_DIR . '/avatars/')) {
                mkdir(UPLOAD_DIR . '/avatars/', 0777, true);
            }

            if (move_uploaded_file($fileTmp, $uploadTarget)) {
                $profilePicPath = 'avatars/' . $fileName;
                $_SESSION['profile_pic'] = $profilePicPath;
            }
        }

        // Update database info
        $userModel->updateProfile($_SESSION['user_id'], $name, $bio, $profilePicPath);
        $_SESSION['user_name'] = $name;

        // Update password if typed
        if (!empty($password)) {
            $userModel->updatePassword($_SESSION['user_id'], $password);
            setFlash('success', 'Profile and password updated successfully.');
        } else {
            setFlash('success', 'Profile updated successfully.');
        }

        redirect('/profile');
    }

    /**
     * Render custom error page
     */
    public function error() {
        $msg = $_GET['msg'] ?? 'An unexpected error occurred.';
        $this->view('error', [
            'title' => 'Error',
            'message' => $msg
        ]);
    }
}
?>
