<?php

class AuthController extends Controller {

    /**
     * Show login form
     */
    public function showLogin() {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }
        $this->view('auth/login');
    }

    /**
     * Process login form
     */
    public function login() {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            setFlash('error', 'All fields are required.');
            redirect('/login');
        }

        $userModel = $this->model('User');
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['profile_pic'] = $user['profile_pic'];

            // Log notification
            $notifModel = $this->model('Notification');
            $notifModel->add($user['id'], 'Login Successful', 'You logged in successfully to your account.');

            redirect('/dashboard');
        } else {
            setFlash('error', 'Invalid email or password.');
            redirect('/login');
        }
    }

    /**
     * Show registration form
     */
    public function showRegister() {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }
        $this->view('auth/register');
    }

    /**
     * Process registration form
     */
    public function register() {
        if (isLoggedIn()) {
            redirect('/dashboard');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'student'; // Let them pick 'student' or 'teacher' for easy demonstration

        if (empty($name) || empty($email) || empty($password)) {
            setFlash('error', 'All fields are required.');
            redirect('/register');
        }

        // Validate role input
        if (!in_array($role, ['student', 'teacher'])) {
            $role = 'student';
        }

        $userModel = $this->model('User');
        
        // Check if email already registered
        if ($userModel->findByEmail($email)) {
            setFlash('error', 'Email is already registered.');
            redirect('/register');
        }

        // Create user
        $userId = $userModel->create($name, $email, $password, $role);

        if ($userId) {
            // Write welcome notification
            $notifModel = $this->model('Notification');
            $notifModel->add($userId, 'Welcome to EduNext AI!', 'Your account has been created successfully. Welcome to the learning portal!');

            setFlash('success', 'Registration successful. Please log in.');
            redirect('/login');
        } else {
            setFlash('error', 'Registration failed. Please try again.');
            redirect('/register');
        }
    }

    /**
     * Handle logout
     */
    public function logout() {
        // Clear all session variables
        $_SESSION = [];
        
        // Destroy the session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        // Redirect to login
        redirect('/login');
    }
}
?>
