<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../backend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gráficas del Sistema</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            --border-color: #2c2c2c;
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

        /* User panel */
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

        .main-content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
        }

        .page-header {
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }
        
        
        .refresh-data {
            display: flex;
            align-items: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        
        .last-update {
            margin-right: 10px;
        }
        
        .refresh-btn {
            background: none;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            border-radius: 4px;
            padding: 4px 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .refresh-btn:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--text-primary);
        }

        /* Cards */
        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background-color: rgba(76, 175, 80, 0.1);
            border-bottom: 1px solid var(--border-color);
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            margin: 0;
            color: var(--accent);
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }

        .card-title i {
            margin-right: 10px;
        }

        .card-body {
            padding: 20px;
        }

        .chart-container {
            width: 100%;
            height: 250px; 
            position: relative;
        }
        
        .system-info {
            background-color: var(--bg-card);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .system-info-header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
        }
        
        .system-info-title {
            font-size: 1.1rem;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .system-info-title i {
            margin-right: 10px;
            color: var(--accent);
        }

        .system-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .system-info-item {
            background-color: rgba(255, 255, 255, 0.03);
            padding: 15px;
            border-radius: 8px;
        }

        .system-info-label {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-bottom: 5px;
        }

        .system-info-value {
            font-size: 1.1rem;
            font-weight: 500;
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
        
        @media (max-width: 767px) {
            .system-info-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .refresh-data {
                margin-top: 10px;
            }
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
            <a href="graficas.php" class="active">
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

<!-- Main content -->
<div class="main-content">
    <div class="page-header">
        <h2>Gráficas del Sistema</h2>
        <div class="refresh-data">
            <span class="last-update">Última actualización: <span id="lastUpdateTime">-</span></span>
            <button class="refresh-btn" onclick="forceUpdate()">
                <i class="fas fa-sync-alt me-1"></i> Actualizar
            </button>
        </div>
    </div>
    
    <!-- System info section -->
    <div class="system-info">
        <div class="system-info-header">
            <h3 class="system-info-title"><i class="fas fa-server"></i>Información del Sistema</h3>
        </div>
        <div class="system-info-grid">
            <div class="system-info-item">
                <div class="system-info-label">Hostname</div>
                <div class="system-info-value"><?php echo gethostname(); ?></div>
            </div>
            <div class="system-info-item">
                <div class="system-info-label">Sistema Operativo</div>
                <div class="system-info-value"><?php echo php_uname('s') . ' ' . php_uname('r'); ?></div>
            </div>
            <div class="system-info-item">
                <div class="system-info-label">Tiempo Activo</div>
                <div class="system-info-value" id="uptimeValue">Cargando...</div>
            </div>
            <div class="system-info-item">
                <div class="system-info-label">Carga del Sistema</div>
                <div class="system-info-value" id="loadValue">Cargando...</div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- CPU Card -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-microchip"></i> Uso de CPU
                    </h3>
                    <span id="cpuValue">0%</span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="cpuChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- RAM Card -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-memory"></i> Uso de RAM
                    </h3>
                    <span id="ramValue">0%</span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="ramChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Disk Card -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-hdd"></i> Espacio en Disco
                    </h3>
                    <span id="diskValue">0%</span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="diskChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Network Card -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-network-wired"></i> Tráfico de Red
                    </h3>
                    <span id="networkValue">0 KB/s</span>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="networkChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Global variables
let cpuChart, ramChart, diskChart, networkChart;
let timeLabels = [];
let cpuData = [];
let ramData = [];
let diskData = [];
let networkRxData = [];
let networkTxData = [];
let lastNetworkValues = { rx: 0, tx: 0 };
const MAX_DATA_POINTS = 20;

// Initialize empty arrays
for (let i = 0; i < MAX_DATA_POINTS; i++) {
    timeLabels.push('');
    cpuData.push(0);
    ramData.push(0);
    diskData.push(0);
    networkRxData.push(0);
    networkTxData.push(0);
}

// Chart configuration
const chartConfig = {
    responsive: true,
    maintainAspectRatio: false,
    animation: {
        duration: 750,
        easing: 'easeOutQuad'
    },
    scales: {
        y: { 
            beginAtZero: true,
            max: 100,
            grid: {
                color: 'rgba(255, 255, 255, 0.1)'
            },
            ticks: {
                color: '#a0a0a0'
            }
        },
        x: { 
            grid: {
                color: 'rgba(255, 255, 255, 0.1)'
            },
            ticks: {
                color: '#a0a0a0'
            }
        }
    },
    plugins: {
        legend: {
            display: false
        }
    },
    elements: {
        line: {
            tension: 0.4
        },
        point: {
            radius: 0,
            hitRadius: 10,
            hoverRadius: 5
        }
    }
};

// Function to initialize charts
function initCharts() {
    // CPU Chart
    cpuChart = new Chart(document.getElementById('cpuChart'), {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [{
                data: cpuData,
                borderColor: '#36b9cc',
                backgroundColor: 'rgba(54, 185, 204, 0.1)',
                fill: true
            }]
        },
        options: chartConfig
    });

    // RAM Chart
    ramChart = new Chart(document.getElementById('ramChart'), {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [{
                data: ramData,
                borderColor: '#1cc88a',
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                fill: true
            }]
        },
        options: chartConfig
    });

    // Disk Chart
    diskChart = new Chart(document.getElementById('diskChart'), {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [{
                data: diskData,
                borderColor: '#f6c23e',
                backgroundColor: 'rgba(246, 194, 62, 0.1)',
                fill: true
            }]
        },
        options: chartConfig
    });

    // Network Chart
    networkChart = new Chart(document.getElementById('networkChart'), {
        type: 'line',
        data: {
            labels: timeLabels,
            datasets: [
                {
                    label: 'Entrada',
                    data: networkRxData,
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    fill: true
                },
                {
                    label: 'Salida',
                    data: networkTxData,
                    borderColor: '#e74a3b',
                    backgroundColor: 'rgba(231, 74, 59, 0.1)',
                    fill: true
                }
            ]
        },
        options: {
            ...chartConfig,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: '#a0a0a0'
                    }
                }
            }
        }
    });
}

