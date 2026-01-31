<?php
include 'includes/db.php';
$pdo = Database::getInstance()->getConnection();
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section text-white p-5 rounded position-relative d-flex align-items-center" style="min-height: 500px; margin-top: -1.5rem; margin-bottom: 3rem; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80') center/cover;">
    <div class="container text-center position-relative z-index-1">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown">Unlock Your Potential</h1>
        <p class="lead mb-4 fs-4 animate__animated animate__fadeInUp">Interactive Video Lessons & Real-time Quizzes to Master Any Skill.</p>
        <div class="animate__animated animate__fadeInUp animate__delay-1s">
            <a href="courses.php" class="btn btn-primary btn-lg px-5 me-2 rounded-pill shadow-lg">Start Learning Now</a>
            <a href="register.php" class="btn btn-outline-light btn-lg px-5 rounded-pill">Join for Free</a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container mb-5">
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div class="p-4 bg-white shadow-sm rounded h-100">
                <i class="fas fa-video fa-3x text-primary mb-3"></i>
                <h5>HD Video Lessons</h5>
                <p class="text-muted small">Learn with high-quality video content from experts.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 bg-white shadow-sm rounded h-100">
                <i class="fas fa-clipboard-check fa-3x text-success mb-3"></i>
                <h5>Interactive Quizzes</h5>
                <p class="text-muted small">Test your knowledge with instant feedback.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 bg-white shadow-sm rounded h-100">
                <i class="fas fa-certificate fa-3x text-warning mb-3"></i>
                <h5>Certified Learning</h5>
                <p class="text-muted small">Earn certificates to showcase your achievements.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 bg-white shadow-sm rounded h-100">
                <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                <h5>Learn Anywhere</h5>
                <p class="text-muted small">Access courses on mobile, tablet, or desktop.</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Courses Section -->
<div class="container mb-5">
    <h2 class="text-center mb-5 fw-bold"><span class="text-primary border-bottom border-3 border-primary pb-2">Top Rated Courses</span></h2>
    <div class="row">
        <?php
        require_once 'classes/Course.php';
        $courseObj = new Course($pdo);
        $courses = $courseObj->getRandomFeatured(3);
        
        foreach ($courses as $course):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm course-card border-0 hover-lift">
                <div class="position-relative">
                    <img src="assets/images/<?php echo $course['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>" onerror="this.src='https://via.placeholder.com/300x200?text=Course+Image'">
                    <span class="position-absolute top-0 end-0 bg-success text-white px-3 py-1 m-2 rounded-pill small fw-bold">Best Seller</span>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($course['title']); ?></h5>
                    <div class="mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary"><i class="fas fa-video"></i> Video Lessons</span>
                        <span class="badge bg-warning bg-opacity-10 text-warning"><i class="fas fa-clipboard-check"></i> Quizzes</span>
                    </div>
                    <p class="card-text text-muted small flex-grow-1"><?php echo substr(htmlspecialchars($course['description']), 0, 100); ?>...</p>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <span class="fs-5 fw-bold text-dark">$<?php echo $course['price']; ?></span>
                        <a href="course_details.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-primary rounded-pill btn-sm px-4">View Details</a>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 text-muted small d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($course['instructor']); ?></span>
                    <span><i class="fas fa-star text-warning"></i> 4.8</span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="courses.php" class="btn btn-dark btn-lg px-5 rounded-pill shadow">Browse All Courses <i class="fas fa-arrow-right ms-2"></i></a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
