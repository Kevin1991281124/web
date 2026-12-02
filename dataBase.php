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
```[cite: 3]

### 2. `classUser.php`

```php
<?php

class User {
    public $id;
    public $nombre_completo;
    public $numero_registro;
    public $correo_electronico;
    public $carrera;
    public $password;

    public function __construct(
        $id = null,
        $nombre_completo = null,
        $numero_registro = null,
        $correo_electronico = null,
        $carrera = null,
        $password = null
    ) {
        $this->id = $id;
        $this->nombre_completo = $nombre_completo;
        $this->numero_registro = $numero_registro;
        $this->correo_electronico = $correo_electronico;
        $this->carrera = $carrera;
        $this->password = $password;
    }
}
?>
```[cite: 4]

### 3. `UserDAO.php`

```php
<?php
require_once 'classUser.php';

class UserDAO {
    private $conn;
    private $table_name = "usuarios";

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
```[cite: 2]

### 4. `agregar.php`

```php
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'dataBase.php';
require_once 'classUser.php';
require_once 'UserDAO.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode("error_conexion");
    exit;
}

$userDAO = new UserDAO($db);

$fullname  = trim($_POST['fullname'] ?? '');
$regnumber = trim($_POST['regnumber'] ?? '');
$email     = trim($_POST['email'] ?? '');
$career    = trim($_POST['career'] ?? '');
$password  = $_POST['password'] ?? $regnumber;

if ($fullname === '' || $regnumber === '' || $email === '' || $career === '') {
    echo json_encode("Datos incompletos");
    exit;
}

if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]{3,}$/u', $fullname)) {
    echo json_encode("error");
    exit;
}

if (!preg_match('/^\d{8}$/', $regnumber)) {
    echo json_encode("error");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode("error");
    exit;
}

$newUser = new User(
    null,
    $fullname,
    $regnumber,
    $email,
    $career,
    $password
);

if ($userDAO->create($newUser)) {
    echo json_encode("correcto");
} else {
    echo json_encode("error");
}
?>
```[cite: 5]

### 5. `autenticar.php`

```php
<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'dataBase.php';
require_once 'UserDAO.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo json_encode("Error1");
    exit;
}

$loginUser     = trim($_POST['loginUser'] ?? '');
$loginPassword = $_POST['loginPassword'] ?? '';

if (!preg_match('/^\d{8}$/', $loginUser) || $loginPassword === '') {
    echo json_encode("Error1");
    exit;
}

$userDAO = new UserDAO($db);
$usuario = $userDAO->authenticate($loginUser, $loginPassword);

if ($usuario) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre_completo'];
    $_SESSION['usuario_registro'] = $usuario['numero_registro'];
    $_SESSION['usuario_carrera'] = $usuario['carrera'];
    echo json_encode("Correcto");
} else {
    echo json_encode("NoExiste");
}
?>