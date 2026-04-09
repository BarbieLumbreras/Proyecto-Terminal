#!/bin/bash

# Variables de entorno
export GITLAB_URL="gitlab.com"
export GITLAB_TOKEN="glpat-aguWSUtdnp4iaQN4ni8E"
export GITLAB_PROJECT_ID="https://gitlab.com/barbie-lumbreras/proyecto-terminal"
export GITLAB_BRANCH="main"
export PROJECT_DIR="/var/www/html/so/proyecto-terminal"

# Función para registrar mensajes en el log
log_message() {
    echo "$(date '+%Y-%m-%d %H:%M:%S') - $1" >> "$PROJECT_DIR/scripts/auto_push.log"
}

# Directorio de trabajo
cd "$PROJECT_DIR" || { 
    log_message "Error: No se pudo acceder al directorio $PROJECT_DIR"; 
    exit 1; 
}

# Verificar si hay cambios
if [ -z "$(git status --porcelain)" ]; then
    log_message "No hay cambios para hacer commit"
    exit 0
fi

# Verificar configuración de Git
if [ -z "$(git config --get user.name)" ]; then
    git config --global user.name "Terminal Web Autocommit"
    git config --global user.email "terminal-web@autocommit.local"
    log_message "Configurada identidad de Git"
fi

# Obtener fecha y hora actual
TIMESTAMP=$(date '+%Y-%m-%d %H:%M:%S')

# Agregar todos los cambios
git add .

# Crear commit con timestamp
git commit -m "Autocommit: $TIMESTAMP - Actualización automática"

# Configurar credenciales de GitLab para este repositorio si no existen
if [ ! -f ".git/config" ] || ! grep -q "url = https://oauth2:$GITLAB_TOKEN@$GITLAB_URL" .git/config; then
    git remote remove origin 2>/dev/null || true
    git remote add origin "https://oauth2:$GITLAB_TOKEN@gitlab.com/barbie-lumbreras/proyecto-terminal.git"
    log_message "Configurado remote con token de acceso"
fi

# Push al repositorio
if git push -u origin "$GITLAB_BRANCH"; then
    log_message "Push exitoso a GitLab"
else
    log_message "Error: Push fallido a GitLab"
    exit 1
fi

exit 0
