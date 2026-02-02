# Guía de Despliegue en Producción

## Consideraciones de Seguridad

### 1. Variables de Entorno

```env
APP_ENV=production
APP_DEBUG=false
ADMIN_EMAIL=admin@tudominio.com
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_contraseña
```

### 2. Certificado SSL/TLS

- Obtener certificado de Let's Encrypt (recomendado)
- Forzar HTTPS en `.htaccess`
- Habilitar HSTS headers

### 3. Permisos de Archivo

```bash
chmod -R 755 app/
chmod -R 755 database/
chmod -R 755 routes/
chmod -R 755 config/
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
chmod 644 .env
```

### 4. Base de Datos

```bash
# Crear backup antes de migrar
mysqldump -u root -p doc_access > backup.sql

# En producción
php artisan migrate --force
php artisan db:seed --force
```

### 5. Assets

```bash
npm run production
php artisan asset:publish
```

### 6. Cache

```bash
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Despliegue con Git

```bash
git clone <repo> /var/www/documentos
cd /var/www/documentos
cp .env.production .env
composer install --no-dev --optimize-autoloader
npm install && npm run production
php artisan migrate --force
php artisan db:seed --force
```

## Configuración Nginx

```nginx
server {
    listen 443 ssl http2;
    server_name documentos.com www.documentos.com;

    ssl_certificate /etc/letsencrypt/live/documentos.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/documentos.com/privkey.pem;

    root /var/www/documentos/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    # Proteger storage
    location ~ ^/storage/ {
        if ($request_filename ~ \.(jpg|jpeg|png|gif|ico|css|js)$) {
            expires 365d;
        }
    }

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
}
```

## Configuración Apache

```apache
<VirtualHost *:443>
    ServerName documentos.com
    ServerAlias www.documentos.com
    DocumentRoot /var/www/documentos/public

    <Directory /var/www/documentos>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/documentos.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/documentos.com/privkey.pem

    # Headers de seguridad
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-Content-Type-Options "nosniff"
    Header set X-XSS-Protection "1; mode=block"
</VirtualHost>

<VirtualHost *:80>
    ServerName documentos.com
    ServerAlias www.documentos.com
    Redirect permanent / https://documentos.com/
</VirtualHost>
```

## Monitoreo

### Log rotation

```bash
# /etc/logrotate.d/documentos
/var/www/documentos/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
}
```

### Monitoreo de procesos

```bash
# Instalar Supervisor para queue workers
sudo apt-get install supervisor

# Configurar /etc/supervisor/conf.d/documentos.conf
[program:documentos-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/documentos/artisan queue:work
autostart=true
autorestart=true
user=www-data
numprocs=4
```

## Backups

```bash
#!/bin/bash
# /usr/local/bin/backup-documentos.sh

BACKUP_DIR="/backups/documentos"
DATE=$(date +%Y%m%d_%H%M%S)

# Backup base de datos
mysqldump -u root -p doc_access | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup archivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/documentos/storage

# Limpiar backups antiguos (más de 30 días)
find $BACKUP_DIR -type f -mtime +30 -delete
```

## Tareas Programadas

Agregar a cron:

```bash
0 2 * * * php /var/www/documentos/artisan schedule:run >> /dev/null 2>&1
```

En `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('queue:work')->everyFiveMinutes();
    $schedule->command('backup:documentos')->daily();
}
```

## Checklist de Seguridad

- [ ] Cambiar todas las contraseñas default
- [ ] Habilitar HTTPS/SSL
- [ ] Configurar CSRF protection
- [ ] Validar inputs en todos los formularios
- [ ] Escapar outputs
- [ ] Usar prepared statements (Eloquent ya lo hace)
- [ ] Limitar rate limiting en login
- [ ] Configurar CORS si necesario
- [ ] Proteger rutas admin con IP whitelist (opcional)
- [ ] Configurar backups automáticos
- [ ] Monitorear logs
- [ ] Usar WAF (Web Application Firewall)
- [ ] Hacer penetration testing

## Solución de Problemas

### 500 Internal Server Error

```bash
tail -f /var/www/documentos/storage/logs/laravel.log
```

### Permisos denegados

```bash
sudo chown -R www-data:www-data /var/www/documentos
sudo chmod -R 775 /var/www/documentos/storage
```

### Base de datos desconectada

```php
// En .env
DB_POOL=5
```

---

**Última actualización:** 29 de enero de 2026
