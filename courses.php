<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
include 'includes/header.php';

require_once 'classes/Course.php';
$courseObj = new Course($pdo);

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$courses = $courseObj->getAll(null, $search);
?>

<div class="container mb-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2>Course Catalog</h2>
        </div>
        <div class="col-md-6">
            <form class="d-flex" action="courses.php" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="Search courses..." value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-primary" type="submit">Search</button>
                <?php if ($search): ?>
                    <a href="courses.php" class="btn btn-secondary ms-2">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if (count($courses) > 0): ?>
        <div class="row">
            <?php foreach ($courses as $course): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm course-card">
                    <img src="assets/images/<?php echo $course['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>" onerror="this.src='https://via.placeholder.com/300x200?text=Course+Image'">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                        <p class="card-text text-muted"><?php echo substr(htmlspecialchars($course['description']), 0, 100); ?>...</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">$<?php echo $course['price']; ?></span>
                            <a href="course_details.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            No courses found. Try a different search query.
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
