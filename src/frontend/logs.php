<?php
// Mostrar errores en desarrollo
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../database/db_config.php'; 

if (!isset($_SESSION['username'])) {
    header("Location: ../backend/login.php");
    exit();
}

$query = "SELECT * FROM system_logs ORDER BY timestamp DESC LIMIT 100";
$result = $conn->query($query);

function getBadge($level) {
    return match(strtoupper($level)) {
        'INFO' => 'info',
        'WARNING' => 'warning',
        'ERROR' => 'danger',
        'CRITICAL' => 'danger',
        'DEBUG' => 'secondary',
    };
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logs Terminal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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
            overflow-y: auto;
            z-index: 100;
            overflow-y:auto;
            transition:all 0.3s ease;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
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
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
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
    border-bottom: 1px solid var(--border-color);
    background-color: var(--bg-sidebar);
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            color: #fff;
            font-weight: bold;
        }

        .user-name {
            font-weight: 500;
            color: var(--text-primary);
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

        .table thead {
            background-color: #222;
            color: #4CAF50;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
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
            <a href="index.php">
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
            <a href="logs.php" class="active">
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
    
<div class="page-header">
        <h2>Logs del Sistema</h2>
        <p class="text-secondary">Visualización de uso y actividad en tiempo real de la terminal</p>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Nivel</th>
                    <th>Evento</th>
                    <th>IP</th>
                    <th>Usuario</th>
                    <th>Mensaje</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['timestamp'] ?></td>
                    <td><span class="badge bg-<?= getBadge($row['level']) ?>"><?= $row['level'] ?></span></td>
                    <td><?= $row['event_type'] ?></td>
                    <td><?= $row['ip'] ?></td>
                    <td><?= $row['username'] ?></td>
                    <td><?= $row['message'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
