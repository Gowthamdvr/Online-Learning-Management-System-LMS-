DROP DATABASE IF EXISTS learning_portal;
CREATE DATABASE learning_portal;
USE learning_portal;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) DEFAULT 0.00,
    image VARCHAR(255) DEFAULT 'default_course.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Enrollments Table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Insert Dummy Admin
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); 
-- Password is 'password'

-- Insert Dummy Courses
INSERT INTO courses (title, description, instructor, price, image) VALUES 
('Introduction to PHP', 'Learn the basics of PHP programming.', 'John Doe', 0.00, 'php.jpg'),
('Web Development with Bootstrap', 'Master responsive web design using Bootstrap.', 'Jane Smith', 49.99, 'bootstrap.jpg'),
('Advanced MySQL', 'Deep dive into database management and optimization.', 'Alice Johnson', 29.99, 'mysql.jpg');

-- Modules Table
CREATE TABLE IF NOT EXISTS modules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Lessons Table
CREATE TABLE IF NOT EXISTS lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    module_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    type ENUM('video', 'text', 'quiz') DEFAULT 'video',
    content TEXT, -- Video URL or Text Content
    duration VARCHAR(50) DEFAULT '10:00',
    sort_order INT DEFAULT 0,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

-- Quizzes Table
CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT, -- If connected to a specific lesson/module
    title VARCHAR(255) NOT NULL,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- Quiz Questions
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_option CHAR(1) NOT NULL, -- 'a', 'b', 'c', 'd'
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- Quiz Results
CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- Lesson Completions Table
CREATE TABLE IF NOT EXISTS lesson_completions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_completion (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- Seed Modules and Lessons for PHP Course (ID: 1)
INSERT INTO modules (course_id, title, sort_order) VALUES 
(1, 'Getting Started', 1),
(1, 'Control Structures', 2);

-- Insert Lessons for Module 1
INSERT INTO lessons (module_id, title, type, content, duration, sort_order) VALUES 
(1, 'What is PHP?', 'video', 'https://www.youtube.com/embed/OK_JCtrrv-c', '05:30', 1),
(1, 'Installation & Setup', 'video', 'https://www.youtube.com/embed/a7_WFUlFS94', '10:00', 2),
(1, 'PHP Syntax', 'text', 'PHP code is executed on the server, and the plain HTML result is sent to the browser.', '5 mins', 3);

-- Insert Quiz for PHP Course
INSERT INTO lessons (module_id, title, type, content, duration, sort_order) VALUES 
(2, 'PHP Basics Quiz', 'quiz', NULL, '10 questions', 1);

-- Get ID of the quiz lesson we just inserted is tricky in SQL script without vars, 
-- but we know auto_inc. Let's assume ID 4 for the quiz lesson.
INSERT INTO quizzes (lesson_id, title) VALUES (4, 'PHP Basics Quiz');

INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option) VALUES 
(1, 'What does PHP stand for?', 'Personal Home Page', 'Private Home Page', 'PHP: Hypertext Preprocessor', 'Public Hypertext Preprocessor', 'c'),
(1, 'How do you write "Hello World" in PHP?', 'echo "Hello World";', 'Document.Write("Hello World");', '"Hello World";', 'print_f("Hello World");', 'a'),
(1, 'All variables in PHP start with which symbol?', '&', '!', '$', '@', 'c');
