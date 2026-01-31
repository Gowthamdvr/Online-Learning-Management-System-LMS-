<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$quiz_id = $_POST['quiz_id'];
$lesson_id = $_POST['lesson_id'];

// Fetch Correct Answers
$stmt = $pdo->prepare("SELECT id, correct_option FROM quiz_questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // array(id => correct_option)

$score = 0;
$total = count($questions);

foreach ($questions as $id => $correctAcc) {
    if (isset($_POST['q' . $id]) && $_POST['q' . $id] == $correctAcc) {
        $score++;
    }
}

// Save Result
$insertStmt = $pdo->prepare("INSERT INTO quiz_results (user_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
$insertStmt->execute([$user_id, $quiz_id, $score, $total]);

// Mark lesson as complete and update progress
require_once 'classes/Course.php';
$courseObj = new Course($pdo);

// Find course ID to redirect back and update progress
$lStmt = $pdo->prepare("SELECT l.module_id, m.course_id FROM lessons l JOIN modules m ON l.module_id = m.id WHERE l.id = ?");
$lStmt->execute([$lesson_id]);
$navInfo = $lStmt->fetch();
$course_id = $navInfo['course_id'];

$courseObj->markLessonComplete($user_id, $lesson_id);
$courseObj->updateProgress($user_id, $course_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

<div class="card shadow p-5 text-center" style="max-width: 500px;">
    <h1 class="mb-3">Quiz Complete!</h1>
    <h2 class="display-4 text-primary"><?php echo $score; ?> / <?php echo $total; ?></h2>
    <p class="lead mb-4">You have successfully completed the quiz.</p>
    
    <a href="course_learning.php?course_id=<?php echo $course_id; ?>" class="btn btn-success btn-lg">Back to Course</a>
</div>

</body>
</html>
