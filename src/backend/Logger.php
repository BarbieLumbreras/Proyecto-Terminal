<?php
class Logger {
    private $conn;
    private $logDir;
    private $repositoryDir;
    private $tableName = 'system_logs';
    
    // Niveles de log disponibles
    const DEBUG = 'DEBUG';
    const INFO = 'INFO';
    const WARNING = 'WARNING';
    const ERROR = 'ERROR';
    const CRITICAL = 'CRITICAL';
    
    public function __construct($conn, $logDir = null, $repositoryDir = null) {
        $this->conn = $conn;
        
        // Configurar directorio de logs
        if ($logDir === null) {
            $this->logDir = __DIR__ . '/logs/' . date('Y-m-d');
        } else {
            $this->logDir = $logDir . '/' . date('Y-m-d');
        }
        
        // Configurar directorio de repositorio
        if ($repositoryDir === null) {
            $this->repositoryDir = __DIR__ . '/logs_repository';
        } else {
            $this->repositoryDir = $repositoryDir;
        }
        
        // Crear directorios si no existen
        $this->createDirectories();
        
        // Verificar si existe la tabla de logs
        $this->checkLogTable();
    }
    
    private function createDirectories() {
        // Crear directorio de Logs
        if (!is_dir($this->logDir)) {
            if (!mkdir($this->logDir, 0777, true) && !is_dir($this->logDir)) {
                error_log("No se pudo crear el directorio de logs: $this->logDir");
            }
        }
    
        // Crear directorio de repositorio
        if (!is_dir($this->repositoryDir)) {
            if (!mkdir($this->repositoryDir, 0777, true) && !is_dir($this->repositoryDir)) {
                error_log("No se pudo crear el directorio de repositorio: $this->repositoryDir");
            }
        }
    }
    
