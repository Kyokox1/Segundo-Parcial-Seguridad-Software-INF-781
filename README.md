# AlmaTrack — Sistema de Control de Inventario con RBAC

**INF781 — Seguridad de Software | Examen 2do Parcial**  
Nombre: Kevin Bejarano Ruiz

Stack: Laravel 13 · PHP 8.3 · PostgreSQL · spatie/laravel-permission ^7.0

---

Sistema para controlar el inventario de un almacén, en el que cada rol solo puede hacer lo que le corresponde. El foco del proyecto es la autorización; el catálogo de productos usa datos de ejemplo.

**Demo:** https://almatrack-kyokox1.vercel.app

Los usuarios de prueba aparecen en la pantalla de inicio de sesión. Los datos son de ejemplo y cualquiera puede modificarlos: no uses información real.

## Características

- Registro de entradas y salidas del almacén, con aprobación del supervisor o del administrador.
- Creación y edición de roles y permisos desde la interfaz. El rol `admin` está protegido.
- Permisos separados para la web (sesión) y la API (token de Sanctum).
- Reglas por almacén: un almacenista solo registra movimientos del suyo.

## Cómo usarlo

1. Entra como almacenista y registra un movimiento.
2. Entra como supervisor y apruébalo.
3. Entra como administrador y cambia los permisos de un rol.
4. Obtén un token como repartidor y prueba la API con Bruno.

Los usuarios están en [Usuarios de prueba](#usuarios-de-prueba).

---

## Requisitos previos

- PHP 8.3+
- Composer
- PostgreSQL corriendo
- Node.js (para assets)
- Bruno (para pruebas de API)

---

## Instalación paso a paso

### 1. Clonar e instalar dependencias

```bash
git clone <url-del-repositorio>
cd almatrack
composer install
npm install
```

### 2. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Editar `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=almatrack
DB_USERNAME=postgres
DB_PASSWORD=tu_password
```

### 3. Crear la base de datos en PostgreSQL

```sql
CREATE DATABASE almatrack;
```

### 4. Ejecutar migraciones y seeders

```bash
php artisan migrate:fresh --seed
```

Esto crea automáticamente todos los roles, permisos y usuarios de prueba.

### 5. Compilar assets y levantar servidor

```bash
npm run build
php artisan serve
```

Abrir: `http://localhost:8000`

---

## Usuarios de prueba

| Email                     | Contraseña | Rol         | Guard |
| ------------------------- | ---------- | ----------- | ----- |
| admin@almatrack.com       | password   | admin       | web   |
| supervisor@almatrack.com  | password   | supervisor  | web   |
| almacenista@almatrack.com | password   | almacenista | web   |
| repartidor@almatrack.com  | password   | repartidor  | api   |

---

## Roles y permisos implementados

| Permiso              | admin | supervisor | almacenista | repartidor (api) |
| -------------------- | ----- | ---------- | ----------- | ---------------- |
| ver productos        | ✅    | ✅         | ✅          | ✅               |
| crear productos      | ✅    | —          | —           | —                |
| editar productos     | ✅    | ✅         | —           | —                |
| eliminar productos   | ✅    | —          | —           | —                |
| registrar movimiento | ✅    | ✅         | ✅          | —                |
| aprobar movimiento   | ✅    | ✅         | —           | —                |
| confirmar entrega    | —     | —          | —           | ✅               |
| gestionar roles      | ✅    | —          | —           | —                |

---

## Pruebas con Bruno

### Importar la colección

1. Abrir Bruno
2. **Open Collection** → seleccionar la carpeta `bruno/AlmaTrack API` del proyecto

### Flujo de pruebas API

#### Paso 1 — Obtener token del repartidor

```
POST http://localhost:8000/api/sanctum/token
Body JSON:
{
    "email": "repartidor@almatrack.com",
    "password": "password"
}
```

Copiar el `token` de la respuesta.

#### Paso 2 — Ver productos (✅ 200 OK)

```
GET http://localhost:8000/api/products
Authorization: Bearer <token>
```

#### Paso 3 — Confirmar entrega (✅ 200 OK)

```
POST http://localhost:8000/api/deliveries/1/confirm
Authorization: Bearer <token>
```

#### Paso 4 — Crear producto con token repartidor (🚫 403)

```
POST http://localhost:8000/api/products
Authorization: Bearer <token>
Body: { "nombre": "Test" }
```

Debe retornar **403** porque `crear productos` no existe en el guard `api`.  
Esto demuestra el aislamiento de guards de spatie/laravel-permission.

---

## Estructura del proyecto

```
app/
├── Http/Controllers/
│   ├── ProductController.php      # Parte B — #[Middleware] por método
│   ├── RoleController.php         # Parte E — CRUD dinámico de roles
│   ├── MovementController.php     # Parte C — usa authorize() con Policy
│   └── Api/
│       ├── ProductApiController.php   # Parte D — guard api
│       └── DeliveryController.php     # Parte D — confirmar entrega
├── Models/
│   ├── User.php                   # HasRoles trait
│   └── Movement.php               # warehouse_id para Policy
└── Policies/
    └── MovementPolicy.php         # Parte C — aprobar y registrar

database/seeders/
├── DatabaseSeeder.php
└── RolesAndPermissionsSeeder.php  # Roles y permisos por guard

routes/
├── web.php                        # Rutas protegidas guard web
└── api.php                        # Rutas protegidas guard api

RESPUESTAS.md                      # Parte F — pregunta teórica
```

---

## Decisiones de diseño y seguridad

### Separación de guards

Los permisos del guard `web` y `api` son **completamente independientes** en
spatie/laravel-permission. Un token de repartidor (`guard: api`) nunca puede
acceder a permisos registrados solo en `guard: web`, aunque tengan el mismo nombre.

### Middleware en controllers (Laravel 13)

Se usa la interfaz `HasMiddleware` con el método estático `middleware()`.
No se usa `$this->middleware()` en el constructor (deprecado desde Laravel 11).

### Policy de movimientos

`MovementPolicy::registrar()` verifica que un almacenista solo pueda registrar
movimientos de su propio almacén comparando `$user->warehouse_id === $movement->warehouse_id`.
Se accede via `$this->authorize()` en el controlador, no reimplementando la lógica.

### Protección del rol admin

El rol `admin` no puede editarse ni eliminarse desde el CRUD de roles
(verificación en `RoleController::update()` y `destroy()`).

### Caché de permisos

Tras cada cambio de roles/permisos se llama a:

```php
app()[PermissionRegistrar::class]->forgetCachedPermissions();
```

Esto garantiza consistencia inmediata sin reiniciar el servidor.
