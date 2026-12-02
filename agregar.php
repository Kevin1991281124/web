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