<?php
class Quiz {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function addQuiz($courseId, $title) {
        $stmt = $this->pdo->prepare("INSERT INTO quizzes (course_id, title) VALUES (?, ?)");
        if ($stmt->execute([$courseId, $title])) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    public function addQuestion($quizId, $question, $a, $b, $c, $d, $correct) {
        $stmt = $this->pdo->prepare("INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$quizId, $question, $a, $b, $c, $d, $correct]);
    }

    public function getByCourse($courseId) {
        $stmt = $this->pdo->prepare("SELECT * FROM quizzes WHERE course_id = ?");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll();
    }

    public function getQuestions($quizId) {
        $stmt = $this->pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
        $stmt->execute([$quizId]);
        return $stmt->fetchAll();
    }
}
?>
