<?php
// Load global settings, session, helper methods
require_once dirname(__DIR__) . '/config/config.php';

// Load core MVC system components
require_once dirname(__DIR__) . '/core/Model.php';
require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/core/Router.php';

// Instantiate Router
$router = new Router();

// 1. Authentication routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// 2. Dashboards & Profiles
$router->get('/', 'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');
$router->get('/profile', 'DashboardController@profile');
$router->post('/profile', 'DashboardController@updateProfile');

// 3. Courses management
$router->get('/catalog', 'CourseController@catalog');
$router->get('/courses', 'CourseController@index');
$router->get('/course/view/{id}', 'CourseController@viewCourse');
$router->get('/course/create', 'CourseController@create');
$router->post('/course/create', 'CourseController@store');
$router->get('/course/edit/{id}', 'CourseController@edit');
$router->post('/course/edit/{id}', 'CourseController@update');
$router->get('/course/delete/{id}', 'CourseController@delete');

// 4. Enrollments
$router->get('/course/enroll/{id}', 'CourseController@enroll');

// 5. Lessons management
$router->post('/lesson/create', 'LessonController@store');
$router->get('/lesson/delete/{id}', 'LessonController@delete');
$router->post('/lesson/complete', 'LessonController@toggleCompletion'); // AJAX call

// 6. Quizzes management
$router->post('/quiz/create', 'QuizController@store');
$router->get('/quiz/take/{id}', 'QuizController@take');
$router->post('/quiz/submit', 'QuizController@submit');

// 7. Assignments management
$router->post('/assignment/create', 'AssignmentController@store');
$router->post('/assignment/submit', 'AssignmentController@submit');
$router->post('/assignment/grade', 'AssignmentController@grade');

// 8. Certificate verification
$router->get('/certificate/{code}', 'CourseController@viewCertificate');

// 9. Error routes
$router->get('/error', 'DashboardController@error');

// Get request URI and request method
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Dispatch route
$router->dispatch($requestUri, $requestMethod);
?>
