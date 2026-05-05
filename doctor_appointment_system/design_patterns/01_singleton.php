<?php
/*
 * Design Pattern: SINGLETON (Creational)
 * Purpose: Ensure a class has only ONE instance and provide a global access point.
 * Project use case: Database connection — we don't want every page opening a new connection.
 */

class Database {
    private static $instance = null;
    private $conn;

    // Private constructor blocks `new Database()` from outside
    private function __construct() {
        // For demo we don't actually connect; in real use:
        // $this->conn = new mysqli("127.0.0.1", "root", "", "doctor_appointment_system");
        $this->conn = "MySQLi connection object";
    }

    // Single global access point
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
            echo "New Database object created.<br>";
        } else {
            echo "Reusing existing Database object.<br>";
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}

// ---------- DEMO ----------
echo "<pre>";
echo "=== Singleton Pattern Demo ===\n\n";

$db1 = Database::getInstance();
$db2 = Database::getInstance();
$db3 = Database::getInstance();

echo "\nAre db1 and db2 the same object? ";
echo ($db1 === $db2) ? "YES" : "NO";
echo "\nAre db2 and db3 the same object? ";
echo ($db2 === $db3) ? "YES" : "NO";
echo "</pre>";
?>
