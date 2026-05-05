<?php


class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        $servername = "127.0.0.1";
        $username   = "root";
        $password   = "";
        $dbname     = "doctor_appointment_system";

        $this->conn = new mysqli($servername, $username, $password, $dbname);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize a Singleton.");
    }
}


function getDbConnection() {
    return Database::getInstance()->getConnection();
}
?>
