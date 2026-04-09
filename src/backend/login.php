<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'telegram_notification.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['logout']) && $_GET['logout'] === 'true') {
    // Cierre de sesión solicitado por cierre de pestaña
    session_destroy();
    exit;
}

// Conexión a la base de datos
$hostname = 'localhost'; 
$dbname = 'terminal';
$username = 'admin'; 
$password = 'LUMBRERAS11'; 

$conn = new mysqli($hostname, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Función para registrar intentos
function registrarIntento($conn, $username, $resultado) {
    $fecha = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];

    if ($resultado == 'FALLIDO') {
        $query = "SELECT id, intentos FROM login_logs 
                 WHERE ip = ? AND resultado = 'FALLIDO' AND username = ? 
                 AND fecha > DATE_SUB(NOW(), INTERVAL 24 HOUR)
                 ORDER BY fecha DESC LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ss', $ip, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $intentos = $row['intentos'] + 1;
            $id = $row['id'];

            $update = "UPDATE login_logs SET intentos = ?, fecha = ? WHERE id = ?";
            $stmt = $conn->prepare($update);
            $stmt->bind_param('isi', $intentos, $fecha, $id);
            $stmt->execute();
            generarArchivoLogs($conn);

            if ($intentos >= 5) {
              enviarNotificacionTelegram("<b>Alerta de seguridad</b>\n\n 
              Usuario: <code>$username</code>\n  
              IP: <code>" . $_SERVER['REMOTE_ADDR'] . "</code>\n 
              Fecha: " . date('Y-m-d H:i:s') . "\n\n<i>
              Múltiples intentos fallidos de inicio de sesión ($intentos intentos)</i>");
                die("Demasiados intentos fallidos. Intente más tarde.");
            }

            return;
        }
    }

    // Insertar nuevo registro
    $query = "INSERT INTO login_logs (fecha, ip, username, resultado) 
              VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssss', $fecha, $ip, $username, $resultado);
    $stmt->execute();
    generarArchivoLogs($conn);
}

function generarArchivoLogs($conn) {
    $ruta_carpeta = __DIR__ . "/logs_login";
    if (!is_dir($ruta_carpeta)){
        mkdir($ruta_carpeta, 0777, true);
    } 
    if (!is_writable($ruta_carpeta)){
        return;
    }

    $archivo = fopen($ruta_carpeta . "/logs.txt", "w");
    $sql = "SELECT * FROM login_logs ORDER BY fecha DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        fwrite($archivo, "==== REGISTRO DE LOGS ====\n\n");
        while ($row = $result->fetch_assoc()) {
            $linea = "ID: {$row['id']} | Fecha: {$row['fecha']} | IP: {$row['ip']} | Usuario: {$row['username']} | Resultado: {$row['resultado']} | Intentos: {$row['intentos']} \n";
            fwrite($archivo, $linea);
        }
    }
    fclose($archivo);
}

