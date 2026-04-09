<?php
// Se utiliza para mostrar errores en el codigo
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Se inicia la sesión.
session_start();

// Incluir la configuración de base de datos y el logger
require_once 'db_config.php';

// Verificar si hay una sesión activa
if (!isset($_SESSION['username'])) {
    http_response_code(401);
    exit();
}

// Obtener los datos enviados
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || !isset($data['tipo'])) {
    http_response_code(400);
    exit();
}

$tipo = $data['tipo'];
$detalles = isset($data['detalles']) ? $data['detalles'] : null;

// Registrar el evento según su tipo
switch ($tipo) {
    case 'TERMINAL_CARGADA':
        $logger->info('CLIENTE', 'Terminal cargada', $_SESSION['username'], $detalles);
        break;
        
    case 'COMANDO_SELECCIONADO':
        $logger->debug('CLIENTE', 'Comando seleccionado de la lista', $_SESSION['username'], $detalles);
        break;
        
    case 'COMANDO_INGRESADO':
        $logger->debug('CLIENTE', 'Comando ingresado manualmente', $_SESSION['username'], $detalles);
        break;
        
    case 'COMANDO_RESPUESTA':
        // Ya se registra en ejecutar_comandos.php
        break;
        
    case 'COMANDO_ERROR':
        $logger->error('CLIENTE', 'Error al ejecutar comando en cliente', $_SESSION['username'], $detalles);
        break;
        
    case 'TERMINAL_LIMPIADA':
        $logger->debug('CLIENTE', 'Terminal limpiada', $_SESSION['username']);
        break;
        
    case 'SUGERENCIA_SELECCIONADA':
        $logger->debug('CLIENTE', 'Sugerencia de comando seleccionada', $_SESSION['username'], $detalles);
        break;
        
    case 'TERMINAL_CERRADA':
        $logger->info('CLIENTE', 'Terminal cerrada', $_SESSION['username'], $detalles);
        break;
        
    case 'TERMINAL_REDIMENSIONADA':
        $logger->debug('CLIENTE', 'Terminal redimensionada', $_SESSION['username'], $detalles);
        break;
        
    default:
        $logger->debug('CLIENTE', "Evento desconocido: $tipo", $_SESSION['username'], $detalles);
}

// Responder con éxito
http_response_code(200);
echo json_encode(['success' => true]);
?>