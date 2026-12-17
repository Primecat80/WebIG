# WebIG — práctica de hardening y balanceo de carga

Aplicación Laravel 12 + Breeze (Blade) preparada para ejecutarse detrás de un balanceador con **dos nodos** y una MariaDB compartida.

- Registro, inicio/cierre de sesión y perfil (Breeze oficial).
- `/panel` protegido: muestra el nombre del usuario autenticado.
- Sesiones y caché en base de datos: la sesión sobrevive al cambio de nodo.
- Pie de página en **todas** las vistas con `SERVER_NAME` (o `gethostname()` si está vacío).
- `/health`: `200` en `text/plain`, sin tocar la base de datos.
- `TRUSTED_PROXIES` para confiar sólo en el balanceador.
- Assets de Tailwind/Vite ya compilados en `public/build`.

## Requisitos (Rocky Linux 9)

```bash
sudo dnf module enable php:8.2 -y
sudo dnf install -y php php-cli php-common php-mysqlnd php-mbstring php-xml php-curl php-zip php-gd php-intl php-opcache mariadb-server nginx
sudo systemctl enable --now mariadb nginx
```

Instalar Composer según su documentación oficial. Node.js 20+ sólo es necesario si se recompilan los assets.

## Puesta en marcha

```bash
sudo mkdir -p /var/www/webig
sudo chown -R "$USER":"$USER" /var/www/webig
# Copiar el contenido de este proyecto a /var/www/webig

cd /var/www/webig
composer install --no-dev --prefer-dist --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Crear la base de datos y el usuario en MariaDB:

```sql
CREATE DATABASE webig CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'webig'@'%' IDENTIFIED BY 'CAMBIAR_PASSWORD_SEGURO';
GRANT ALL PRIVILEGES ON webig.* TO 'webig'@'%';
FLUSH PRIVILEGES;
```

Rellenar `.env` (no se incluye en el repositorio) con los valores reales. Puntos importantes:

- `DB_CONNECTION=mariadb` y las credenciales anteriores en **ambos** nodos.
- La **misma** `APP_KEY` en Pg1 y Pg2 (generarla una vez y copiarla de forma segura).
- `SERVER_NAME=web-01` en Pg1 y `SERVER_NAME=web-02` en Pg2.
- `TRUSTED_PROXIES=` con la IP o CIDR del balanceador, por ejemplo `10.0.0.0/8`.
- `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true` si se usa HTTPS.

Migraciones y datos de práctica:

```bash
php artisan migrate --force
php artisan db:seed --force   # usuario demo@webig.test / contraseña demo-password
php artisan config:cache
php artisan view:cache
```

Los assets ya vienen compilados en `public/build`. Para regenerarlos:

```bash
npm ci
npm run build
```

Permisos mínimos: `storage/` y `bootstrap/cache/` deben ser escribibles por el usuario de PHP-FPM. No se usan sesiones ni caché en archivos.

## Verificación

- `GET /health` debe devolver `OK` con `Content-Type: text/plain`.
- Entrar en `/login` o `/register`, ir a `/panel` y recargar varias veces: el usuario sigue autenticado y el pie indica el nodo que respondió.
- `composer audit --no-dev` debe terminar sin avisos. El aviso de `laravel/pint` sólo aparece con dependencias de desarrollo: es una herramienta local que no se instala en producción.

## Seguridad aplicada

- Contraseñas con `Hash::make` (bcrypt), CSRF en todos los formularios y regeneración de sesión al entrar/salir.
- Límite de intentos de login incluido en Breeze (`LoginRequest`).
- `APP_DEBUG=false` y `APP_KEY` vacía en la plantilla; la clave real se genera en cada despliegue.
- Sin dependencias de archivos locales para sesión, caché ni modo mantenimiento.
