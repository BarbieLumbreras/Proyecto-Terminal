<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$hostname = 'localhost'; 
$dbname = 'terminal';
$username = 'admin'; 
$password = 'LUMBRERAS11'; 

$conn = new mysqli($hostname, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Error de conexión']);
    exit;
}

$usuario = $_SESSION['username'];
$sql = "SELECT mensaje, icono, tipo, fecha FROM notificaciones WHERE usuario = ? ORDER BY fecha DESC LIMIT 5";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

$notificaciones = [];
while ($row = $result->fetch_assoc()) {
    $notificaciones[] = $row;
}

echo json_encode(['notificaciones' => $notificaciones]);
