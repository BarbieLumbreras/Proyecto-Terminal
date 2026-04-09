<?php
// Verificar sesión para mayor seguridad
session_start();
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

// Incluir la configuración de base de datos
require_once '../database/db_config.php';

// Número de registros a obtener (por defecto 10, máximo 50)
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$limit = min(50, max(1, $limit));

// Posibles filtros
$level = isset($_GET['level']) ? $_GET['level'] : null;
$event = isset($_GET['event']) ? $_GET['event'] : null;

try {
    // Construir la consulta SQL
    $query = "SELECT id, timestamp, level, event_type, username, message FROM system_logs";
    $whereConditions = [];
    $params = [];
    $types = "";
    
    if ($level) {
        $whereConditions[] = "level = ?";
        $params[] = $level;
        $types .= "s";
    }
    
    if ($event) {
        $whereConditions[] = "event_type = ?";
        $params[] = $event;
        $types .= "s";
    }
    
    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }
    
    $query .= " ORDER BY timestamp DESC LIMIT ?";
    $params[] = $limit;
    $types .= "i";
    
    // Preparar y ejecutar la consulta
    $stmt = $conn->prepare($query);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Crear un array con los resultados
    $logs = [];
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
    
    // Registrar la consulta de logs
    if (isset($logger)) {
        $logger->debug('MONITOREO', 'Consulta de logs', $_SESSION['username'], [
            'limit' => $limit,
            'level' => $level,
            'event' => $event
        ]);
    }
    
    // Devolver los resultados en formato JSON
    header('Content-Type: application/json');
    echo json_encode($logs);
} catch (Exception $e) {
    // En caso de error
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>