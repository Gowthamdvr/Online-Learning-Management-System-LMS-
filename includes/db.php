<?php
class Database {
    private static $instance = null;
    private $pdo;
    
    private $host = 'localhost';
    private $dbname = 'study';
    private $username = 'root';
    private $password = '';

    public function __construct($includeDbName = true) {
        try {
            $dsn = "mysql:host={$this->host}";
            if ($includeDbName) {
                $dsn .= ";dbname={$this->dbname}";
            }
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance($includeDbName = true) {
        if (self::$instance === null) {
            self::$instance = new Database($includeDbName);
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function getDbName() {
        return $this->dbname;
    }
}

// Global PDO object for backward compatibility (optional, but good for refactoring step-by-step)
// We will replace usage in files, but keeping this assignment shortens the change in other files
// $pdo = Database::getInstance()->getConnection();
?>
