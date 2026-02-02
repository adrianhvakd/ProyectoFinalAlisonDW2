# Quick Reference - Sistema de Documentos Normativos

## 🚀 Inicio Rápido (3 minutos)

```bash
cd proyecto
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Accede a: **http://localhost:8000**

---

## 📚 Documentación

| Documento | Para quién | Propósito |
|-----------|-----------|----------|
| **README.md** | Todos | Introducción general |
| **INSTALLATION.md** | Desarrolladores | Pasos de instalación |
| **PROTOTYPES.md** | PM / Diseñadores | Especificación funcional |
| **USER_GUIDE.md** | Usuarios finales | Manual de uso |
| **DEPLOYMENT.md** | DevOps / Sysadmin | Deploy a producción |
| **FILE_STRUCTURE.md** | Desarrolladores | Estructura del proyecto |

---

## 👤 Credenciales de Prueba

### Administrador
```
Email: admin@documents.local
Contraseña: password123
```

### Usuarios de Prueba
```
Email: cualquier user_X@example.com
Contraseña: password
```

---

## 📊 Rutas Principales

### Landing & Auth
| URL | Descripción |
|-----|------------|
| `/` | Landing page |
| `/login` | Iniciar sesión |
| `/register` | Crear cuenta |

### Usuario
| URL | Descripción |
|-----|------------|
| `/dashboard` | Panel principal |
| `/documents` | Catálogo |
| `/documents/{id}` | Ver documento |
| `/documents/{id}/purchase` | Comprar |
| `/my-documents` | Mis documentos |
| `/payment-history` | Historial pagos |
| `/profile` | Perfil |

### Admin
| URL | Descripción |
|-----|------------|
| `/admin/dashboard` | Panel admin |
| `/admin/users` | Gestión usuarios |
| `/admin/payments` | Verificar pagos |
| `/admin/accesses` | Gestión accesos |
| `/admin/audit` | Auditoría |

---

## 🔧 Comandos Frecuentes

```bash
# Desarrollo
php artisan serve                    # Iniciar servidor
npm run dev                         # Assets en watch
npm run build                       # Compilar assets

# Base de datos
php artisan migrate                 # Ejecutar migraciones
php artisan db:seed                # Cargar seeders
php artisan tinker                 # REPL

# Limpiar
php artisan cache:clear
php artisan route:cache
php artisan config:cache

# Testing
php artisan test

# Troubleshooting
tail -f storage/logs/laravel.log   # Ver logs
php artisan migrate:reset          # Reset BD
```

---

## 📁 Estructura Clave

```
app/Models          # Modelos de datos
app/Http            # Controladores y middleware
app/Livewire        # Componentes interactivos
app/Policies        # Reglas de autorización
database/           # Migraciones y seeders
resources/views     # Templates Blade
routes/web.php      # Definición de rutas
```

---

## 🗄️ Modelos Principales

| Modelo | Relaciones | Métodos |
|--------|-----------|---------|
| **User** | purchases, documentAccesses | isAdmin(), isActive(), hasAccessToDocument() |
| **Document** | purchases, accesses | active(), byCategory(), search() |
| **Purchase** | user, document, payment | isApproved(), approve(), reject() |
| **Payment** | purchase | verify(), reject(), isPending() |
| **DocumentAccess** | user, document | isValid(), revoke(), valid() |
| **AuditLog** | user, admin | record() |

---

## 🔐 Control de Acceso

### Middleware
- `auth` - Usuario autenticado
- `admin` - Rol administrador
- `EnsureUserIsActive` - Cuenta activa

### Policies
- `DocumentPolicy` - Acceso a documentos
- `PaymentPolicy` - Gestión de pagos
- `UserPolicy` - Gestión de usuarios

---

## 💾 Base de Datos

### Tablas
```
users                  # Usuarios del sistema
documents              # Catálogo
purchases              # Compras
payments               # Pagos
document_accesses      # Permisos de acceso
audit_logs             # Historial de acciones
```

### Relaciones Clave
```
User → Purchase → Document
User → DocumentAccess → Document
Purchase → Payment
```

---

## 🎨 Componentes Livewire

| Componente | Ubicación | Función |
|-----------|-----------|---------|
| **DocumentCatalog** | /documents | Búsqueda y filtrado |
| **PaymentVerification** | /admin/payments | Verificar pagos |
| **UserManagement** | /admin/users | Gestionar usuarios |
| **AccessManagement** | /admin/accesses | Gestionar accesos |

---

## 📱 Funcionalidades por Rol

### Usuario Regular
✅ Buscar documentos  
✅ Comprar documentos  
✅ Ver documentos comprados  
✅ Descargar PDF  
✅ Ver historial de pagos  
✅ Editar perfil  

### Administrador
✅ Todas las anteriores, más:  
✅ Verificar pagos QR  
✅ Desactivar/activar usuarios  
✅ Revocar accesos  
✅ Ver auditoría completa  
✅ Ver estadísticas  

---

## 🔍 Troubleshooting Común

### "Acceso denegado"
- Verificar que usuario está logueado
- Verificar que usuario está activo (is_active = true)
- Verificar que tiene acceso al documento

### "Pago no aparece"
- Verificar en /admin/payments
- Revisar status en tabla payments
- Comprobar que usuario envió comprobante

### "Documento no se descarga"
- Verificar file_path en tabla documents
- Comprobar permisos de storage/
- Revisar logs en storage/logs/laravel.log

### "Livewire no funciona"
```bash
php artisan livewire:publish --assets
npm run build
```

---

## 📊 Estadísticas Dashboard Admin

Muestra en tiempo real:
- Usuarios activos
- Documentos vendidos
- Pagos pendientes
- Ingresos totales
- Accesos activos
- Últimos pagos
- Últimos registros

---

## 🎯 Flujo de Compra

```
1. Usuario ve catálogo
   ↓
