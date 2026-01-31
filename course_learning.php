<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
// We do not include standard header here to have a custom learning layout
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : null;
$lesson_id = isset($_GET['lesson_id']) ? $_GET['lesson_id'] : null;

if (!$course_id) {
    header("Location: student_dashboard.php");
    exit();
}

// Verify enrollment
$stmt = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);
if ($stmt->rowCount() == 0) {
    die("You are not enrolled in this course.");
}

// Fetch Course Info
$courseStmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$courseStmt->execute([$course_id]);
$course = $courseStmt->fetch();

// Fetch Modules and Lessons
$moduleStmt = $pdo->prepare("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order ASC");
$moduleStmt->execute([$course_id]);
$modules = $moduleStmt->fetchAll();

// If no lesson specified, default to first lesson of first module
if (!$lesson_id && count($modules) > 0) {
    $firstModuleId = $modules[0]['id'];
    $firstLessonStmt = $pdo->prepare("SELECT * FROM lessons WHERE module_id = ? ORDER BY sort_order ASC LIMIT 1");
    $firstLessonStmt->execute([$firstModuleId]);
    $firstLesson = $firstLessonStmt->fetch();
    if ($firstLesson) {
        $lesson_id = $firstLesson['id'];
    }
}

// Fetch Current Lesson
$currentLesson = null;
if ($lesson_id) {
    $lessonStmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
    $lessonStmt->execute([$lesson_id]);
    $currentLesson = $lessonStmt->fetch();
}

// Fetch Completed Lessons for this user
$completedStmt = $pdo->prepare("SELECT lesson_id FROM lesson_completions WHERE user_id = ?");
$completedStmt->execute([$user_id]);
$completedLessons = $completedStmt->fetchAll(PDO::FETCH_COLUMN);

// Find Previous and Next Lesson IDs
$allLessons = [];
foreach ($modules as $m) {
    $stmt = $pdo->prepare("SELECT id FROM lessons WHERE module_id = ? ORDER BY sort_order ASC");
    $stmt->execute([$m['id']]);
    $lessons = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $allLessons = array_merge($allLessons, $lessons);
}

