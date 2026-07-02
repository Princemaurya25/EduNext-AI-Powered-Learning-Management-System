<?php
require_once dirname(__DIR__) . '/config/config.php';

header('Content-Type: application/json');

// Ensure request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? '');

if (empty($message)) {
    echo json_encode(['reply' => 'Please type a valid question and I will help you solve your doubt!']);
    exit;
}

// OPTIONAL: Gemini API Live Integration Hook
// If you have a Gemini API key, you can define 'GEMINI_API_KEY' in config.php and uncomment this block.
/*
if (defined('GEMINI_API_KEY') && !empty(GEMINI_API_KEY)) {
    $apiKey = GEMINI_API_KEY;
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

    $postData = [
        "contents" => [
            [
                "parts" => [
                    ["text" => "You are EduNext AI, a friendly coding tutor helping a student in an LMS. Respond concisely in markdown. Student question: " . $message]
                ]
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $result = json_decode($response, true);
        $reply = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (!empty($reply)) {
            echo json_encode(['reply' => $reply]);
            exit;
        }
    }
}
*/

// Fallback intelligent pattern matcher for programming/course doubts:
$reply = '';
$msgLower = strtolower($message);

if (strpos($msgLower, 'php') !== false) {
    if (strpos($msgLower, 'variable') !== false || strpos($msgLower, 'declare') !== false) {
        $reply = "In PHP, variables start with the **`$`** sign, followed by the variable name.
```php
$name = \"Alex\";
$score = 95;
$isGraduated = false;
```
*Note: Variable names must start with a letter or underscore, and are case-sensitive.*";
    } elseif (strpos($msgLower, 'session') !== false || strpos($msgLower, 'cookie') !== false) {
        $reply = "PHP sessions store user data on the server across multiple pages. To use sessions, call **`session_start()`** at the absolute top of your script.
```php
session_start();
$_SESSION['user'] = 'Alex'; // Set value
echo $_SESSION['user'];     // Retrieve value
```
Cookies, on the other hand, are stored in the user's browser.";
    } else {
        $reply = "PHP (Hypertext Preprocessor) is a popular server-side scripting language. 
To output text, use `echo` or `print`:
```php
echo \"Hello, EduNext Student!\";
```
Let me know if you want to know about PHP sessions, syntax, database connection, or arrays!";
    }
} elseif (strpos($msgLower, 'mysql') !== false || strpos($msgLower, 'sql') !== false || strpos($msgLower, 'database') !== false) {
    if (strpos($msgLower, 'index') !== false || strpos($msgLower, 'optimize') !== false) {
        $reply = "Database **Indexes** are used to find rows with specific column values quickly. Without an index, MySQL must scan the entire table.
To add an index in MySQL:
```sql
CREATE INDEX idx_user_email ON users(email);
```
Use the **`EXPLAIN`** prefix before your select queries to analyze index usage and optimize queries.";
    } else {
        $reply = "MySQL is a relational database management system. We use standard queries to retrieve, update, and manage data:
```sql
SELECT * FROM users WHERE role = 'student';
```
Let me know if you have questions about database normalization, primary keys, indexing, or joints!";
    }
} elseif (strpos($msgLower, 'hello') !== false || strpos($msgLower, 'hi') !== false || strpos($msgLower, 'hey') !== false) {
    $reply = "Hello! I am your **EduNext AI Tutor**. 🤖\nI am here to help you solve your doubts about this course, coding challenges, quizzes, or assignments. What are you studying today?";
} elseif (strpos($msgLower, 'certificate') !== false || strpos($msgLower, 'completed') !== false) {
    $reply = "To unlock your course **Certificate of Completion**, you must finish **100%** of the lessons in the course. 
Once you hit 100% progress, a certificate badge and a download button will automatically unlock on your classroom dashboard!";
} elseif (strpos($msgLower, 'quiz') !== false) {
    $reply = "To take a quiz, scroll to the **Quizzes** section of your classroom and click 'Start Quiz'. 
Quizzes have a countdown timer. When the timer hits zero, your quiz will automatically compile and submit itself. Best of luck!";
} else {
    $reply = "That's an interesting question! As your EduNext AI Tutor, I suggest reviewing the course PDF notes. 
If you are asking about coding, try writing a code block in PHP or MySQL! E.g. ask me: *'How do PHP sessions work?'* or *'What is a clustered index in MySQL?'*";
}

echo json_encode(['reply' => $reply]);
exit;
?>
