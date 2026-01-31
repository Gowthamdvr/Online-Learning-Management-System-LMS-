<?php
include '../includes/db.php';
$pdo = Database::getInstance()->getConnection();
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $instructor = trim($_POST['instructor']);
    $price = $_POST['price'];
    $image = 'default_course.jpg'; // Simple for now, file upload optional

    // Very basic image handling logic
    // In a real app, handle file upload here

    require_once '../classes/Course.php';
    $courseObj = new Course($pdo);

    if ($courseObj->addCourse($title, $description, $instructor, $price, $image)) {
        $message = '<div class="alert alert-success">Course added successfully! <a href="index.php">Back to Dashboard</a></div>';
    } else {
        $message = '<div class="alert alert-danger">Failed to add course.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4>Add New Course</h4>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Course Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Instructor Name</label>
                            <input type="text" name="instructor" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Course</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
