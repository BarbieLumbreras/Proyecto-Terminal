#!/bin/bash

# =====================================================
# Script de instalación para el proyecto Terminal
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

# Función para verificar si un comando está disponible
check_command() {
    if ! command -v $1 &> /dev/null; then
        print_error "El comando $1 no está instalado. Instalando..."
        return 1
    else
        print_success "El comando $1 ya está instalado."
        return 0
    fi
}

# Verificar si se ejecuta como root
if [ "$EUID" -ne 0 ]; then
    print_error "Este script debe ejecutarse como root (sudo)."
    exit 1
fi

# Directorio base del proyecto
BASE_DIR=$(pwd)
print_message "Directorio base del proyecto: $BASE_DIR"

# Verificar e instalar dependencias
print_message "Verificando dependencias necesarias..."

# Actualizar repositorios
print_message "Actualizando repositorios..."
apt-get update

# Verificar/Instalar Apache
if ! check_command apache2; then
    apt-get install -y apache2
    systemctl enable apache2
    systemctl start apache2
    print_success "Apache2 instalado y activado."
else
    systemctl restart apache2
fi

# Verificar/Instalar PHP y módulos necesarios
if ! check_command php; then
    apt-get install -y php php-mysql php-mbstring php-xml php-curl
    print_success "PHP y módulos instalados."
else
    apt-get install -y php-mysql php-mbstring php-xml php-curl
fi

# Verificar/Instalar MariaDB/MySQL
if ! check_command mysql; then
    apt-get install -y mariadb-server
    systemctl enable mariadb
    systemctl start mariadb
    print_success "MariaDB instalado y activado."
    
    # Configuración segura de MySQL (sin prompt)
    print_message "Configurando MariaDB..."
    
    # Generar una contraseña root aleatoria
    MYSQL_ROOT_PASSWORD="LUMBRERAS11"
    
    # Asegurar instalación de MariaDB (similar a mysql_secure_installation)
    mysql -e "UPDATE mysql.user SET Password=PASSWORD('$MYSQL_ROOT_PASSWORD') WHERE User='root'"
    mysql -e "DELETE FROM mysql.user WHERE User=''"
    mysql -e "DELETE FROM mysql.user WHERE User='root' AND Host NOT IN ('localhost', '127.0.0.1', '::1')"
    mysql -e "DROP DATABASE IF EXISTS test"
    mysql -e "DELETE FROM mysql.db WHERE Db='test' OR Db='test\\_%'"
    mysql -e "FLUSH PRIVILEGES"
    
    print_success "MariaDB configurado con contraseña root: $MYSQL_ROOT_PASSWORD"
    echo "Por favor, guarde esta contraseña en un lugar seguro."
else
    print_message "MariaDB ya está instalado."
fi

# Verificar/Instalar Git
if ! check_command git; then
    apt-get install -y git
    print_success "Git instalado."
fi

# Crear la base de datos para el proyecto
print_message "Configurando la base de datos..."

# Crear usuario y base de datos
DB_NAME="terminal"
DB_USER="admin"
DB_PASS="LUMBRERAS11"

# Crear la base de datos y el usuario
mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;"
mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';"
mysql -u root -p"$MYSQL_ROOT_PASSWORD" -e "FLUSH PRIVILEGES;"

print_success "Base de datos '$DB_NAME' y usuario '$DB_USER' creados."

# Configurar permisos del directorio
print_message "Configurando permisos..."
chown -R www-data:www-data "$BASE_DIR"
chmod -R 755 "$BASE_DIR"

# Crear directorios para logs si no existen
mkdir -p "$BASE_DIR/backend/logs"
mkdir -p "$BASE_DIR/backend/logs_repository"
chown -R www-data:www-data "$BASE_DIR/backend/logs"
chown -R www-data:www-data "$BASE_DIR/backend/logs_repository"
chmod -R 775 "$BASE_DIR/backend/logs"
chmod -R 775 "$BASE_DIR/backend/logs_repository"

print_success "Permisos configurados correctamente."

# Crear configuración de Virtual Host para Apache
print_message "Configurando virtual host de Apache..."

VHOST_CONF="/etc/apache2/sites-available/terminal.conf"

cat > "$VHOST_CONF" << EOF
<VirtualHost *:80>
    ServerName terminal.local
    ServerAlias www.terminal.local
    DocumentRoot $BASE_DIR
    
    <Directory $BASE_DIR>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog \${APACHE_LOG_DIR}/terminal-error.log
    CustomLog \${APACHE_LOG_DIR}/terminal-access.log combined
</VirtualHost>
EOF

# Activar el sitio y reiniciar Apache
a2ensite terminal.conf
a2enmod rewrite
systemctl restart apache2

print_success "Virtual host configurado."

# Agregar entrada en /etc/hosts
if ! grep -q "terminal.local" /etc/hosts; then
    echo "127.0.0.1 terminal.local www.terminal.local" >> /etc/hosts
    print_success "Entrada agregada a /etc/hosts."
else
    print_warning "La entrada ya existe en /etc/hosts."
fi

# Mensaje final
cat << EOF
=====================================================
Instalación completada con éxito.
=====================================================
EOF

print_message "Generando archivo de configuración para GitLab..."
CONFIG_FILE="$BASE_DIR/scripts/gitlab_config.conf"

mkdir -p "$BASE_DIR/scripts"

cat > "$CONFIG_FILE" << EOF
# Configuración para GitLab
GITLAB_URL=""
GITLAB_TOKEN=""
GITLAB_PROJECT_ID=""
GITLAB_BRANCH="main"
EOF

print_success "Archivo de configuración generado en $CONFIG_FILE"