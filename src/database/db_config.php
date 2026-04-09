<?php
// Configuración de la base de datos
$hostname = 'localhost'; 
$dbname = 'terminal';
$username = 'admin'; 
$password = 'LUMBRERAS11'; 

// Conexión a la base de datos
$conn = new mysqli($hostname, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

require_once __DIR__ . '/../backend/Logger.php';


// Crear una instancia global del logger
$logger = new Logger($conn);
?>