<?php
class Module {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getByCourse($courseId) {
        $stmt = $this->pdo->prepare("SELECT * FROM modules WHERE course_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }

    public function getLessons($moduleId) {
        $stmt = $this->pdo->prepare("SELECT * FROM lessons WHERE module_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$moduleId]);
        return $stmt->fetchAll();
    }

    public function addModule($courseId, $title) {
        $stmt = $this->pdo->prepare("INSERT INTO modules (course_id, title) VALUES (?, ?)");
        return $stmt->execute([$courseId, $title]);
    }

    public function addLesson($moduleId, $title, $type, $content = null, $videoUrl = null, $duration = null) {
        $stmt = $this->pdo->prepare("INSERT INTO lessons (module_id, title, type, content, video_url, duration) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$moduleId, $title, $type, $content, $videoUrl, $duration]);
    }
}
?>
