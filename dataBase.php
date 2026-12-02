<?php

class Database {
    private $host = "localhost";
    private $db_name = "ejasyjrp_cetiweb";
    private $username = "ejasyjrp_cetiweb";
    private $password = "77vUu%F8L~4wA1e.";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            error_log("Error de conexion: " . $exception->getMessage());
            return null;
        }

        return $this->conn;
    }
}
?>