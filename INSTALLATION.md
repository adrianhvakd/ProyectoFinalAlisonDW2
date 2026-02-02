# Guía de Instalación - Sistema de Acceso a Documentos Normativos

## Requisitos Previos

- PHP 8.2 o superior
- MySQL 8.0 o superior
- Composer
- Node.js y NPM

## Instalación Rápida

### 1. Instalar dependencias de PHP

```bash
cd proyecto
composer install
```

### 2. Configurar archivo de entorno

```bash
cp .env.example .env
php artisan key:generate
```

**Editar `.env` con tus configuraciones:**

```env
APP_NAME="Documentos Normativos"
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=doc_access
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Crear base de datos

```bash
mysql -u root -p
CREATE DATABASE doc_access;
EXIT;
```

### 4. Ejecutar migraciones

```bash
php artisan migrate
```

### 5. Cargar datos de prueba

```bash
php artisan db:seed
```

### 6. Instalar dependencias de Node.js

```bash
npm install
npm run build
```

### 7. Iniciar servidor

```bash
php artisan serve
```

El sistema estará disponible en: **http://localhost:8000**

## Credenciales de Acceso Iniciales

### Administrador

- **Email:** admin@documents.local
- **Contraseña:** password123

### Usuarios de Prueba

Se crean automáticamente con contraseña: `password`

## Estructura de Archivos Clave

```
proyecto/
├── app/
│   ├── Models/              # Modelos Eloquent
│   ├── Http/
│   │   ├── Controllers/     # Controladores
│   │   └── Middleware/      # Middlewares
│   ├── Livewire/            # Componentes Livewire
│   └── Policies/            # Políticas de autorización
├── database/
│   ├── migrations/          # Migraciones
│   ├── seeders/             # Seeders
│   └── factories/           # Factories
├── resources/
│   └── views/               # Templates Blade
├── routes/
│   └── web.php              # Rutas web
└── storage/
    └── app/
        ├── documents/       # PDF almacenados
        └── payments/        # Comprobantes de pago
```

## Flujo de Uso Principal

### Usuario Regular

1. Visita la landing page
2. Se registra o inicia sesión
3. Accede al catálogo de documentos
4. Selecciona un documento y compra acceso
5. Realiza pago mediante QR
6. Espera verificación del admin
7. Una vez aprobado, puede descargar

### Administrador

1. Inicia sesión con credenciales de admin
2. Accede al panel `/admin/dashboard`
3. Verifica pagos QR pendientes
4. Gestiona usuarios (activar/desactivar)
5. Controla accesos a documentos
6. Revisa auditoría completa

## Seguridad

### Autenticación

- Contraseñas hasheadas con bcrypt
- Sesiones seguras
- Tokens CSRF en todos los formularios

### Autorización

- Políticas de autorización en `app/Policies/`
- Middleware de autenticación
- Middleware de rol de administrador

### Auditoría

- Log completo de acciones en tabla `audit_logs`
- Registro de IP y user agent
- Trazabilidad de verificación de pagos
- Historial de accesos revocados

## Mantenimiento

### Limpiar cache

```bash
php artisan cache:clear
php artisan config:cache
```

### Backup de base de datos

```bash
mysqldump -u root -p doc_access > backup.sql
```

### Restaurar base de datos

```bash
mysql -u root -p doc_access < backup.sql
```

## Troubleshooting

### Error de permisos en storage

```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Laravel Livewire no funciona

```bash
php artisan livewire:publish --assets
npm run build
```

### Problemas de base de datos

```bash
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

## Variables de Entorno Importantes

| Variable | Descripción | Por Defecto |
|----------|-------------|------------|
| `APP_DEBUG` | Mostrar errores detallados | `false` |
| `ADMIN_EMAIL` | Email del administrador | admin@documents.local |
| `QR_PAYMENT_TIMEOUT` | Tiempo de expiración QR (seg) | 3600 |
| `MAIL_DRIVER` | Driver de correo | log |

## Soporte

Para reportar errores o sugerencias, crear un issue en el repositorio.

---

**Última actualización:** 29 de enero de 2026
