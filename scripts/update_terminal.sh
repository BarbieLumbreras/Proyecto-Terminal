#!/bin/bash

# Script para actualizar la terminal desde GitLab
PROJECT_DIR="/var/www/html/so/proyecto-terminal"
LOG_FILE="$PROJECT_DIR/scripts/update.log"

# Función para loggear mensajes
log_message() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') - $1" >> "$LOG_FILE"
}

# Cambiar al directorio del proyecto
cd "$PROJECT_DIR" || {
    log_message "ERROR: No se pudo acceder al directorio del proyecto"
    exit 1
}

# Hacer pull desde GitLab
log_message "Iniciando actualización desde GitLab..."
if git pull origin main; then
    log_message "Repositorio actualizado correctamente"
else
    log_message "ERROR: No se pudo actualizar el repositorio"
    exit 1
fi

# Actualizar permisos
chown -R www-data:www-data "$PROJECT_DIR"
log_message "Permisos actualizados"

# Reiniciar servicios si es necesario
systemctl restart apache2
log_message "Apache reiniciado"

log_message "Actualización completada exitosamente"
exit 0
