<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


ini_set('session.cookie_lifetime', 0);
session_start();

include '../backend/verificar_sesion.php';
require_once '../database/db_config.php';

if (!isset($_SESSION["username"])) {
    header("Location: ../backend/login.php");
    exit();
}

$inactivity_timeout = 60 * 15;
if (isset($_SESSION['ultima_actividad']) && (time() - $_SESSION['ultima_actividad'] > $inactivity_timeout)) {
    session_unset();
    session_destroy();
    header("Location: ../backend/login.php");
    exit();
}
$_SESSION['ultima_actividad'] = time();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Terminal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            --text-color: #e0e0e0;
            --bg-terminal: #121212;
            --prompt-color: #4CAF50;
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
        
        /* Sidebar estático */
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

        /* User Panel */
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
        
        /* Contenido principal */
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
        
        .page-header h2 {
            color: var(--text-color);
            font-weight: 800;
        }
        
        .page-header p {
            color: var(--text-secondary);
            margin-top: 8px;
        }
        
        /* Terminal */
        .terminal-container {
            flex: 1;
            background-color: var(--bg-card); 
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            padding: 15px;
            border: 1px solid var(--border-color);
        }
        
        .terminal-header {
            background-color: var(--border-color);
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
            padding: 8px 15px;
            text-align: center;
            color: var(--text-secondary);
        }
        
        #terminal {
            background-color: #000000;
            border-radius: 10px;
            border: 1px solid #333;
            height: 400px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        #output {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            white-space: pre-wrap;
            color: var(--text-color);
            font-size: 14px;
            line-height: 1.5;
        }
        
        #commandForm {
            display: flex;
            padding: 10px 15px;
            background-color: var(--bg-terminal);
            border-top: 1px solid var(--border-color);
            align-items: center;
        }
        
        #promptText {
            color: var(--prompt-color);
            margin-right: 10px;
        }
        
        #commandInput {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--prompt-color);
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            outline: none;
        }
        
        .command-output {
            color: var(--prompt-color);
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .command-result {
            color: var(--text-color);
            margin-bottom: 15px;
        }
        
         /* Responsive */
         @media (max-width: 991px) {
            .sidebar {
                width: 70px;
            }
            
            .main-content {
                margin-left: 70px;
                width: calc(100% - 70px);
            }
            .sidebar-menu a span,
            .user-name,
            .logout-btn span {
                display: none;
            }

            
            .sidebar-menu a i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .user-panel {
                display: flex;
                justify-content: center;
                padding: 10px;
            }
            
            .user-avatar {
                margin-right: 0;
            }
            
            .logout-btn {
                justify-content: center;
                padding: 8px;
            }
            
            .logout-btn i {
                margin-right: 0;
            }
        }
    </style>
</head>
<body>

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
            <a href="comandos_terminal.php" class="active">
                <i class="fas fa-terminal"></i>
                <span>Terminal</span>
            </a>
        </li>
        <li>
            <a href="comandos.php" >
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
    <div class="page-header">
        <h2>Terminal</h2>
        <p class="text-secondary">Ejecute comandos del sistema</p>
    </div>
        
        <div class="terminal-container">
            <div class="terminal-header">
                <span><?php echo htmlspecialchars($_SESSION['username']); ?>@terminal:~</span>
            </div>
            
            <div id="terminal">
                <div id="output">Bienvenido a Terminal 
                    Usuario conectado: <?php echo htmlspecialchars($_SESSION['username']); ?>
                </div>
                <div id="commandForm">
                    <span id="promptText"><?php echo htmlspecialchars($_SESSION['username']); ?>@terminal:~$</span>
                    <input type="text" id="commandInput" autofocus>
                </div>
            </div>
        </div>
    </div>

    <script src="terminal.js"></script>
</body>
</html>