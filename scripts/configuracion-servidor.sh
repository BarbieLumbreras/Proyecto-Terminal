#!/bin/bash

# =====================================================
# Script de configuración del servidor y GitLab para el proyecto Terminal
# =====================================================

# Colores para mensajes
VERDE='\033[0;32m'
ROJO='\033[0;31m'
AMARILLO='\033[1;33m'
AZUL='\033[0;34m'
NC='\033[0m' # Sin Color

# Función para imprimir mensaje con formato
print_message() {
    echo -e "${AZUL}[INFO]${NC} $1"
}

print_success() {
    echo -e "${VERDE}[ÉXITO]${NC} $1"
}

print_error() {
    echo -e "${ROJO}[ERROR]${NC} $1"
}

print_warning() {
    echo -e "${AMARILLO}[ADVERTENCIA]${NC} $1"
}

# Verificar si se ejecuta como root
if [ "$EUID" -ne 0 ]; then
    print_error "Este script debe ejecutarse como root (sudo)."
    exit 1
fi

# Directorio base del proyecto
BASE_DIR=$(pwd)
print_message "Directorio base del proyecto: $BASE_DIR"

# Verificar si existe el archivo de configuración
CONFIG_FILE="$BASE_DIR/scripts/gitlab_config.conf"
if [ ! -f "$CONFIG_FILE" ]; then
    print_error "No se encuentra el archivo de configuración $CONFIG_FILE"
    print_message "Ejecuta primero el script instalacion.sh"
    exit 1
fi

# Cargar configuración
source "$CONFIG_FILE"

# Verificar que los datos de GitLab estén configurados
if [ -z "$GITLAB_URL" ] || [ -z "$GITLAB_TOKEN" ] || [ -z "$GITLAB_PROJECT_ID" ]; then
    print_error "Por favor, edita el archivo $CONFIG_FILE con tus credenciales de GitLab"
    exit 1
fi

# Crear directorio para cronjobs personalizados
CRON_DIR="/etc/cron.d"
if [ ! -d "$CRON_DIR" ]; then
    mkdir -p "$CRON_DIR"
fi

# Configurar el script de push automático
print_message "Configurando script de push automático..."

PUSH_SCRIPT="$BASE_DIR/scripts/auto_push.sh"

cat > "$PUSH_SCRIPT" << EOF
#!/bin/bash

# Variables de entorno
export GITLAB_URL="$GITLAB_URL"
export GITLAB_TOKEN="$GITLAB_TOKEN"
export GITLAB_PROJECT_ID="$GITLAB_PROJECT_ID"
export GITLAB_BRANCH="$GITLAB_BRANCH"
export PROJECT_DIR="$BASE_DIR"

# Función para registrar mensajes en el log
log_message() {
    echo "\$(date '+%Y-%m-%d %H:%M:%S') - \$1" >> "\$PROJECT_DIR/scripts/auto_push.log"
}

# Directorio de trabajo
cd "\$PROJECT_DIR" || { 
    log_message "Error: No se pudo acceder al directorio \$PROJECT_DIR"; 
    exit 1; 
}

# Verificar si hay cambios
if [ -z "\$(git status --porcelain)" ]; then
    log_message "No hay cambios para hacer commit"
    exit 0
fi

# Verificar configuración de Git
if [ -z "\$(git config --get user.name)" ]; then
    git config --global user.name "Terminal Web Autocommit"
    git config --global user.email "terminal-web@autocommit.local"
    log_message "Configurada identidad de Git"
fi

# Obtener fecha y hora actual
TIMESTAMP=\$(date '+%Y-%m-%d %H:%M:%S')

# Agregar todos los cambios
git add .

# Crear commit con timestamp
git commit -m "Autocommit: \$TIMESTAMP - Actualización automática"

# Configurar credenciales de GitLab para este repositorio si no existen
if [ ! -f ".git/config" ] || ! grep -q "url = https://oauth2:\$GITLAB_TOKEN@\$GITLAB_URL" .git/config; then
    git remote remove origin 2>/dev/null || true
    git remote add origin "https://oauth2:\$GITLAB_TOKEN@\$GITLAB_URL/\$GITLAB_PROJECT_ID.git"
    log_message "Configurado remote con token de acceso"
fi

# Push al repositorio
if git push -u origin "\$GITLAB_BRANCH"; then
    log_message "Push exitoso a GitLab"
else
    log_message "Error: Push fallido a GitLab"
    exit 1
