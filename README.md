# Sistema de Acceso a Documentos Normativos

Plataforma web para la distribución segura de documentos normativos (ISO, estándares internacionales) con autenticación, compra mediante QR y panel de administración completo.

## Características

- **Autenticación segura**: Registro e inicio de sesión
- **Catálogo de documentos**: Búsqueda y filtrado por categoría
- **Pagos con QR**: Sistema de compra mediante códigos QR
- **Acceso controlado**: Verificación de pagos antes de permitir descargas
- **Panel administrativo**: Gestión de usuarios, pagos y accesos
- **Auditoría completa**: Trazabilidad de todas las transacciones

## Requerimientos

- PHP 8.2+
- MySQL 8.0+
- Laravel 11
- Livewire 3
- Composer

## Instalación

```bash
# Clonar el proyecto
git clone <repository>
cd proyecto

# Instalar dependencias
composer install
npm install

# Configurar variables de entorno
cp .env.example .env
php artisan key:generate

# Crear base de datos y ejecutar migraciones
php artisan migrate

# Crear datos de prueba
php artisan db:seed

# Compilar assets
npm run build
```

## Uso

```bash
# Iniciar servidor de desarrollo
php artisan serve

# Compilar en modo watch
npm run dev
```

## Estructura del Proyecto

```
app/
├── Models/              # Modelos de datos
├── Controllers/         # Controladores
├── Livewire/           # Componentes Livewire
├── Policies/           # Políticas de autorización
├── Mail/               # Notificaciones por email
└── Traits/             # Características reutilizables

database/
├── migrations/         # Migraciones
├── seeders/           # Seeders
└── factories/         # Factories para tests

resources/
├── views/             # Templates Blade
├── css/               # Estilos
└── js/                # Scripts

routes/
├── web.php            # Rutas web
├── auth.php           # Rutas de autenticación
└── api.php            # API routes

tests/                 # Tests automatizados
```

## Roles y Permisos

### Usuario Regular
- Ver catálogo de documentos
- Comprar acceso a documentos
- Descargar documentos comprados
- Ver historial de pagos

### Administrador
- Gestión completa de usuarios
- Verificación de pagos QR
- Gestión de accesos
- Auditoría de transacciones

## Flujo de Compra

1. Usuario selecciona documento
2. Sistema genera código QR de pago
3. Usuario sube comprobante de pago
4. Admin verifica y aprueba
5. Usuario obtiene acceso al documento

## Variables de Entorno Importantes

- `DB_CONNECTION`: Tipo de base de datos (mysql)
- `ADMIN_EMAIL`: Email del administrador
- `QR_PAYMENT_TIMEOUT`: Tiempo de expiración en segundos

## Testing

```bash
php artisan test
```

## Licencia

MIT
