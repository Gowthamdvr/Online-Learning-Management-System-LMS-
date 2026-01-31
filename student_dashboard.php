<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
include 'includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

require_once 'classes/Course.php';
$courseObj = new Course($pdo);

$user_id = $_SESSION['user_id'];
$enrolled_courses = $courseObj->getEnrolledCourses($user_id);
?>

<div class="container mb-5">
    <h2 class="mb-4">My Dashboard <small class="text-muted fs-5">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</small></h2>

    <?php if (count($enrolled_courses) > 0): ?>
        <div class="row">
            <?php foreach ($enrolled_courses as $course): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="assets/images/<?php echo $course['image']; ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="<?php echo htmlspecialchars($course['title']); ?>" onerror="this.src='https://via.placeholder.com/200x200?text=Course'">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                                <p class="card-text text-muted mb-1"><small>Instructor: <?php echo htmlspecialchars($course['instructor']); ?></small></p>
                                <p class="card-text text-muted mb-3"><small>Enrolled: <?php echo date('M d, Y', strtotime($course['enrollment_date'])); ?></small></p>
                                
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between">
                                        <span class="small">Progress</span>
                                        <span class="small fw-bold"><?php echo $course['progress']; ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $course['progress']; ?>%;" aria-valuenow="<?php echo $course['progress']; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                
                                <a href="course_learning.php?course_id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm mt-2">Continue Learning</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center py-5">
            <h4>You haven't enrolled in any courses yet.</h4>
            <p>Browse our catalog and start learning today!</p>
            <a href="courses.php" class="btn btn-primary">Browse Courses</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