fi

exit 0
EOF

# Hacer el script ejecutable
chmod +x "$PUSH_SCRIPT"
print_success "Script de push automático creado en $PUSH_SCRIPT"

# Crear el script para comprimir logs antiguos
LOGS_BACKUP_SCRIPT="$BASE_DIR/scripts/backup_logs.sh"

cat > "$LOGS_BACKUP_SCRIPT" << EOF
#!/bin/bash

# Variables
PROJECT_DIR="$BASE_DIR"
LOG_DIR="\$PROJECT_DIR/backend/logs"
BACKUP_DIR="\$PROJECT_DIR/backend/logs_repository/backups"
DAYS_OLD=7

# Crear directorio de backup si no existe
mkdir -p "\$BACKUP_DIR"

# Función para registrar mensajes
log_message() {
    echo "\$(date '+%Y-%m-%d %H:%M:%S') - \$1" >> "\$PROJECT_DIR/scripts/backup_logs.log"
}

# Comprimir logs más antiguos que DAYS_OLD días
find "\$LOG_DIR" -type f -name "*.log" -mtime +\$DAYS_OLD | while read logfile; do
    FILENAME=\$(basename "\$logfile")
    TIMESTAMP=\$(date '+%Y%m%d%H%M%S')
    BACKUP_FILE="\$BACKUP_DIR/\${FILENAME%.*}_\$TIMESTAMP.tar.gz"
    
    if tar -czf "\$BACKUP_FILE" -C "\$(dirname "\$logfile")" "\$FILENAME"; then
        log_message "Archivo \$logfile comprimido a \$BACKUP_FILE"
        rm "\$logfile"
        log_message "Archivo original \$logfile eliminado"
    else
        log_message "Error al comprimir \$logfile"
    fi
done

# Eliminar backups más antiguos que 30 días
find "\$BACKUP_DIR" -type f -name "*.tar.gz" -mtime +30 -delete
log_message "Eliminados backups más antiguos que 30 días"

exit 0
EOF

# Hacer el script ejecutable
chmod +x "$LOGS_BACKUP_SCRIPT"
print_success "Script de respaldo de logs creado en $LOGS_BACKUP_SCRIPT"

# Configurar crontab para ejecución automática
print_message "Configurando crontab para ejecución automática..."

CRON_FILE="/etc/cron.d/terminal-web"

cat > "$CRON_FILE" << EOF
# Cron jobs para el proyecto Terminal Web

# Push automático a GitLab cada 2 horas
0 */2 * * * www-data $PUSH_SCRIPT

# Backup de logs antiguos a las 3 AM todos los días
0 3 * * * www-data $LOGS_BACKUP_SCRIPT

# Vaciar y reiniciar logs cada semana (domingo a las 2 AM)
0 2 * * 0 www-data echo "" > $BASE_DIR/backend/logs/db_errors.log

# Mantener alive la sesión (evitar timeouts)
*/15 * * * * www-data touch $BASE_DIR/backend/logs/session_alive
EOF

# Hacer el cron ejecutable
chmod 644 "$CRON_FILE"
print_success "Tarea cron configurada para push automático y mantenimiento."

# Crear directorio git si no existe y configurar
print_message "Configurando repositorio Git local..."

if [ ! -d "$BASE_DIR/.git" ]; then
    cd "$BASE_DIR"
    git init
    git config user.name "Terminal Web Autocommit"
    git config user.email "terminal-web@autocommit.local"
    
    # Crear .gitignore para excluir logs y archivos temporales
    cat > "$BASE_DIR/.gitignore" << EOF
