#!/usr/bin/env bash
set -euo pipefail

# Script de despliegue para Ubuntu 22.04 / 24.04 (Apache2 + MySQL + PHP)
APP_DIR="/var/www/tienda-virtual"
DB_NAME="tienda_virtual"
DB_USER="tienda_user"
DB_PASS="CambiarEstaClaveSegura123!"

echo "=== 1. Instalando Apache2, MySQL y PHP ==="
sudo apt-get update
sudo apt-get install -y apache2 mysql-server php libapache2-mod-php php-mysql php-mbstring php-xml

echo "=== 2. Habilitando mod_rewrite y mod_headers en Apache ==="
sudo a2enmod rewrite headers

echo "=== 3. Iniciando MySQL y creando base de datos y usuario ==="
sudo service mysql start || true
sudo mysql <<EOF
CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
CREATE USER IF NOT EXISTS '${DB_USER}'@'127.0.0.1' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'127.0.0.1';
FLUSH PRIVILEGES;
EOF

echo "=== 4. Copiando proyecto a ${APP_DIR} ==="
sudo mkdir -p "${APP_DIR}"
sudo cp -r . "${APP_DIR}/"

if [ ! -f "${APP_DIR}/.env" ]; then
    sudo cp "${APP_DIR}/.env.example" "${APP_DIR}/.env"
fi

echo "=== 5. Importando esquema y datos de prueba ==="
sudo mysql "${DB_NAME}" < "${APP_DIR}/database/schema.sql"
sudo mysql "${DB_NAME}" < "${APP_DIR}/database/seed.sql"

echo "=== 6. Configurando VirtualHost de Apache ==="
sudo cp "${APP_DIR}/deploy/apache-vhost.conf" /etc/apache2/sites-available/tienda-virtual.conf
sudo a2dissite 000-default.conf || true
sudo a2ensite tienda-virtual.conf

echo "=== 7. Abriendo puerto 80 en Firewall (UFW) si está activo ==="
if command -v ufw >/dev/null 2>&1 && sudo ufw status | grep -q "Status: active"; then
    sudo ufw allow 'Apache Full'
fi

echo "=== 8. Ajustando permisos ==="
sudo chown -R www-data:www-data "${APP_DIR}"
sudo chmod -R 755 "${APP_DIR}"
sudo chmod 640 "${APP_DIR}/.env"

sudo systemctl restart apache2
echo "=== Despliegue completado. Accede desde tu navegador a http://localhost ==="
