# SistemaWebHotel

Sistema web de gestión hotelera en **PHP 8 + MySQL/MariaDB + Bootstrap 5**: reservas con control de
disponibilidad, check-in / check-out, habitaciones, clientes, registro de pagos y usuarios con roles.
Funciona en computadora y en celular.

**🔗 Demo en vivo:** [hotel-demo-cbx3.onrender.com](https://hotel-demo-cbx3.onrender.com/) — entra como
administrador con `admin` / `Admin123`. La primera carga tarda ~1 minuto porque el servidor gratuito se duerme.

| Panel (celular) | Detalle de reserva |
|---|---|
| ![Panel](docs/capturas/movil-2-panel.jpg) | ![Reserva](docs/capturas/pc-5-detalle-reserva.jpg) |

## Funciones

- **Inicio de sesión** con contraseñas cifradas (bcrypt), protección CSRF y roles
  (Administrador / Recepcionista). Las contraseñas MD5 antiguas se actualizan solas al iniciar sesión.
- **Panel**: habitaciones ocupadas/disponibles, reservas por llegar, ingresos del día y del mes.
- **Reservas**: crear, editar, cancelar; el sistema impide reservar una habitación ya ocupada en esas
  fechas y calcula el total (noches × tarifa). Check-in marca la habitación como *Ocupada* y
  check-out la deja *Disponible* (solo si no hay saldo pendiente).
- **Pagos**: se registran desde cada reserva, con saldo pendiente. **Es una demostración: no se conecta
  a bancos ni pasarelas y no cobra dinero real.**
- **Habitaciones**: CRUD, búsqueda, filtros por tipo/estado, paginación y tarifas por tipo.
- **Clientes**: CRUD con validación de DNI, celular y correo.
- **Usuarios** (solo administrador): crear, editar, activar/desactivar.

## Cuentas de demostración (datos ficticios)

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador | `admin` | `Admin123` |
| Recepcionista | `recepcion` | `Recepcion123` |

## Cómo ejecutarlo

### Opción A: XAMPP (Windows)
1. Copia la carpeta en `C:\xampp\htdocs\SistemaWebHotel`.
2. Abre phpMyAdmin → **Importar** → `configuracion/DbHotel.sql` (crea la base `bdhotel` con datos de prueba).
3. Entra a `http://localhost/SistemaWebHotel/public`.

Si tu MySQL tiene otra contraseña, crea `configuracion/config.local.php`:
```php
<?php return ['user' => 'root', 'pass' => 'tu_clave', 'name' => 'bdhotel'];
```

### Opción B: Docker
```bash
docker compose up --build
```
Abre `http://localhost:8080`.

### Opción C: hosting
Sube el proyecto, importa `configuracion/DbHotel.sql` y define las variables de entorno
`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` (o usa `config.local.php`). La carpeta pública es `public/`.

## Estructura

```
app/
  nucleo.php            sesión, seguridad (CSRF, escape), utilidades
  modelos/              Usuario, Persona, Cliente, Habitacion, Reserva, Pago (consultas preparadas)
  vistas/               plantillas (layouts, habitaciones, reservas, clientes)
configuracion/
  base_datos.php        conexión (variables de entorno o config.local.php)
  DbHotel.sql           esquema + datos ficticios
public/                 páginas: login, dashboard, reservas, reserva, habitaciones, clientes, pagos, usuarios
  vendor/               Bootstrap 5.3 y Font Awesome 6.5 locales (no depende de CDN)
pruebas/recorrido.sh    prueba automática del recorrido completo (25 verificaciones)
docs/capturas/          capturas de pantalla para el portafolio
```

## Pruebas

Con el servidor levantado (`php -S 127.0.0.1:8081 -t public`) y la base recién importada:
```bash
bash pruebas/recorrido.sh
```
Verifica: login correcto/incorrecto, crear cliente, crear reserva, rechazo de reservas cruzadas y fechas
inválidas, check-in, bloqueo de check-out con saldo, pago, check-out, CRUD de habitaciones, usuarios,
CSRF y permisos por rol.
