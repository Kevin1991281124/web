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