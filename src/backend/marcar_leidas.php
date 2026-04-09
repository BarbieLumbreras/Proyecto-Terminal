<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$hostname = 'localhost';
$dbname = 'terminal';
$username = 'admin';
$password = 'LUMBRERAS11';

$conn = new mysqli($hostname, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión']);
    exit;
}

$usuario = $_SESSION['username'];
$sql = "UPDATE notificaciones SET leido = 1 WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al marcar como leídas']);
}
