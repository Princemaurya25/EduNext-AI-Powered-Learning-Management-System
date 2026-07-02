<?php

class QuizController extends Controller {

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
    }

    /**
     * Create and store a new quiz + questions
     */
    public function store() {
        requireRole(['teacher', 'admin']);

        $courseId = (int)($_POST['course_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $duration = (int)($_POST['duration_minutes'] ?? 15);
        $passingScore = (int)($_POST['passing_score'] ?? 60);

        if ($courseId <= 0 || empty($title)) {
            setFlash('error', 'Quiz title is required.');
            redirect($courseId > 0 ? '/course/view/' . $courseId : '/dashboard');
        }

        $courseModel = $this->model('Course');
        $course = $courseModel->findById($courseId);

        if (!$course || (getUserRole() !== 'admin' && $course['teacher_id'] != $_SESSION['user_id'])) {
            redirect('/error?msg=Unauthorized quiz insertion.');
        }

        $quizModel = $this->model('Quiz');
        $quizId = $quizModel->create($courseId, $title, $duration, $passingScore);

        if ($quizId) {
            // Process questions array
            $questions = $_POST['questions'] ?? [];
            foreach ($questions as $index => $qText) {
                $qText = trim($qText);
                if (empty($qText)) continue;

                $optA = trim($_POST['option_a'][$index] ?? '');
                $optB = trim($_POST['option_b'][$index] ?? '');
                $optC = trim($_POST['option_c'][$index] ?? '');
                $optD = trim($_POST['option_d'][$index] ?? '');
                $correct = trim($_POST['correct_option'][$index] ?? 'A');

                $quizModel->addQuestion($quizId, $qText, $optA, $optB, $optC, $optD, $correct);
            }

            setFlash('success', 'Quiz added successfully.');
            redirect('/course/view/' . $courseId);
        } else {
            setFlash('error', 'Failed to save quiz.');
            redirect('/course/view/' . $courseId);
        }
    }

    /**
     * Take a quiz (student view)
     */
    public function take($id) {
        requireRole('student');
        $quizId = (int)$id;

        $quizModel = $this->model('Quiz');
        $quiz = $quizModel->findById($quizId);

        if (!$quiz) {
            redirect('/error?msg=Quiz not found.');
        }

        $courseModel = $this->model('Course');
        if (!$courseModel->isEnrolled($_SESSION['user_id'], $quiz['course_id'])) {
            redirect('/error?msg=You must enroll in this course first.');
        }

        $questions = $quizModel->getQuestions($quizId);
        if (empty($questions)) {
            setFlash('error', 'This quiz has no questions yet.');
            redirect('/course/view/' . $quiz['course_id']);
        }

        $notifModel = $this->model('Notification');
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        $this->view('student/quiz_take', [
            'title' => 'Take Quiz: ' . $quiz['title'],
            'quiz' => $quiz,
            'questions' => $questions,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Submit quiz results
     */
    public function submit() {
        requireRole('student');

        $quizId = (int)($_POST['quiz_id'] ?? 0);
        $studentId = $_SESSION['user_id'];

        $quizModel = $this->model('Quiz');
        $quiz = $quizModel->findById($quizId);

        if (!$quiz) {
            redirect('/error?msg=Quiz not found.');
        }

        $questions = $quizModel->getQuestions($quizId);
        $totalQuestions = count($questions);
        $correctCount = 0;

        // Grade submissions
        $userAnswers = $_POST['answers'] ?? []; // Map of [question_id => selected_option]
        
        foreach ($questions as $q) {
            $qId = $q['id'];
            $correctOpt = strtoupper($q['correct_option']);
            $submittedOpt = isset($userAnswers[$qId]) ? strtoupper($userAnswers[$qId]) : '';

            if ($submittedOpt === $correctOpt) {
                $correctCount++;
            }
        }

        $scorePercent = 0;
        if ($totalQuestions > 0) {
            $scorePercent = round(($correctCount / $totalQuestions) * 100);
        }

        $passed = ($scorePercent >= $quiz['passing_score']);

        // Save Attempt
        $quizModel->saveAttempt($studentId, $quizId, $scorePercent, $passed);

        // Add Notification
        $notifModel = $this->model('Notification');
        $statusStr = $passed ? 'Passed' : 'Failed';
        $notifModel->add(
            $studentId, 
            "Quiz Assessment Results: {$statusStr}", 
            "You scored {$scorePercent}% on quiz: '{$quiz['title']}'. Passing score is {$quiz['passing_score']}%."
        );

        // Render result dashboard view
        $courseModel = $this->model('Course');
        $course = $courseModel->findById($quiz['course_id']);

        // Check if student completed course progress (if all lessons complete and quiz is passed)
        // Note: completion update
        $courseModel->updateProgress($studentId, $quiz['course_id']);

        $notifModel = $this->model('Notification');
        $unreadCount = $notifModel->getUnreadCount($_SESSION['user_id']);

        $this->view('student/quiz_result', [
            'title' => 'Quiz Result',
            'quiz' => $quiz,
            'course' => $course,
            'score' => $scorePercent,
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions,
            'passed' => $passed,
            'unreadCount' => $unreadCount
        ]);
    }
}
?>
