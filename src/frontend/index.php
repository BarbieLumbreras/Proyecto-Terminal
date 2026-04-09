<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../backend/login.php");
    echo "La sesión no está iniciada o no hay un usuario logueado.";
    exit();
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

// Obtener notificaciones
$usuario = $_SESSION['username'];
$sqlNotif = "SELECT mensaje, icono, tipo, fecha FROM notificaciones WHERE usuario = ? ORDER BY fecha DESC LIMIT 5";
$stmt = $conn->prepare($sqlNotif);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultadoNotif = $stmt->get_result();

// Contar las notificaciones no leídas
$sqlCount = "SELECT COUNT(*) AS total FROM notificaciones WHERE usuario = ? AND leido = 0";
$stmtCount = $conn->prepare($sqlCount);
$stmtCount->bind_param("s", $_SESSION['username']);
$stmtCount->execute();
$result = $stmtCount->get_result();
$rowCount = $result->fetch_assoc();
$noLeidas = $rowCount['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Index</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-sidebar: #121212;
            --bg-card: #1e1e1e;
            --text-primary: #e0e0e0;
            --text-secondary: #a0a0a0;
            --accent: #4CAF50;
            --accent-hover: #3e8e41;
            --border-color: #2c2c2c;
            --card-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Fira Code', monospace;
            background-color: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 250px;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            padding-top: 20px;
            z-index: 100;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .sidebar-menu {
            padding: 0;
            list-style: none;
            margin-bottom: 30px;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover, 
        .sidebar-menu a.active {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--accent);
            border-left-color: var(--accent);
        }

        .sidebar-menu a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .user-panel {
            padding: 15px 20px;
            background-color: var(--bg-sidebar);
            border-bottom: 1px solid var(--border-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
            color: white;
        }

        .user-name {
            color: var(--text-primary);
            font-weight: 500;
        }

        .logout-btn {
            background-color: rgba(255, 73, 73, 0.1);
            color: #ff4d4d;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            width: 100%;
            text-align: left;
            transition: all 0.3s ease;
            display: block;
            text-decoration: none;
        }

        .logout-btn:hover {
            background-color: rgba(255, 73, 73, 0.2);
        }

        .logout-btn i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            transition: all 0.3s ease;
            width: calc(100% - 250px);
        }

        .page-header {
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }

        .dropdown-menu {
            background-color: var(--bg-sidebar);
            color: var(--text-primary);
            border:none;
        }

        .dropdown-item {
            font-size: 0.85rem;
            padding: 0.35rem 0.75rem;
            line-height: 1.2;
            color: var(--text-primary);
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item small {
            font-size: 0.7rem;
            color: #aaa;
        }

        #notiList .dropdown-item:hover {
            background-color: transparent;
            color: var(--text-primary);
            cursor: default;
        }

        .dropdown-item i {
            font-size: 0.9rem;
            margin-right: 6px;
        }

        .dropdown-header {
            background-color: var(--bg-sidebar);
            color: var(--text-primary);
            border:none;
            padding: 10px 15px;
            font-weight: 500;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        #notiBadge {
            font-size: 0.65rem;
            padding: 2px 6px;
        }

        #notiList {
            max-height: 300px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--accent) transparent;
            background-color: var(--bg-sidebar);
            color: var(--text-primary);
            border: none;
            scrollbar-color: var(--accent) transparent;
        }

        #notiList::-webkit-scrollbar {
            width: 6px;
        }

        #notiList::-webkit-scrollbar-thumb {
            background-color: var(--accent);
            border-radius: 3px;
        }
        #notiList .dropdown-item small {
            color: var(--text-primary);
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-5px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .fade-in {
            animation: fadeIn 0.3s ease;
        }
    </style>
</head>

<body style="background-color: #0a0a0a; color: #e0e0e0;">

<!-- Sidebar -->
<div class="sidebar">
    <!-- Panel de Usuario al principio -->
    <div class="user-panel">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
            </div>
            <div class="user-name">
                <?php echo htmlspecialchars($_SESSION['username']); ?>
            </div>
        </div>
        <a href="../backend/login.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar sesión</span>
        </a>
    </div>
    
    <ul class="sidebar-menu mt-3">
        <li>
            <a href="index.php" class="active">
                <i class="fas fa-home"></i>
                <span>Panel</span>
            </a>
        </li>
        <li>
            <a href="comandos_terminal.php">
                <i class="fas fa-terminal"></i>
                <span>Terminal</span>
            </a>
        </li>
        <li>
            <a href="comandos.php">
                <i class="fas fa-book"></i>
                <span>Comandos</span>
            </a>
        </li>
        <li>
            <a href="graficas.php">
                <i class="fas fa-chart-line"></i>
                <span>Gráficas</span>
            </a>
        </li>
        <li>
            <a href="logs.php">
                <i class="fas fa-file-alt"></i>
                <span>Logs terminal</span>
            </a>
        </li>
        <li>
            <a href="logs_login.php">
                <i class="fas fa-file-alt"></i>
                <span>Logs login</span>
            </a>
        </li>
    </ul>
</div>

<!-- Contenido principal -->

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-0">Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
            <p class="text-secondary mb-0">Panel de control de Terminal</p>
        </div>
        <div class="dropdown">
            <a class="nav-link position-relative" href="#" id="notiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-bell fs-4"></i>
                <?php if ($noLeidas > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger px-2 py-1" id="notiBadge">
                        <?php echo $noLeidas; ?>
                    </span>
                <?php endif; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notiDropdown" id="notificacionesMenu">
                <li class="dropdown-header">Notificaciones</li>
                <div id="notiList" class="noti-scroll-area">
                    <li class="dropdown-item text-center">Cargando notificaciones...</li>
                </div>
            </ul>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let notificacionesCargadas = false;

    document.getElementById('notiDropdown').addEventListener('click', function() {
        if (notificacionesCargadas) return;

        fetch('../backend/marcar_leidas.php', { method: 'POST' })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const badge = document.getElementById('notiBadge');
                if (badge) badge.remove();
            }
            return fetch('../backend/obtener_notificaciones.php');
        })
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById('notiList');
            list.innerHTML = '';

            if (data.notificaciones && data.notificaciones.length > 0) {
                data.notificaciones.forEach(n => {
                    const li = document.createElement('li');
                    li.className = "dropdown-item fade-in";
                    li.innerHTML = `<i class="${n.icono}"></i> ${n.mensaje}<br><small>${n.fecha}</small>`;
                    list.appendChild(li);
                });
            } else {
                list.innerHTML = '<li class="dropdown-item text-center">No hay notificaciones</li>';
            }

            notificacionesCargadas = true;
        });
    });
</script>


</body>
</html>
