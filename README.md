# NovaStore — Sistema de Tienda Virtual (Apache + MySQL + PHP en Ubuntu)

Sistema de comercio electrónico con arquitectura **MVC ligera**, conexión **PDO MySQL** con sentencias preparadas y transacciones ACID, panel administrativo y configuración lista para desplegar en **Ubuntu** sobre **Apache2**.

## Estructura del Proyecto

```text
├── app/
│   ├── Config/         # Carga de .env y conexión Singleton PDO a MySQL
│   ├── Controllers/    # Controladores HTTP (Catálogo, Carrito, Auth, Pedidos, Admin)
│   ├── Core/           # Router, Controller base y capa de Seguridad (CSRF, XSS, sesiones)
│   ├── Models/         # Modelos de datos (Category, Product, User, Order)
│   └── Views/          # Vistas HTML5 y layouts
├── database/
│   ├── schema.sql      # Tablas MySQL (InnoDB, utf8mb4, llaves foráneas)
│   └── seed.sql        # Datos iniciales (categorías, productos y usuarios)
├── deploy/
│   ├── apache-vhost.conf   # VirtualHost de Apache2 apuntando a /public
│   └── install-ubuntu.sh   # Script automatizado para Ubuntu
├── public/             # DocumentRoot expuesto por Apache
│   ├── .htaccess       # Reglas mod_rewrite y cabeceras de seguridad
│   ├── index.php       # Front Controller
│   └── assets/         # CSS y JS
└── .env.example        # Plantilla de variables de entorno
```

## Despliegue en Ubuntu con Apache y MySQL

### Opción A: Automática
1. Sube o clona este proyecto en tu servidor Ubuntu.
2. Ejecuta:
   ```bash
   chmod +x deploy/install-ubuntu.sh
   ./deploy/install-ubuntu.sh
   ```

### Opción B: Manual paso a paso
1. **Instalar dependencias:**
   ```bash
   sudo apt update
   sudo apt install -y apache2 mysql-server php libapache2-mod-php php-mysql php-mbstring
   sudo a2enmod rewrite headers
   ```
2. **Crear base de datos e importar tablas:**
   ```bash
   sudo mysql -e "CREATE DATABASE tienda_virtual CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   sudo mysql -e "CREATE USER 'tienda_user'@'localhost' IDENTIFIED BY 'CambiarEstaClaveSegura123!';"
   sudo mysql -e "GRANT ALL PRIVILEGES ON tienda_virtual.* TO 'tienda_user'@'localhost'; FLUSH PRIVILEGES;"
   sudo mysql tienda_virtual < database/schema.sql
   sudo mysql tienda_virtual < database/seed.sql
   ```
3. **Configurar entorno y archivos:**
   ```bash
   sudo mkdir -p /var/www/tienda-virtual
   sudo cp -r . /var/www/tienda-virtual/
   sudo cp /var/www/tienda-virtual/.env.example /var/www/tienda-virtual/.env
   sudo chown -R www-data:www-data /var/www/tienda-virtual
   ```
4. **Activar VirtualHost en Apache:**
   ```bash
   sudo cp deploy/apache-vhost.conf /etc/apache2/sites-available/tienda-virtual.conf
   sudo a2dissite 000-default.conf
   sudo a2ensite tienda-virtual.conf
   sudo systemctl restart apache2
   ```

## Credenciales de Prueba (`seed.sql`)

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@novastore.local` | `password` |
| Cliente | `cliente@novastore.local` | `password` |

> **Nota de seguridad:** Cambia las contraseñas de prueba y las credenciales de `.env` antes de exponer el servidor a internet.
