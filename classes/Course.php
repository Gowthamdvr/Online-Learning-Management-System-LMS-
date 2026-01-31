<?php
class Course {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($limit = null, $search = '') {
        $sql = "SELECT * FROM courses";
        $params = [];

        if (!empty($search)) {
            $sql .= " WHERE title LIKE ? OR description LIKE ?";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY created_at DESC";

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getRandomFeatured($limit = 3) {
        $stmt = $this->pdo->prepare("SELECT * FROM courses ORDER BY RAND() LIMIT " . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function isEnrolled($userId, $courseId) {
        $stmt = $this->pdo->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$userId, $courseId]);
        return $stmt->rowCount() > 0;
    }

    public function enroll($userId, $courseId) {
        if ($this->isEnrolled($userId, $courseId)) {
            return "Already enrolled";
        }
        
        $stmt = $this->pdo->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        if ($stmt->execute([$userId, $courseId])) {
            return true;
        }
        return false;
    }

    public function getEnrolledCourses($userId) {
        $sql = "SELECT c.*, e.enrollment_date, e.progress 
                FROM courses c 
                JOIN enrollments e ON c.id = e.course_id 
                WHERE e.user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function addCourse($title, $description, $instructor, $price, $image = 'default_course.jpg') {
        $stmt = $this->pdo->prepare("INSERT INTO courses (title, description, instructor, price, image) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $instructor, $price, $image])) {
            return true;
        }
        return false;
    }

    public function markLessonComplete($userId, $lessonId) {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO lesson_completions (user_id, lesson_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $lessonId]);
    }

    public function updateProgress($userId, $courseId) {
        // Get total lessons
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM lessons l 
                               JOIN modules m ON l.module_id = m.id 
                               WHERE m.course_id = ?");
        $stmt->execute([$courseId]);
        $totalLessons = $stmt->fetchColumn();

        // Get completed lessons
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM lesson_completions lc 
                               JOIN lessons l ON lc.lesson_id = l.id 
                               JOIN modules m ON l.module_id = m.id 
                               WHERE lc.user_id = ? AND m.course_id = ?");
        $stmt->execute([$userId, $courseId]);
        $completedLessons = $stmt->fetchColumn();

        $progress = ($totalLessons > 0) ? round(($completedLessons / $totalLessons) * 100) : 0;

        // Update progress
        $stmt = $this->pdo->prepare("UPDATE enrollments SET progress = ? WHERE user_id = ? AND course_id = ?");
        return $stmt->execute([$progress, $userId, $courseId]);
    }

    public function addMaterial($courseId, $title, $filePath, $fileType) {
        $stmt = $this->pdo->prepare("INSERT INTO course_materials (course_id, title, file_path, file_type) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$courseId, $title, $filePath, $fileType]);
    }

    public function getMaterials($courseId) {
        $stmt = $this->pdo->prepare("SELECT * FROM course_materials WHERE course_id = ? ORDER BY uploaded_at DESC");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }

    public function addFeedback($courseId, $userId, $rating, $comment) {
        $stmt = $this->pdo->prepare("INSERT INTO course_feedback (course_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$courseId, $userId, $rating, $comment]);
    }

    public function getFeedback($courseId) {
        $stmt = $this->pdo->prepare("SELECT f.*, u.username FROM course_feedback f JOIN users u ON f.user_id = u.id WHERE f.course_id = ? ORDER BY f.created_at DESC");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }
}
?>