    private function checkLogTable() {
        // Verificar si la tabla existe, si no, crearla
        $checkTable = "SHOW TABLES LIKE '{$this->tableName}'";
        $result = $this->conn->query($checkTable);
        
        if ($result->num_rows === 0) {
            $createTable = "CREATE TABLE {$this->tableName} (
                id INT(11) NOT NULL AUTO_INCREMENT,
                timestamp DATETIME NOT NULL,
                level VARCHAR(10) NOT NULL,
                event_type VARCHAR(50) NOT NULL,
                ip VARCHAR(45) NOT NULL,
                username VARCHAR(50) NOT NULL,
                message TEXT NOT NULL,
                PRIMARY KEY (id)
            )";
            
            if (!$this->conn->query($createTable)) {
                die("Error al crear la tabla de logs: " . $this->conn->error);
            }
        }
    }
    
    public function log($level, $eventType, $message, $username = null, $additionalInfo = null) {
        $timestamp = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'];
        
        // Si no se proporciona un nombre de usuario y hay uno en sesión, usarlo
        if ($username === null && isset($_SESSION['username'])) {
            $username = $_SESSION['username'];
        } else if ($username === null) {
            $username = 'sistema';
        }
        
        // Formatear el mensaje para el archivo de log
        $logMessage = sprintf(
            "[%s] [%s] [%s] [IP: %s] [Usuario: %s] %s %s\n",
            $timestamp,
            $level,
            $eventType,
            $ip,
            $username,
            $message,
            $additionalInfo ? "Datos adicionales: " . json_encode($additionalInfo) : ""
        );
        
        // Guardar en archivo
        $this->saveToFile($level, $logMessage);
        
        // Guardar en base de datos
        $this->saveToDatabase($timestamp, $level, $eventType, $ip, $username, $message, $additionalInfo);
        
        // Si es un error o crítico, guardar en repositorio
        if ($level === self::ERROR || $level === self::CRITICAL) {
            $this->saveToRepository($timestamp, $level, $eventType, $ip, $username, $message, $additionalInfo);
        }
    }
    
    private function saveToFile($level, $logMessage) {
        $filename = $this->logDir . '/' . strtolower($level) . '.log';
        file_put_contents($filename, $logMessage, FILE_APPEND);
    }
    
    private function saveToDatabase($timestamp, $level, $eventType, $ip, $username, $message, $additionalInfo) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->tableName} 
                                     (timestamp, level, event_type, ip, username, message, additional_info) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $additionalInfoJson = $additionalInfo ? json_encode($additionalInfo) : null;
        
        $stmt->bind_param('sssssss', 
                         $timestamp, 
                         $level, 
                         $eventType, 
                         $ip, 
                         $username, 
                         $message, 
                         $additionalInfoJson);
        
        if (!$stmt->execute()) {
            // Si hay un error al guardar en la base de datos, guardarlo en un archivo especial
            $errorMsg = sprintf(
                "[%s] ERROR AL GUARDAR LOG EN BD: %s\n",
                date('Y-m-d H:i:s'),
                $stmt->error
            );
            file_put_contents($this->logDir . '/db_errors.log', $errorMsg, FILE_APPEND);
        }
        
        $stmt->close();
    }
    
    private function saveToRepository($timestamp, $level, $eventType, $ip, $username, $message, $additionalInfo) {
        $repoFilename = $this->repositoryDir . '/' . date('Y-m-d') . '_incidents.log';
        
        $repoMessage = sprintf(
            "[%s] [%s] [%s] [IP: %s] [Usuario: %s] %s %s\n",
            $timestamp,
            $level,
            $eventType,
            $ip,
            $username,
            $message,
            $additionalInfo ? "Datos adicionales: " . json_encode($additionalInfo) : ""
        );
        
        file_put_contents($repoFilename, $repoMessage, FILE_APPEND);
    }
    
    // Métodos de conveniencia para cada nivel de log
    public function debug($eventType, $message, $username = null, $additionalInfo = null) {
        $this->log(self::DEBUG, $eventType, $message, $username, $additionalInfo);
    }
    
    public function info($eventType, $message, $username = null, $additionalInfo = null) {
        $this->log(self::INFO, $eventType, $message, $username, $additionalInfo);
    }
    
    public function warning($eventType, $message, $username = null, $additionalInfo = null) {
        $this->log(self::WARNING, $eventType, $message, $username, $additionalInfo);
    }
    
    public function error($eventType, $message, $username = null, $additionalInfo = null) {
        $this->log(self::ERROR, $eventType, $message, $username, $additionalInfo);
    }
    
    public function critical($eventType, $message, $username = null, $additionalInfo = null) {
        $this->log(self::CRITICAL, $eventType, $message, $username, $additionalInfo);
    }
    
    // Obtener todos los logs de un nivel específico
    public function getLogs($level = null, $limit = 100, $offset = 0) {
        $query = "SELECT * FROM {$this->tableName}";
        
        if ($level !== null) {
            $query .= " WHERE level = '$level'";
        }
        
        $query .= " ORDER BY timestamp DESC LIMIT $offset, $limit";
        
        $result = $this->conn->query($query);
        $logs = [];
        
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        
        return $logs;
    }
    
    // Obtener estadísticas de logs
    public function getStats() {
        $stats = [
            'total' => 0,
            'by_level' => [],
            'by_user' => [],
            'by_date' => []
        ];
        
        // Total de logs
        $query = "SELECT COUNT(*) as total FROM {$this->tableName}";
        $result = $this->conn->query($query);
        $stats['total'] = $result->fetch_assoc()['total'];
        
        // Por nivel
        $query = "SELECT level, COUNT(*) as count FROM {$this->tableName} GROUP BY level";
        $result = $this->conn->query($query);
        
        while ($row = $result->fetch_assoc()) {
            $stats['by_level'][$row['level']] = $row['count'];
        }
        
        // Por usuario
        $query = "SELECT username, COUNT(*) as count FROM {$this->tableName} GROUP BY username ORDER BY count DESC LIMIT 10";
        $result = $this->conn->query($query);
        
        while ($row = $result->fetch_assoc()) {
            $stats['by_user'][$row['username']] = $row['count'];
        }
        
        // Por fecha (últimos 7 días)
        $query = "SELECT DATE(timestamp) as date, COUNT(*) as count FROM {$this->tableName} 
                 WHERE timestamp >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                 GROUP BY DATE(timestamp) ORDER BY date";
        $result = $this->conn->query($query);
        
        while ($row = $result->fetch_assoc()) {
            $stats['by_date'][$row['date']] = $row['count'];
        }
        
        return $stats;
    }
}
?>