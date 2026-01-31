<?php
include 'includes/db.php';
require_once 'classes/Course.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$lesson_id = isset($data['lesson_id']) ? $data['lesson_id'] : null;
$course_id = isset($data['course_id']) ? $data['course_id'] : null;

if (!$lesson_id || !$course_id) {
    echo json_encode(['success' => false, 'message' => 'Missing data']);
    exit();
}

$pdo = Database::getInstance()->getConnection();
$courseObj = new Course($pdo);

try {
    $courseObj->markLessonComplete($user_id, $lesson_id);
    $courseObj->updateProgress($user_id, $course_id);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
