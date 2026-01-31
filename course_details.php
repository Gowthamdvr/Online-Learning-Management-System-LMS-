<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$course_id = $_GET['id'];

require_once 'classes/Course.php';
require_once 'classes/Module.php';

$courseObj = new Course($pdo);
$moduleObj = new Module($pdo);

$course = $courseObj->getById($course_id);

if (!$course) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Course not found!</div></div>";
    include 'includes/footer.php';
    exit();
}

// Enroll Logic
$enroll_message = '';
$is_enrolled = false;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Check if installed
    if ($courseObj->isEnrolled($user_id, $course_id)) {
        $is_enrolled = true;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll'])) {
        if ($is_enrolled) {
            $enroll_message = '<div class="alert alert-info">You are already enrolled in this course.</div>';
        } else {
            if ($courseObj->enroll($user_id, $course_id)) {
                $is_enrolled = true;
                $enroll_message = '<div class="alert alert-success">Successfully enrolled! <a href="student_dashboard.php">Go to Dashboard</a></div>';
            } else {
                $enroll_message = '<div class="alert alert-danger">Enrollment failed. Please try again.</div>';
            }
        }
    }
}
?>

<div class="container mb-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-3"><?php echo htmlspecialchars($course['title']); ?></h1>
            <p class="text-muted"><i class="fas fa-user-tie"></i> Instructor: <?php echo htmlspecialchars($course['instructor']); ?> | <i class="fas fa-calendar-alt"></i> Created: <?php echo date('M d, Y', strtotime($course['created_at'])); ?></p>
            <img src="assets/images/<?php echo $course['image']; ?>" class="img-fluid rounded mb-4 w-100" style="max-height: 400px; object-fit: cover;" alt="<?php echo htmlspecialchars($course['title']); ?>" onerror="this.src='https://via.placeholder.com/800x400?text=Course+Image'">
            
            <h3>Course Description</h3>
            <p class="lead"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
            
            <hr>
            
            <h3>Curriculum</h3>
            <div class="accordion" id="accordionCurriculum">
                <?php
                $modules = $moduleObj->getByCourse($course_id);
                foreach ($modules as $module):
                    $moduleId = $module['id'];
                ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading<?php echo $moduleId; ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $moduleId; ?>" aria-expanded="false" aria-controls="collapse<?php echo $moduleId; ?>">
                            <?php echo htmlspecialchars($module['title']); ?>
                        </button>
                    </h2>
                    <div id="collapse<?php echo $moduleId; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $moduleId; ?>">
                        <div class="accordion-body p-0">
                            <ul class="list-group list-group-flush">
                                <?php
                                $lessons = $moduleObj->getLessons($moduleId);
                                foreach ($lessons as $lesson):
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="fas fa-<?php echo ($lesson['type'] == 'video') ? 'play-circle' : (($lesson['type'] == 'quiz') ? 'question-circle' : 'file-alt'); ?> me-2 text-muted"></i>
                                        <?php echo htmlspecialchars($lesson['title']); ?>
                                    </span>
                                    <span class="badge bg-light text-dark"><?php echo htmlspecialchars($lesson['duration']); ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h2 class="text-success text-center mb-4">$<?php echo $course['price']; ?></h2>
                    
                    <?php echo $enroll_message; ?>

                    <?php if ($is_enrolled): ?>
                        <a href="course_learning.php?course_id=<?php echo $course_id; ?>" class="btn btn-success w-100 btn-lg mb-3">Start Learning</a>
                    <?php elseif (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'student'): ?>
                            <form method="POST">
                                <button type="submit" name="enroll" class="btn btn-primary w-100 btn-lg mb-3">Enroll Now</button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning text-center">Admins cannot enroll.</div>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-primary w-100 btn-lg mb-3">Login to Enroll</a>
                    <?php endif; ?>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="fas fa-video me-2 text-muted"></i> On-demand video</li>
                        <li class="list-group-item"><i class="fas fa-file-download me-2 text-muted"></i> Downloadable resources</li>
                        <li class="list-group-item"><i class="fas fa-mobile-alt me-2 text-muted"></i> Access on mobile and TV</li>
                        <li class="list-group-item"><i class="fas fa-infinity me-2 text-muted"></i> Full lifetime access</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