2. Selecciona documento
   ↓
3. Escanea QR de pago
   ↓
4. Realiza pago
   ↓
5. Sube comprobante
   ↓
6. Admin verifica
   ↓
7. Acceso otorgado automáticamente
   ↓
8. Usuario descarga documento
```

---

## 🔐 Seguridad

### Implementado
✅ Autenticación con bcrypt  
✅ CSRF protection  
✅ Prepared statements (Eloquent)  
✅ Validación en servidor  
✅ Auditoría completa  
✅ Middleware de permisos  
✅ Rate limiting  
✅ Sanitización de outputs  

### No implementado (Future)
⬜ Two-factor authentication  
⬜ OAuth/SSO  
⬜ API tokens  

---

## 🌍 Internacionalización (i18n)

Actualmente: Español (es)

Para agregar más idiomas:
1. Crear archivo `/resources/lang/{idioma}.json`
2. Usar `__('mensaje')`  en vistas
3. Configurar en middleware

---

## 📈 Escalabilidad

Recomendaciones para crecer:

- [ ] Usar database driver para sesiones
- [ ] Implementar Redis para cache
- [ ] Queue workers para emails
- [ ] CDN para documentos
- [ ] Load balancing
- [ ] Database replication
- [ ] Search indexing (Elasticsearch)

---

## 🔄 Ciclo de Desarrollo

```
git flow:
main (production)
    ↓
release (pre-release)
    ↓
develop (development)
    ↓
feature/* (nuevas features)
```

---

## 📝 Checklist de Producción

- [ ] Cambiar `.env` con valores reales
- [ ] Habilitar HTTPS/SSL
- [ ] Configurar MAIL para notificaciones
- [ ] Hacer backup de BD
- [ ] Probar flujo de compra
- [ ] Probar login/logout
- [ ] Revisar logs
- [ ] Configurar monitoreo
- [ ] Documentar endpoints
- [ ] Crear tickets de soporte

---

## 🆘 Contacto

### Información en el código
- Búscar `TODO` para tareas pendientes
- Búscar `FIXME` para bugs conocidos
- Revisar `DEPLOYMENT.md` para producción

### Logs
```
storage/logs/laravel.log     # Errores de aplicación
storage/logs/audit_log.php   # Auditoría (BD)
```

---

## 📞 Endpoints Principales

### Sin autenticación
```
GET  /                          # Landing
GET  /login                     # Login
GET  /register                  # Registro
POST /login                     # Submit login
POST /register                  # Submit registro
```

### Con autenticación
```
GET  /dashboard                 # Panel
GET  /documents                 # Catálogo
GET  /documents/{id}            # Documento
GET  /documents/{id}/download   # Descargar
```

### Admin only
```
GET  /admin/dashboard           # Panel admin
GET  /admin/users               # Usuarios
GET  /admin/payments            # Pagos
```

---

## 🎓 Stack Tecnológico

**Backend:** Laravel 11 + Livewire 3  
**Frontend:** Blade + Alpine.js + CSS3  
**Database:** MySQL 8.0  
**Server:** PHP 8.2  
**Assets:** NPM / Node.js  

---

## 📦 Tamaño del Proyecto

```
Archivos PHP:        ~50
Archivos Blade:      ~15
Modelos:             6
Controladores:       5
Livewire:            4
Base de datos:       6 tablas
Líneas de código:    ~5,000+
```

---

**Última actualización:** 29 de enero de 2026  
**Versión:** 1.0  
**Estado:** ✅ Production Ready
