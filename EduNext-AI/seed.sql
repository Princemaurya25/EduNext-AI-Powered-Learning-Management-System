USE edunext_db;

-- Clear tables (order matters because of foreign keys)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE notifications;
TRUNCATE TABLE certificates;
TRUNCATE TABLE submissions;
TRUNCATE TABLE assignments;
TRUNCATE TABLE quiz_attempts;
TRUNCATE TABLE quiz_questions;
TRUNCATE TABLE quizzes;
TRUNCATE TABLE lesson_progress;
TRUNCATE TABLE lessons;
TRUNCATE TABLE enrollments;
TRUNCATE TABLE courses;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- Users (All passwords are 'password' - hashed using PHP's password_hash)
-- Hash: $2y$10$8CgDk13f8dJt7r7r/FmNquD5Z97.Xh1mP6B.zYtA9LhV9hW3J9VJy
INSERT INTO users (id, name, email, password, role, bio) VALUES
(1, 'System Admin', 'admin@edunext.com', '$2y$10$8CgDk13f8dJt7r7r/FmNquD5Z97.Xh1mP6B.zYtA9LhV9hW3J9VJy', 'admin', 'EduNext LMS Platform Administrator.'),
(2, 'Sarah Jenkins', 'teacher@edunext.com', '$2y$10$8CgDk13f8dJt7r7r/FmNquD5Z97.Xh1mP6B.zYtA9LhV9hW3J9VJy', 'teacher', 'Senior Web Engineering Instructor with 8+ years of experience in Fullstack PHP, Javascript and Database Design.'),
(3, 'Alex Mercer', 'student@edunext.com', '$2y$10$8CgDk13f8dJt7r7r/FmNquD5Z97.Xh1mP6B.zYtA9LhV9hW3J9VJy', 'student', 'Passionate computer science student aiming to become a professional software architect.');

-- Courses
INSERT INTO courses (id, teacher_id, title, description, category, difficulty, thumbnail) VALUES
(1, 2, 'Introduction to Core PHP & Web Programming', 'Master the fundamentals of PHP web development. Build interactive sites, handle sessions, work with forms, and hook up MySQL backend.', 'Programming', 'beginner', 'course_php.jpg'),
(2, 2, 'Advanced MySQL & Performance Optimization', 'Learn to construct optimized indexing structures, evaluate complex query execution plans, design normalization models, and write stored procedures.', 'Databases', 'advanced', 'course_mysql.jpg');

-- Lessons for Course 1
INSERT INTO lessons (id, course_id, title, content, video_url, pdf_path, sort_order) VALUES
(1, 1, 'PHP Syntax and Outputting Content', 'Welcome to the course! In this lesson we cover PHP tags, basic syntax, output statements (echo and print), variables, and basic data types.', 'https://www.w3schools.com/html/movie.mp4', 'lesson1_php_intro.pdf', 1),
(2, 1, 'Control Structures and Logical Logic', 'Learn how to utilize IF, ELSE, ELSEIF, SWITCH statements and loops (FOR, WHILE, FOREACH, DO-WHILE) to build custom program routes.', 'https://www.w3schools.com/html/movie.mp4', 'lesson2_loops.pdf', 2),
(3, 1, 'Managing Stateful Sessions and Cookies', 'Deep dive into stateless web principles and how PHP uses session variables, cookies, and tokens to persist user logins and configurations across views.', 'https://www.w3schools.com/html/movie.mp4', 'lesson3_sessions.pdf', 3);

-- Lessons for Course 2
INSERT INTO lessons (id, course_id, title, content, video_url, pdf_path, sort_order) VALUES
(4, 2, 'Indexes: B-Trees and Hash Indexing', 'This lesson walks through the deep mechanics of database storage engines, index allocation, structural differences between Clustered & Non-Clustered indices, and query profiling.', 'https://www.w3schools.com/html/movie.mp4', 'lesson1_mysql_indices.pdf', 1);

-- Enrollments
INSERT INTO enrollments (id, student_id, course_id, progress_percent, enrolled_at) VALUES
(1, 3, 1, 33, '2026-07-01 10:00:00'); -- Enrolled in PHP Course, completed 1 lesson

-- Lesson Progress
INSERT INTO lesson_progress (student_id, lesson_id) VALUES
(3, 1); -- Alex completed Lesson 1 of PHP course

-- Quizzes
INSERT INTO quizzes (id, course_id, title, duration_minutes, passing_score) VALUES
(1, 1, 'PHP Basics Assessment', 10, 60),
(2, 2, 'Database Indexing Quiz', 15, 75);

-- Questions for Quiz 1 (PHP Quiz)
INSERT INTO quiz_questions (id, quiz_id, question, option_a, option_b, option_c, option_d, correct_option) VALUES
(1, 1, 'Which character is used to denote a variable in PHP?', '@', '#', '$', '%', 'C'),
(2, 1, 'Which function is used to start a session in PHP?', 'session_start()', 'start_session()', 'session_begin()', 'begin_session()', 'A'),
(3, 1, 'How do you concatenate two strings in PHP?', 'Using a comma (,)', 'Using a dot (.)', 'Using a plus (+)', 'Using a hyphen (-)', 'B'),
(4, 1, 'What does PHP stand for?', 'Personal Home Page', 'Private Hypertext Processor', 'PHP: Hypertext Preprocessor', 'Program Hypertext Processor', 'C'),
(5, 1, 'Which superglobal array holds information about headers, paths, and script locations?', '$_GET', '$_POST', '$_SESSION', '$_SERVER', 'D');

-- Questions for Quiz 2 (MySQL Quiz)
INSERT INTO quiz_questions (id, quiz_id, question, option_a, option_b, option_c, option_d, correct_option) VALUES
(6, 2, 'What type of index is generally created by default on a Primary Key in InnoDB?', 'Fulltext', 'Clustered', 'Spatial', 'Hash', 'B'),
(7, 2, 'Which query optimization keyword helps show the execution plan of a query?', 'EXPLAIN', 'PROFILE', 'SHOW', 'ANALYZE', 'A');

-- Assignments
INSERT INTO assignments (id, course_id, title, description, file_path, due_date) VALUES
(1, 1, 'Build a Dynamic Feedback Form', 'Create a single-page form using PHP that collects a student name, email, rating, and message. Validate it server-side and log submissions to a text file.', 'assignment1_guidelines.pdf', '2026-08-31 23:59:59'),
(2, 2, 'Complex Query Performance Tuning Lab', 'Take the attached schema dump and optimize the given search query. Add correct indices and submit your revised query alongside an EXPLAIN screenshot.', 'assignment2_guidelines.pdf', '2026-09-15 23:59:59');

-- Notifications
INSERT INTO notifications (user_id, title, message) VALUES
(3, 'Welcome to EduNext AI!', 'We are excited to have you here. Browse the catalog to enroll in courses and begin learning today!'),
(2, 'Instructor Account Activated', 'You have been registered as an instructor. You can now design courses, upload materials, grade assignments, and manage quizzes.');
