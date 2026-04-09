<?php
session_start();
require_once('../backend/array_commands.php');

if (!isset($_SESSION["username"])) {
    header("Location: ../backend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Comandos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

/* Sidebar */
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

/* Menú */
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

/* Panel de usuario */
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

/* Estilos para comandos */
.commands-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.command-card {
    background-color: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    box-shadow: var(--card-shadow);
    width: 100%;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.command-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.5);
}

.command-header {
    background-color: rgba(76, 175, 80, 0.1);
    padding: 15px;
    border-bottom: 1px solid var(--border-color);
    cursor: pointer;
}

.command-header h3 {
    color: var(--accent);
    margin: 0;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
}

.command-header h3 i {
    margin-left: auto;
    transition: transform 0.3s ease;
}

.command-content {
    padding: 20px;
    display: none;
}

.command-content.active {
    display: block;
}

.command-description,
.command-syntax {
    margin-bottom: 15px;
}

.command-syntax code {
    background-color: #2a2a2a;
    color: #ff9800;
    padding: 5px 10px;
    border-radius: 5px;
    display: inline-block;
    margin-top: 5px;
}

.examples-list {
    background-color: #2a2a2a;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
}

.example-item {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px dashed var(--border-color);
}

.example-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.example-command {
    color: var(--accent);
    background-color: #000;
    padding: 8px 12px;
    border-radius: 5px;
    display: block;
    margin-bottom: 8px;
    overflow-x: auto;
}

.example-description {
    color: var(--text-secondary);
    font-size: 0.9rem;
}

/* Barra de búsqueda */
.search-bar {
    margin-bottom: 25px;
}

.search-input {
    width: 100%;
    padding: 12px 20px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background-color: var(--bg-card);
    color: var(--text-primary);
    font-size: 16px;
}

.search-input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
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

<!-- Sidebar -->
<div class="sidebar">
    <!-- Panel de Usuario -->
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
    
    <!-- Menú -->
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
            <a href="comandos.php" class="active">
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
        <h2>Comandos</h2>
        <p class="text-secondary">Comandos disponibles en la terminal</p>
    </div>
    
    <div class="search-bar">
        <input type="text" id="searchCommand" class="search-input" placeholder="Buscar comandos...">
    </div>
    
    <div class="commands-container">
        <?php foreach($comandos as $cmd => $info): ?>
        <div class="command-card">
            <div class="command-header" onclick="toggleCommand(this)">
                <h3>
                    <i class="fas fa-terminal me-2"></i>
                    <?php echo htmlspecialchars($cmd); ?>
                    <i class="fas fa-chevron-down"></i>
                </h3>
            </div>
            <div class="command-content">
                <div class="command-description">
                    <strong>Descripción:</strong> 
                    <?php echo htmlspecialchars($info['description']); ?>
                </div>
                <div class="command-syntax">
                    <strong>Sintaxis:</strong><br>
                    <code><?php echo htmlspecialchars($info['syntax']); ?></code>
                </div>
                
                <?php if (!empty($info['examples'])): ?>
                <div class="examples-section">
                    <strong>Ejemplos:</strong>
                    <div class="examples-list">
                        <?php foreach($info['examples'] as $example => $description): ?>
                        <div class="example-item">
                            <code class="example-command"><?php echo htmlspecialchars($example); ?></code>
                            <div class="example-description"><?php echo htmlspecialchars($description); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Función para alternar la visibilidad del contenido de los comandos
    function toggleCommand(header) {
        const content = header.nextElementSibling;
        const icon = header.querySelector('.fa-chevron-down');
        
        if (content.classList.contains('active')) {
            content.classList.remove('active');
            icon.style.transform = 'rotate(0deg)';
        } else {
            content.classList.add('active');
            icon.style.transform = 'rotate(180deg)';
        }
    }
    
    // Función de búsqueda de comandos
    document.getElementById('searchCommand').addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        const commandCards = document.querySelectorAll('.command-card');
        
        commandCards.forEach(card => {
            const commandName = card.querySelector('h3').textContent.toLowerCase();
            const commandDescription = card.querySelector('.command-description').textContent.toLowerCase();
            
            if (commandName.includes(searchText) || commandDescription.includes(searchText)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>