<?php
require_once 'classUser.php';

class UserDAO {
    private $conn;
    private $table_name = "estudiantes";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create(User $user) {
        if (!$this->conn) {
            return false;
        }

        try {
            $query = "INSERT INTO " . $this->table_name . " 
                      (nombre_completo, numero_registro, correo_electronico, carrera, password) 
                      VALUES (:nombre_completo, :numero_registro, :correo_electronico, :carrera, :password)";

            $stmt = $this->conn->prepare($query);

            $hashedPassword = password_hash($user->password, PASSWORD_BCRYPT);

            $stmt->bindValue(":nombre_completo", htmlspecialchars(strip_tags($user->nombre_completo)));
            $stmt->bindValue(":numero_registro", htmlspecialchars(strip_tags($user->numero_registro)));
            $stmt->bindValue(":correo_electronico", htmlspecialchars(strip_tags($user->correo_electronico)));
            $stmt->bindValue(":carrera", htmlspecialchars(strip_tags($user->carrera)));
            $stmt->bindValue(":password", $hashedPassword);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UserDAO::create: " . $e->getMessage());
            return false;
        }
    }

    public function authenticate($numeroRegistro, $passwordPlano) {
        if (!$this->conn) {
            return false;
        }

        try {
            $query = "SELECT id, nombre_completo, numero_registro, correo_electronico, carrera, password 
                      FROM " . $this->table_name . " 
                      WHERE numero_registro = :numero_registro 
                      LIMIT 1";

            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(":numero_registro", trim($numeroRegistro));
            $stmt->execute();

            $usuario = $stmt->fetch();

            if ($usuario && password_verify($passwordPlano, $usuario['password'])) {
                unset($usuario['password']);
                return $usuario;
            }

            return false;
        } catch (PDOException $e) {
            error_log("Error en UserDAO::authenticate: " . $e->getMessage());
            return false;
        }
    }
}
?>