# Logs y archivos temporales
backend/logs/*
backend/logs_repository/*
*.log
*.tmp
*.temp
*.bak

# Archivos de configuración sensibles
scripts/gitlab_config.conf

# Archivos generados por el sistema
.DS_Store
Thumbs.db
EOF

    print_success "Repositorio Git inicializado y .gitignore creado."
    
    # Primer commit
    git add .
    git commit -m "Inicialización del proyecto Terminal Web"
    
    # Configurar remote
    git remote add origin "https://oauth2:$GITLAB_TOKEN@$GITLAB_URL/$GITLAB_PROJECT_ID.git"
    
    print_message "Realizando push inicial..."
    if git push -u origin "$GITLAB_BRANCH"; then
        print_success "Push inicial realizado con éxito."
    else
        print_warning "Push inicial falló. Verifica tus credenciales de GitLab."
    fi
else
    print_message "Repositorio Git ya inicializado. Actualizando configuración..."
    cd "$BASE_DIR"
    git remote remove origin 2>/dev/null || true
    git remote add origin "https://oauth2:$GITLAB_TOKEN@$GITLAB_URL/$GITLAB_PROJECT_ID.git"
    print_success "Remote actualizado."
fi

# Crear script para monitoreo y respaldos automáticos
MONITOR_SCRIPT="$BASE_DIR/scripts/monitor.sh"

cat > "$MONITOR_SCRIPT" << EOF
#!/bin/bash

# Script para monitoreo del sistema
PROJECT_DIR="$BASE_DIR"
LOG_FILE="\$PROJECT_DIR/scripts/monitor.log"

# Función para loggear mensajes
log_message() {
    echo "\$(date '+%Y-%m-%d %H:%M:%S') - \$1" >> "\$LOG_FILE"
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
DISK_USAGE=\$(df -h / | awk 'NR==2 {print \$5}' | tr -d '%')
if [ "\$DISK_USAGE" -gt 90 ]; then
    log_message "ADVERTENCIA: Espacio en disco crítico (\${DISK_USAGE}%)"
fi

# Verificar uso de CPU
CPU_USAGE=\$(top -bn1 | grep "Cpu(s)" | awk '{print \$2 + \$4}')
if (( \$(echo "\$CPU_USAGE > 80" | bc -l) )); then
    log_message "ADVERTENCIA: Uso de CPU alto (\${CPU_USAGE}%)"
fi

# Verificar uso de memoria
MEM_USAGE=\$(free | grep Mem | awk '{print \$3/\$2 * 100.0}')
if (( \$(echo "\$MEM_USAGE > 80" | bc -l) )); then
    log_message "ADVERTENCIA: Uso de memoria alto (\${MEM_USAGE}%)"
fi

# Verificar archivos de log (tamaño)
find "\$PROJECT_DIR/backend/logs" -type f -name "*.log" -size +100M | while read log_file; do
    log_message "ADVERTENCIA: Archivo de log grande: \$log_file"
done

exit 0
EOF

# Hacer el script ejecutable
chmod +x "$MONITOR_SCRIPT"
print_success "Script de monitoreo creado en $MONITOR_SCRIPT"

# Agregar script de monitoreo al crontab
cat >> "$CRON_FILE" << EOF

# Monitoreo del sistema cada 30 minutos
*/30 * * * * root $MONITOR_SCRIPT
EOF

# Crear script para actualizar la terminal desde GitLab
UPDATE_SCRIPT="$BASE_DIR/scripts/update_terminal.sh"

cat > "$UPDATE_SCRIPT" << EOF
#!/bin/bash

# Script para actualizar la terminal desde GitLab
PROJECT_DIR="$BASE_DIR"
LOG_FILE="\$PROJECT_DIR/scripts/update.log"

# Función para loggear mensajes
log_message() {
    echo "\$(date '+%Y-%m-%d %H:%M:%S') - \$1" >> "\$LOG_FILE"
}

# Cambiar al directorio del proyecto
cd "\$PROJECT_DIR" || {
    log_message "ERROR: No se pudo acceder al directorio del proyecto"
    exit 1
}

# Hacer pull desde GitLab
log_message "Iniciando actualización desde GitLab..."
if git pull origin $GITLAB_BRANCH; then
    log_message "Repositorio actualizado correctamente"
else
    log_message "ERROR: No se pudo actualizar el repositorio"
    exit 1
fi

# Actualizar permisos
chown -R www-data:www-data "\$PROJECT_DIR"
log_message "Permisos actualizados"

# Reiniciar servicios si es necesario
systemctl restart apache2
log_message "Apache reiniciado"

log_message "Actualización completada exitosamente"
exit 0
EOF

# Hacer el script ejecutable
chmod +x "$UPDATE_SCRIPT"
print_success "Script de actualización creado en $UPDATE_SCRIPT"

# Mensaje final
cat << EOF

# Verificación final
print_message "Verificando configuración..."
if [ -x "$PUSH_SCRIPT" ] && [ -x "$LOGS_BACKUP_SCRIPT" ] && [ -f "$CRON_FILE" ]; then
    print_success "Configuración completada correctamente."
else
    print_error "Se encontraron problemas en la configuración. Revisa los archivos y permisos."
fi