#!/bin/bash

# Script para monitoreo del sistema
PROJECT_DIR="/var/www/html/so/proyecto-terminal"
LOG_FILE="$PROJECT_DIR/scripts/monitor.log"

# Función para loggear mensajes
log_message() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') - $1" >> "$LOG_FILE"
}

# Verificar si Apache está funcionando
if systemctl is-active --quiet apache2; then
    log_message "Apache está funcionando correctamente"
else
    log_message "ERROR: Apache no está funcionando. Intentando reiniciar..."
    systemctl restart apache2
    if systemctl is-active --quiet apache2; then
        log_message "Apache reiniciado correctamente"
    else
        log_message "ERROR: No se pudo reiniciar Apache"
    fi
fi

# Verificar base de datos
if mysqladmin ping -u admin -pLUMBREAS11 --silent; then
    log_message "Base de datos funcionando correctamente"
else
    log_message "ERROR: Base de datos no responde. Intentando reiniciar..."
    systemctl restart mariadb
fi

# Verificar espacio en disco
DISK_USAGE=$(df -h / | awk 'NR==2 {print $5}' | tr -d '%')
if [ "$DISK_USAGE" -gt 90 ]; then
    log_message "ADVERTENCIA: Espacio en disco crítico (${DISK_USAGE}%)"
fi

# Verificar uso de CPU
CPU_USAGE=$(top -bn1 | grep "Cpu(s)" | awk '{print $2 + $4}')
if (( $(echo "$CPU_USAGE > 80" | bc -l) )); then
    log_message "ADVERTENCIA: Uso de CPU alto (${CPU_USAGE}%)"
fi

# Verificar uso de memoria
MEM_USAGE=$(free | grep Mem | awk '{print $3/$2 * 100.0}')
if (( $(echo "$MEM_USAGE > 80" | bc -l) )); then
    log_message "ADVERTENCIA: Uso de memoria alto (${MEM_USAGE}%)"
fi

# Verificar archivos de log (tamaño)
find "$PROJECT_DIR/backend/logs" -type f -name "*.log" -size +100M | while read log_file; do
    log_message "ADVERTENCIA: Archivo de log grande: $log_file"
done

exit 0
