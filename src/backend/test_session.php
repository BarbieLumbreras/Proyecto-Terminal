<?php
// Mostrar información de depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Iniciar sesión
session_start();

// Mostrar información de sesión
echo "<h2>Información de Sesión</h2>";
echo "<p>ID de Sesión: " . session_id() . "</p>";
echo "<p>Nombre de Sesión: " . session_name() . "</p>";
echo "<p>Ruta de guardado de sesiones: " . session_save_path() . "</p>";
echo "<p>Duración de cookie: " . ini_get('session.cookie_lifetime') . "</p>";

// Establecer variable de sesión de prueba
$_SESSION['test'] = "Esta es una sesión de prueba - " . date('Y-m-d H:i:s');

// Mostrar contenido de la sesión
echo "<h2>Contenido de la Sesión</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Mostrar información del servidor
echo "<h2>Información del Servidor</h2>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Script Filename: " . $_SERVER['SCRIPT_FILENAME'] . "</p>";
echo "<p>PHP Self: " . $_SERVER['PHP_SELF'] . "</p>";
echo "<p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>";

// Mostrar rutas de archivos relevantes
echo "<h2>Rutas de archivos relevantes</h2>";
echo "<p>Directorio actual: " . __DIR__ . "</p>";
echo "<p>Archivo actual: " . __FILE__ . "</p>";

// Enlaces de prueba
echo "<h2>Enlaces de Prueba</h2>";
echo "<p><a href='login.php'>Ir a login.php</a></p>";
echo "<p><a href='dashboard.php'>Ir a dashboard.php</a></p>";
echo "<p><a href='comandos_terminal.php'>Ir a comandos_terminal.php</a></p>";