// Función para registrar una notificación en la base de datos
function registrarNotificacion($conn, $username) {
  $mensaje = "Nuevo ingreso de usuario: $username";
  $icono = "fas fa-user";
  $tipo = "info"; // Tipo de notificación
  $fecha = date('Y-m-d H:i:s');
  
  // Insertar la notificación en la base de datos
  $stmt = $conn->prepare("INSERT INTO notificaciones (usuario, mensaje, icono, tipo, fecha) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param('sssss', $username, $mensaje, $icono, $tipo, $fecha);
  $stmt->execute();
  
  // Envía una notificación a Telegram
  $ip = $_SERVER['REMOTE_ADDR'];
  $telegramMensaje = "<b>Alerta de Terminal</b>\n\n" .
                     "Usuario: <code>$username</code>\n" .
                     "IP: <code>$ip</code>\n" .
                     "Fecha: <code>$fecha</code>\n\n" .
                     "<i>Se ha iniciado sesión en el sistema de terminal</i>";
  
  enviarNotificacionTelegram($telegramMensaje);
}

// Verificar si se ha enviado el formulario de login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['nombre'];
    $password = $_POST['contraseña'];

    // Consulta para verificar el usuario y la constraseña
    $query = "SELECT password FROM usuarios WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $password == $row['password']) {
        $_SESSION['username'] = $username;
        registrarIntento($conn, $username, 'EXITOSO');
        registrarNotificacion($conn, $username);
        header("Location: ../frontend/index.php");
        exit();
    } else {
        registrarIntento($conn, $username, 'FALLIDO');
        header("Location: login.php?error=true");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * {
        margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      height: 100vh;
      background: #0f0f0f;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    /* Caja del login con animación al entrar */
    .login-box {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(8px);
      color: #fff;
      width: 320px;
      text-align: center;
      animation: fadeInUp 0.6s ease-out;
    }

     /* Animación al entrar el formulario */
     @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px) scale(0.98);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .background-animation {
      position: fixed;
      width: 100%;
      height: 100%;
      overflow: hidden;
      top: 0;
      left: 0;
      z-index: 0;
    }

    .orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.6;
      animation: floatOrb 20s infinite linear;
      mix-blend-mode: screen;
    }

    .orb1 { width: 300px; height: 300px; background: #ff00cc; top: 10%; left: 10%; animation-delay: 0s; }
    .orb2 { width: 400px; height: 400px; background: #00ffcc; bottom: 15%; right: 15%; animation-delay: 5s; }
    .orb3 { width: 350px; height: 350px; background: #0066ff; top: 50%; left: 60%; animation-delay: 10s; }

    @keyframes floatOrb {
      0% { transform: scale(1) translateY(0) rotate(0deg); }
      50% { transform: scale(1.1) translateY(-20px) rotate(180deg); }
      100% { transform: scale(1) translateY(0) rotate(360deg); }
    }

    .login-box {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 16px;
      padding: 40px;
      width: 320px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
      text-align: center;
    }

    .login-box h2 {
        margin-bottom: 25px;
      font-size: 26px;
      font-weight: bold;
    }

    .input-box {
      position: relative;
      margin-bottom: 25px;
    }

    .input-box input {
      width: 100%;
      padding: 12px 40px 12px 15px;
      border: none;
      border-radius: 10px;
      outline: none;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      font-size: 16px;
    }

    .input-box i {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
    }

    .login-box button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #c31432, #240b36);
      border: none;
      border-radius: 10px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .login-box button:hover {
      background: linear-gradient(135deg, #ff416c, #ff4b2b);
    }

    /* Mensaje de error animado */
    .login-box .error {
      position:relative;
      background-color: rgba(255, 0, 0, 0.1);
      border: 1px solid #ff4d4d;
      color: #ff4d4d;
      padding: 10px;
      margin-top: 20px;
      border-radius: 8px;
      animation: slideIn 0.4s ease-out;
      font-size: 15px;
      box-shadow: 0 0 8px rgba(255, 77, 77, 0.4);
    }

    /* Animación del mensaje de error */
    @keyframes slideIn {
      0% {
        opacity: 0;
        transform: translateY(10px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .close-btn {
        position: absolute;
        right: 12px;
        top: 8px;
        cursor: pointer;
        font-weight: bold;
        color: #ff4d4d;
        font-size: 18px;
        transition: color 0.3s ease;
    }

    .close-btn:hover {
        color: #ff0000;
    }

  </style>
</head>
<body>

  <div class="background-animation">
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>
  </div>

  <div class="login-box">
    <h2>Iniciar sesión</h2>
    <form method="POST" action="">
      <div class="input-box">
        <input type="text" name="nombre" placeholder="Usuario" required>
        <i class="fas fa-user"></i>
      </div>
      <div class="input-box">
        <input type="password" name="contraseña" placeholder="Contraseña" required>
        <i class="fas fa-lock"></i>
      </div>
      <button type="submit">Entrar</button>
      <?php if (isset($_GET['error'])): ?>
        <div class="error" id="error-msg">
            <strong>SANTOS GUACAMOLES!!</strong> Usuario o contraseña incorrectos
            <span class="close-btn" onclick="cerrarError()">×</span>
        </div>
   <?php endif; ?>
    </form>
  </div>

  <script>
  function cerrarError() {
    const errorBox = document.getElementById('error-msg');
    if (errorBox) {
      errorBox.style.transition = "opacity 0.5s ease-out";
      errorBox.style.opacity = "0";
      setTimeout(() => {
        errorBox.remove();
      }, 500);
    }
  }

  // Cierre automático después de 4 segundos
  setTimeout(() => {
    cerrarError();
  }, 4000);
</script>


</body>
</html>
