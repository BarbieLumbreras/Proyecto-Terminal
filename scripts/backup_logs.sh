#!/bin/bash

# Variables
PROJECT_DIR="/var/www/html/so/proyecto-terminal"
LOG_DIR="$PROJECT_DIR/backend/logs"
BACKUP_DIR="$PROJECT_DIR/backend/logs_repository/backups"
DAYS_OLD=7

# Crear directorio de backup si no existe
mkdir -p "$BACKUP_DIR"

# Función para registrar mensajes
log_message() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') - $1" >> "$PROJECT_DIR/scripts/backup_logs.log"
}

# Comprimir logs más antiguos que DAYS_OLD días
find "$LOG_DIR" -type f -name "*.log" -mtime +$DAYS_OLD | while read logfile; do
    FILENAME=$(basename "$logfile")
    TIMESTAMP=$(date '+%Y%m%d%H%M%S')
    BACKUP_FILE="$BACKUP_DIR/${FILENAME%.*}_$TIMESTAMP.tar.gz"
    
    if tar -czf "$BACKUP_FILE" -C "$(dirname "$logfile")" "$FILENAME"; then
        log_message "Archivo $logfile comprimido a $BACKUP_FILE"
        rm "$logfile"
        log_message "Archivo original $logfile eliminado"
    else
        log_message "Error al comprimir $logfile"
    fi
done

# Eliminar backups más antiguos que 30 días
find "$BACKUP_DIR" -type f -name "*.tar.gz" -mtime +30 -delete
log_message "Eliminados backups más antiguos que 30 días"

exit 0