$currentIndex = array_search($lesson_id, $allLessons);
$prevLessonId = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
$nextLessonId = ($currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;

$isCompleted = in_array($lesson_id, $completedLessons);

// Fetch Materials
$materialStmt = $pdo->prepare("SELECT * FROM course_materials WHERE course_id = ? ORDER BY uploaded_at DESC");
$materialStmt->execute([$course_id]);
$materials = $materialStmt->fetchAll();

// Fetch Feedback
$feedbackStmt = $pdo->prepare("SELECT f.*, u.username FROM course_feedback f JOIN users u ON f.user_id = u.id WHERE f.course_id = ? ORDER BY f.created_at DESC");
$feedbackStmt->execute([$course_id]);
$feedbacks = $feedbackStmt->fetchAll();

// Handle Feedback Posting
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_feedback'])) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);
    
    $insStmt = $pdo->prepare("INSERT INTO course_feedback (course_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
    if ($insStmt->execute([$course_id, $user_id, $rating, $comment])) {
        header("Location: course_learning.php?course_id=$course_id&lesson_id=$lesson_id&status=feedback_saved");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $currentLesson ? htmlspecialchars($currentLesson['title']) : 'Course'; ?> - LearnPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { overflow-x: hidden; }
        .sidebar { height: 100vh; overflow-y: auto; border-right: 1px solid #dee2e6; }
        .content-area { height: 100vh; overflow-y: auto; }
        .lesson-link { text-decoration: none; color: #333; display: block; padding: 8px 10px; border-radius: 4px; }
        .lesson-link:hover { background-color: #f8f9fa; }
        .lesson-link.active { background-color: #dc3545; color: white; }
        .module-title { font-size: 0.9rem; font-weight: bold; text-transform: uppercase; color: #6c757d; margin-top: 15px; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="row g-0">
    <!-- Sidebar -->
    <div class="col-md-3 bg-light sidebar p-3 d-none d-md-block">
        <h5 class="mb-4"><a href="student_dashboard.php" class="text-dark text-decoration-none"><i class="fas fa-arrow-left"></i> Back to Dashboard</a></h5>
        <h6 class="fw-bold"><?php echo htmlspecialchars($course['title']); ?></h6>
        <hr>
        
        <?php foreach ($modules as $module): ?>
            <div class="module-title"><?php echo htmlspecialchars($module['title']); ?></div>
            <?php
            $modLessonStmt = $pdo->prepare("SELECT * FROM lessons WHERE module_id = ? ORDER BY sort_order ASC");
            $modLessonStmt->execute([$module['id']]);
            $modLessons = $modLessonStmt->fetchAll();
            ?>
            <div class="list-group list-group-flush mb-2">
                <?php foreach ($modLessons as $l): ?>
                    <?php $l_is_done = in_array($l['id'], $completedLessons); ?>
                    <a href="course_learning.php?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $l['id']; ?>" 
                       class="lesson-link <?php echo ($l['id'] == $lesson_id) ? 'active' : ''; ?>">
                        <i class="fas fa-<?php echo ($l['type'] == 'video') ? 'play-circle' : (($l['type'] == 'quiz') ? 'question-circle' : 'file-alt'); ?> me-2"></i>
                        <?php echo htmlspecialchars($l['title']); ?>
                        <?php if ($l_is_done): ?>
                            <i class="fas fa-check-circle text-success float-end mt-1 ms-2"></i>
                        <?php endif; ?>
                        <small class="float-end text-muted"><?php echo htmlspecialchars($l['duration']); ?></small>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <!-- Course Materials sidebar -->
        <?php if (!empty($materials)): ?>
            <div class="module-title mt-4">Downloadable Materials</div>
            <div class="list-group list-group-flush mb-4">
                <?php foreach ($materials as $m): ?>
                    <a href="assets/materials/<?php echo $m['file_path']; ?>" target="_blank" class="lesson-link">
                        <i class="fas fa-file-<?php echo ($m['file_type'] == 'pdf') ? 'pdf' : 'alt'; ?> text-danger me-2"></i>
                        <?php echo htmlspecialchars($m['title']); ?>
                        <i class="fas fa-download float-end mt-1 text-muted"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Content Area -->
    <div class="col-md-9 content-area p-4">
        <?php if ($currentLesson): ?>
            <h2 class="mb-3"><?php echo htmlspecialchars($currentLesson['title']); ?></h2>
            
            <?php if ($currentLesson['type'] == 'video'): ?>
                <div class="ratio ratio-16x9 mb-4 shadow bg-black rounded">
                    <iframe src="<?php echo htmlspecialchars($currentLesson['content']); ?>" title="Video player" allowfullscreen></iframe>
                </div>
            <?php elseif ($currentLesson['type'] == 'text'): ?>
                <div class="card shadow-sm p-4 mb-4">
                    <?php echo nl2br(htmlspecialchars($currentLesson['content'])); ?>
                </div>
            <?php elseif ($currentLesson['type'] == 'quiz'): ?>
                <div class="card shadow-sm text-center p-5 mb-4">
                    <i class="fas fa-clipboard-check fa-4x text-primary mb-3"></i>
                    <h3>It's Quiz Time!</h3>
                    <p class="lead">Test your knowledge on this module.</p>
                    <a href="take_quiz.php?lesson_id=<?php echo $currentLesson['id']; ?>" class="btn btn-primary btn-lg mt-3">Start Quiz</a>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between mt-4">
                <a href="<?php echo $prevLessonId ? 'course_learning.php?course_id='.$course_id.'&lesson_id='.$prevLessonId : '#'; ?>" 
                   class="btn btn-outline-secondary <?php echo !$prevLessonId ? 'disabled' : ''; ?>">
                    <i class="fas fa-chevron-left me-2"></i> Previous Lesson
                </a>
                
                <?php if ($isCompleted): ?>
                    <button class="btn btn-success" disabled><i class="fas fa-check-double me-2"></i> Completed</button>
                    <?php if ($nextLessonId): ?>
                        <a href="course_learning.php?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $nextLessonId; ?>" class="btn btn-primary">
                            Next Lesson <i class="fas fa-chevron-right ms-2"></i>
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <button id="markCompleteBtn" class="btn btn-primary">
                        Mark as Complete <i class="fas fa-check ms-2"></i>
                    </button>
                <?php endif; ?>
            </div>

            <!-- Feedback Section -->
            <hr class="my-5">
            <div class="row">
                <div class="col-md-7">
                    <h4 class="mb-4">Course Feedback</h4>
                    <?php if (empty($feedbacks)): ?>
                        <p class="text-muted italic">No feedback yet. Be the first to review!</p>
                    <?php else: ?>
                        <?php foreach ($feedbacks as $f): ?>
                            <div class="card mb-3 border-0 bg-light p-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($f['username']); ?></h6>
                                    <div class="text-warning">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $f['rating'] ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="mb-1 small text-muted"><?php echo htmlspecialchars($f['comment']); ?></p>
                                <small class="text-muted" style="font-size: 0.7rem;"><?php echo date('M d, Y', strtotime($f['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="col-md-5">
                    <div class="card shadow-sm p-4 border-0">
                        <h5>Give Feedback</h5>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select shadow-none">
                                    <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                                    <option value="4">⭐⭐⭐⭐ (Good)</option>
                                    <option value="3">⭐⭐⭐ (Average)</option>
                                    <option value="2">⭐⭐ (Poor)</option>
                                    <option value="1">⭐ (Very Poor)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comment</label>
                                <textarea name="comment" class="form-control" rows="3" required placeholder="Tell us what you think..."></textarea>
                            </div>
                            <button type="submit" name="submit_feedback" class="btn btn-dark w-100">Post Review</button>
                        </form>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="alert alert-info py-5 text-center">
                <i class="fas fa-book-reader fa-3x mb-3 text-muted"></i>
                <h4>Ready to start?</h4>
                <p>Select a lesson from the sidebar to begin your learning journey.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const markBtn = document.getElementById('markCompleteBtn');
    if (markBtn) {
        markBtn.addEventListener('click', function() {
            markBtn.disabled = true;
            markBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Marking...';
            
            fetch('mark_lesson_complete.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    lesson_id: <?php echo $lesson_id; ?>,
                    course_id: <?php echo $course_id; ?>
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    markBtn.classList.remove('btn-primary');
                    markBtn.classList.add('btn-success');
                    markBtn.innerHTML = '<i class="fas fa-check-double me-2"></i> Completed';
                    
                    // Optional: show a toast or message
                    setTimeout(() => {
                        window.location.reload();
                    }, 800);
                } else {
                    alert('Error: ' + data.message);
                    markBtn.disabled = false;
                    markBtn.innerHTML = 'Mark as Complete <i class="fas fa-check ms-2"></i>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                markBtn.disabled = false;
                markBtn.innerHTML = 'Mark as Complete <i class="fas fa-check ms-2"></i>';
            });
        });
    }
});
</script>
</body>
</html>
