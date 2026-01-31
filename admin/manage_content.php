<?php
include '../includes/db.php';
require_once '../classes/Course.php';
require_once '../classes/Module.php';
require_once '../classes/Quiz.php';

session_start();
$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$courseId = isset($_GET['course_id']) ? $_GET['course_id'] : null;

if (!$courseId) {
    die("Course ID required");
}

$courseObj = new Course($pdo);
$moduleObj = new Module($pdo);
$quizObj = new Quiz($pdo);

$course = $courseObj->getById($courseId);

$message = '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Add Module
    if (isset($_POST['add_module'])) {
        $title = trim($_POST['module_title']);
        if ($moduleObj->addModule($courseId, $title)) {
            $message = '<div class="alert alert-success">Module added!</div>';
        }
    }

    // Add Lesson
    if (isset($_POST['add_lesson'])) {
        $moduleId = $_POST['module_id'];
        $title = trim($_POST['lesson_title']);
        $videoUrl = trim($_POST['video_url']);
        $duration = trim($_POST['duration']);
        
        if ($moduleObj->addLesson($moduleId, $title, 'video', null, $videoUrl, $duration)) {
             $message = '<div class="alert alert-success">Video Lesson added!</div>';
        }
    }

    // Add Quiz
    if (isset($_POST['add_quiz'])) {
        $title = trim($_POST['quiz_title']);
        $quizId = $quizObj->addQuiz($courseId, $title);
        
        if ($quizId) {
             // Add Question
             $question = trim($_POST['question']);
             $optA = trim($_POST['opt_a']);
             $optB = trim($_POST['opt_b']);
             $optC = trim($_POST['opt_c']);
             $optD = trim($_POST['opt_d']);
             $correct = $_POST['correct'];
             
             $quizObj->addQuestion($quizId, $question, $optA, $optB, $optC, $optD, $correct);
             $message = '<div class="alert alert-success">Quiz created!</div>';
        }
    }

    // Add Material (Notes)
    if (isset($_POST['add_material'])) {
        $title = trim($_POST['material_title']);
        $file = $_FILES['material_file'];

        if ($file['error'] == 0) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx', 'txt', 'ppt', 'pptx'];

            if (in_array($ext, $allowed)) {
                $fileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $targetDir = '../assets/materials/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                
                if (move_uploaded_file($file['tmp_name'], $targetDir . $fileName)) {
                    if ($courseObj->addMaterial($courseId, $title, $fileName, $ext)) {
                        $message = '<div class="alert alert-success">Material uploaded successfully!</div>';
                    }
                } else {
                    $message = '<div class="alert alert-danger">Error: Could not save the file.</div>';
                }
            } else {
                $message = '<div class="alert alert-danger">Error: Only PDF, DOC, PPT, TXT files are allowed.</div>';
            }
        }
    }
}

$modules = $moduleObj->getByCourse($courseId);
$materials = $courseObj->getMaterials($courseId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Content - <?php echo htmlspecialchars($course['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Content: <?php echo htmlspecialchars($course['title']); ?></h2>
        <a href="index.php" class="btn btn-secondary">Back to Courses</a>
    </div>

    <?php echo $message; ?>

    <div class="row">
        <!-- Main Content Area -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">Course Curriculum</div>
                <div class="card-body">
                    <?php if (empty($modules)): ?>
                        <p class="text-muted">No modules yet.</p>
                    <?php else: ?>
                        <div class="accordion" id="accordionModules">
                            <?php foreach ($modules as $module): ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading<?php echo $module['id']; ?>">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $module['id']; ?>">
                                            <?php echo htmlspecialchars($module['title']); ?>
                                        </button>
                                    </h2>
                                    <div id="collapse<?php echo $module['id']; ?>" class="accordion-collapse collapse" data-bs-parent="#accordionModules">
                                        <div class="accordion-body">
                                            <!-- List Lessons -->
                                            <?php $lessons = $moduleObj->getLessons($module['id']); ?>
                                            <ul class="list-group mb-3">
                                                <?php foreach ($lessons as $lesson): ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span><i class="fas fa-play-circle text-primary me-2"></i> <?php echo htmlspecialchars($lesson['title']); ?></span>
                                                        <span class="badge bg-secondary"><?php echo $lesson['duration']; ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            
                                            <!-- Add Lesson Form -->
                                            <h6>Add Video Lesson</h6>
                                            <form method="POST" class="row g-2">
                                                <input type="hidden" name="module_id" value="<?php echo $module['id']; ?>">
                                                <div class="col-md-4">
                                                    <input type="text" name="lesson_title" class="form-control form-control-sm" placeholder="Lesson Title" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" name="video_url" class="form-control form-control-sm" placeholder="Video URL (mp4/youtube)" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="text" name="duration" class="form-control form-control-sm" placeholder="Duration (e.g 5:00)" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="submit" name="add_lesson" class="btn btn-sm btn-success w-100">Add</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Course Materials Section -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">Course Materials (Notes, PDFs, Docs)</div>
                <div class="card-body">
                    <?php if (empty($materials)): ?>
                        <p class="text-muted">No materials uploaded yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Uploaded</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($materials as $m): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($m['title']); ?></td>
                                            <td><span class="badge bg-info text-dark"><?php echo strtoupper($m['file_type']); ?></span></td>
                                            <td><small><?php echo date('M d, Y', strtotime($m['uploaded_at'])); ?></small></td>
                                            <td>
                                                <a href="../assets/materials/<?php echo $m['file_path']; ?>" target="_blank" class="btn btn-xs btn-outline-primary py-0">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-md-4">
            <!-- Add Module -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">Add New Section</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Section Title</label>
                            <input type="text" name="module_title" class="form-control" required>
                        </div>
                        <button type="submit" name="add_module" class="btn btn-primary w-100">Create Section</button>
                    </form>
                </div>
            </div>

            <!-- Add Quiz -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">Create Quiz</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-2">
                            <label>Quiz Title</label>
                            <input type="text" name="quiz_title" class="form-control" required>
                        </div>
                        <hr>
                        <h6>Add First Question (Simplification)</h6>
                        <div class="mb-2">
                            <input type="text" name="question" class="form-control form-control-sm" placeholder="Question?" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6"><input type="text" name="opt_a" class="form-control form-control-sm" placeholder="Option A" required></div>
                            <div class="col-6"><input type="text" name="opt_b" class="form-control form-control-sm" placeholder="Option B" required></div>
                            <div class="col-6"><input type="text" name="opt_c" class="form-control form-control-sm" placeholder="Option C" required></div>
                            <div class="col-6"><input type="text" name="opt_d" class="form-control form-control-sm" placeholder="Option D" required></div>
                        </div>
                        <div class="mb-3">
                            <label>Correct Option</label>
                            <select name="correct" class="form-select form-select-sm">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                        <button type="submit" name="add_quiz" class="btn btn-warning w-100">Create Quiz</button>
                    </form>
                </div>
            </div>

            <!-- Add Material Sidebar -->
            <div class="card mb-4 mt-4 shadow-sm">
                <div class="card-header bg-success text-white">Upload Notes/Materials</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Material Title</label>
                            <input type="text" name="material_title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>File (PDF, DOC, etc.)</label>
                            <input type="file" name="material_file" class="form-control" required>
                        </div>
                        <button type="submit" name="add_material" class="btn btn-success w-100">Upload Material</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