// Function to update charts with new data
function updateCharts() {
    // Get current time
    const now = new Date();
    const timeLabel = now.getHours().toString().padStart(2, '0') + ':' + 
                      now.getMinutes().toString().padStart(2, '0') + ':' + 
                      now.getSeconds().toString().padStart(2, '0');
    
    // Update last update time display
    document.getElementById('lastUpdateTime').textContent = timeLabel;
    
    // Fetch new data
    fetch('actualizar_datos.php')
        .then(response => response.json())
        .then(data => {
            // Calculate network speeds
            let rxSpeed = 0;
            let txSpeed = 0;
            
            if (lastNetworkValues.rx > 0 && lastNetworkValues.tx > 0) {
                rxSpeed = Math.max(0, (data.netRx - lastNetworkValues.rx) / 1024); // KB/s
                txSpeed = Math.max(0, (data.netTx - lastNetworkValues.tx) / 1024); // KB/s
            }
            
            lastNetworkValues.rx = data.netRx;
            lastNetworkValues.tx = data.netTx;
            
            // Update data arrays
            cpuData.push(data.cpu);
            cpuData.shift();
            
            ramData.push(data.ram);
            ramData.shift();
            
            diskData.push(data.disk);
            diskData.shift();
            
            networkRxData.push(rxSpeed);
            networkRxData.shift();
            
            networkTxData.push(txSpeed);
            networkTxData.shift();
            
            // Update time labels
            timeLabels.push(timeLabel);
            timeLabels.shift();
            
            // Update charts
            cpuChart.update();
            ramChart.update();
            diskChart.update();
            networkChart.update();
            
            // Update display values
            document.getElementById('cpuValue').textContent = data.cpu + '%';
            document.getElementById('ramValue').textContent = data.ram + '%';
            document.getElementById('diskValue').textContent = data.disk + '%';
            document.getElementById('networkValue').textContent = 
                `↓ ${rxSpeed.toFixed(2)} KB/s | ↑ ${txSpeed.toFixed(2)} KB/s`;
                
            // Update system info
            document.getElementById('uptimeValue').textContent = data.uptime.formatted;
            document.getElementById('loadValue').textContent = 
                `${data.load['1min'].toFixed(2)}, ${data.load['5min'].toFixed(2)}, ${data.load['15min'].toFixed(2)}`;
        })
        .catch(error => {
            console.error('Error fetching data:', error);
            document.getElementById('lastUpdateTime').textContent = 'Error';
        });
}

// Function to force update
function forceUpdate() {
    const refreshBtn = document.querySelector('.refresh-btn i');
    refreshBtn.classList.add('fa-spin');
    updateCharts();
    setTimeout(() => {
        refreshBtn.classList.remove('fa-spin');
    }, 1000);
}

// Wait for window to load fully
window.addEventListener('load', function() {
    console.log('Window loaded, initializing charts...');
    
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded!');
        alert('Error: Chart.js library could not be loaded. Please check your internet connection.');
        return;
    }
    
    try {
        // Initialize charts
        initCharts();
        console.log('Charts initialized successfully');
        
        // Initial update
        updateCharts();
        
        // Set interval for periodic updates (every 2 seconds)
        setInterval(updateCharts, 2000);
        
    } catch (error) {
        console.error('Error during initialization:', error);
        alert('Error initializing charts: ' + error.message);
    }
});
</script>

</body>
</html>