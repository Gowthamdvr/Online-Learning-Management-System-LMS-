<?php
include '../includes/db.php';
$pdo = Database::getInstance()->getConnection();
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats
$courses_count = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$students_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$enrollments_count = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">LearnPortal Admin</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php">View Site</a>
            <a class="nav-link btn btn-danger btn-sm text-white ms-2" href="../logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Admin Dashboard</h2>
    
    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h3 class="display-4 text-primary"><?php echo $courses_count; ?></h3>
                    <p class="text-muted">Total Courses</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h3 class="display-4 text-success"><?php echo $students_count; ?></h3>
                    <p class="text-muted">Registered Students</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-warning">
                <div class="card-body">
                    <h3 class="display-4 text-warning"><?php echo $enrollments_count; ?></h3>
                    <p class="text-muted">Total Enrollments</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group">
                <a href="index.php" class="list-group-item list-group-item-action active">Dashboard Overview</a>
                <a href="manage_users.php" class="list-group-item list-group-item-action">Manage Users</a>
            </div>
            <div class="d-grid gap-2 mt-3">
                 <a href="add_course.php" class="btn btn-success"><i class="fas fa-plus"></i> Add New Course</a>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Manage Courses</h5>
                </div>
                <div class="card-body">
                     <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Instructor</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
                            while ($row = $stmt->fetch()):
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['instructor']); ?></td>
                                <td>$<?php echo $row['price']; ?></td>
                                <td>
                                    <a href="manage_content.php?course_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white" title="Manage Videos/Quizzes"><i class="fas fa-layer-group"></i></a>
                                    <a href="edit_course.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                    <a href="delete_course.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
