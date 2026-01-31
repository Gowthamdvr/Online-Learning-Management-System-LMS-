<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$lesson_id = isset($_GET['lesson_id']) ? $_GET['lesson_id'] : null;

if (!$lesson_id) {
    die("Invalid access.");
}

// Fetch Quiz Info connected to lesson
$quizStmt = $pdo->prepare("SELECT * FROM quizzes WHERE lesson_id = ?");
$quizStmt->execute([$lesson_id]);
$quiz = $quizStmt->fetch();

if (!$quiz) {
    die("Quiz not found for this lesson.");
}

$quiz_id = $quiz['id'];

// Fetch Questions
$qStmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
$qStmt->execute([$quiz_id]);
$questions = $qStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($quiz['title']); ?> - Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .quiz-container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="quiz-container">
        <h2 class="text-center mb-4"><?php echo htmlspecialchars($quiz['title']); ?></h2>
        
        <form action="submit_quiz.php" method="POST">
            <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
            <input type="hidden" name="lesson_id" value="<?php echo $lesson_id; ?>">
            
            <?php foreach ($questions as $index => $q): ?>
                <div class="card mb-3 border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo ($index + 1) . '. ' . htmlspecialchars($q['question']); ?></h5>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $q['id']; ?>" value="a" id="q<?php echo $q['id']; ?>a" required>
                            <label class="form-check-label" for="q<?php echo $q['id']; ?>a"><?php echo htmlspecialchars($q['option_a']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $q['id']; ?>" value="b" id="q<?php echo $q['id']; ?>b">
                            <label class="form-check-label" for="q<?php echo $q['id']; ?>b"><?php echo htmlspecialchars($q['option_b']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $q['id']; ?>" value="c" id="q<?php echo $q['id']; ?>c">
                            <label class="form-check-label" for="q<?php echo $q['id']; ?>c"><?php echo htmlspecialchars($q['option_c']); ?></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="q<?php echo $q['id']; ?>" value="d" id="q<?php echo $q['id']; ?>d">
                            <label class="form-check-label" for="q<?php echo $q['id']; ?>d"><?php echo htmlspecialchars($q['option_d']); ?></label>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5">Submit Answers</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
