# VG Import

VG Import es una plataforma demostrativa de comercio electrónico desarrollada con Laravel. Simula la operación de una importadora de tecnología: catálogo jerárquico, inventario, carrito, checkout, pedidos, clientes, proveedores y administración.

> **Proyecto de portafolio:** los productos, precios, existencias, clientes y pedidos son ficticios. La aplicación no procesa pagos ni realiza ventas, reservas o envíos reales.

## Objetivo

El proyecto moderniza funcionalmente una aplicación histórica y la lleva a una arquitectura reproducible basada en contenedores. Está pensado para demostrar competencias de desarrollo backend, modelado relacional, seguridad web, Docker y operación de servicios Linux.

## Funcionalidades

- Catálogo con categorías, subcategorías y segmentos de tercer nivel.
- Búsqueda por nombre, modelo, descripción y SKU.
- Filtros por jerarquía, marca, visibilidad y disponibilidad.
- Gestión de productos, imágenes, precios, stock y posicionamiento.
- Carrito persistente por usuario autenticado.
- Checkout demostrativo sin pasarelas de pago.
- Creación transaccional de pedidos y líneas de pedido.
- Descuento de stock y vaciado automático del carrito.
- Historial de estados: pendiente, confirmado, preparando, listo, enviado, entregado o cancelado.
- Perfiles de clientes y direcciones de entrega ficticias.
- Gestión administrativa de proveedores y consultas de contacto.
- Exportación de pedidos demo en CSV mediante streaming.
- Registro de auditoría para operaciones administrativas.
- Registro sin confirmación de correo para facilitar la evaluación del portafolio.
- Acceso administrativo para las cuentas registradas, exclusivamente en el entorno demo.
- Avisos visibles que identifican el sitio como demostración sin ventas reales.

## Stack tecnológico

| Capa | Tecnología |
| --- | --- |
| Aplicación | Laravel 13, PHP 8.4 |
| Servidor web | Nginx 1.28 |
| Base de datos | PostgreSQL 17 |
| Caché y rate limiting | Redis 8 |
| Frontend | Blade, CSS y JavaScript nativo |
| Contenedores | Docker y Docker Compose |
| Pruebas | PHPUnit / Laravel Test Suite |

## Arquitectura

```text
Cliente HTTP
     |
     v
Nginx :8000
     |
     v
Laravel / PHP-FPM
     |             \
     v              v
PostgreSQL         Redis
datos relacionales caché y límites
```

PostgreSQL y Redis sólo participan en la red interna `backend`. El único puerto publicado por el Compose es el servicio web.

## Requisitos

- Docker Engine reciente.
- Docker Compose v2.
- Git.
- Al menos 2 GB de RAM recomendados para desarrollo.

No es necesario instalar PHP, Composer, PostgreSQL, Redis o Nginx directamente en el host.

## Instalación con Docker

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/vgdevelop/growerlabs_impo.git
   cd growerlabs_impo
   ```

2. Crear la configuración local:

   ```bash
   cp .env.example .env
   ```

3. Definir una contraseña fuerte y exclusiva en `DB_PASSWORD`:

   ```bash
   openssl rand -base64 36
   ```

   Copiar el resultado manualmente a `.env`. El archivo `.env` está excluido de Git.

4. Construir e iniciar los servicios:

   ```bash
   docker compose up -d --build
   ```

5. Instalar dependencias y preparar Laravel:

   ```bash
   docker compose exec app composer install --no-interaction
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan storage:link
   docker compose exec app php artisan optimize:clear
   ```

6. Abrir la aplicación:

   ```text
   http://localhost:8000
   ```

## Desarrollo sin Docker

Para desarrollo local con PHP y Node instalados:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

En ese caso se deben adaptar `DB_HOST`, `REDIS_HOST` y demás variables al entorno local.

## Pruebas

La suite cubre autenticación, catálogo, jerarquías, operaciones administrativas, carrito, checkout, estados de pedido, seguridad, traducciones y marca visual.

```bash
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan test
```

## Seguridad

El proyecto incorpora:

- Protección CSRF.
- Contraseñas almacenadas mediante hashing de Laravel.
- Sesiones cifradas.
- Rate limiting diferenciado para login, registro, contacto, carrito, checkout y administración.
- Content Security Policy.
- `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` y `Permissions-Policy`.
- Bloqueo de archivos sensibles desde Nginx.
- Validación estricta de formularios y cargas de imágenes.
- Auditoría de mutaciones administrativas sin almacenar contraseñas, cookies o tokens.
- Contenedores configurados con `no-new-privileges`.
- Health checks para aplicación, Nginx, PostgreSQL y Redis.

### Advertencia sobre el modo demo

Todas las cuentas registradas reciben permisos administrativos y no se exige confirmación de correo. Esta decisión facilita la evaluación del portafolio, pero **no debe utilizarse en un comercio real**. Para producción se deben separar roles, habilitar verificación de correo, restringir el registro administrativo y aplicar autenticación reforzada.

## Variables y secretos

Nunca se deben versionar:

- `.env` o variantes de producción.
- `APP_KEY`.
- Contraseñas de PostgreSQL, correo o cuentas administrativas.
- Claves SSH, certificados o tokens.
- Backups, dumps o snapshots de bases de datos.
- Logs y datos generados por usuarios.

El repositorio sólo contiene `.env.example` con valores vacíos o de ejemplo.

## Datos de demostración

Los dumps y snapshots usados por una instalación concreta están excluidos del repositorio para evitar publicar cuentas, pedidos o datos alterados durante pruebas.

Una instalación nueva puede inicializar la estructura mediante:

```bash
docker compose exec app php artisan migrate --force
```

Los comandos de importación y generación disponibles en `app/Console/Commands` pueden utilizarse para preparar un catálogo ficticio. Revise siempre la procedencia y licencia de cualquier fuente de datos antes de importarla.

## Recuperación operativa

El script `scripts/rebuild-demo-database.sh` permite restaurar una línea base cuando se proporciona localmente un snapshot PostgreSQL compatible en:

```text
database/snapshots/zonaclic-demo-baseline.dump
```

Ese archivo no se publica. El script valida su checksum, crea un respaldo previo, activa mantenimiento, restaura la base, aplica migraciones y vuelve a habilitar la aplicación.

## Estructura principal

```text
app/                    lógica, modelos, middleware y comandos
bootstrap/              arranque de Laravel
config/                 configuración por variables de entorno
database/migrations/    esquema relacional
database/seeders/       inicialización opcional
docker/                 configuración de Nginx y PHP
public/                 recursos públicos
resources/views/        vistas Blade activas
routes/                 rutas web y consola
scripts/                herramientas operativas
tests/                  pruebas unitarias y funcionales
compose.yaml            orquestación local
Dockerfile              imagen PHP-FPM
```

## Operación

Comprobar servicios:

```bash
docker compose ps
```

Consultar logs:

```bash
docker compose logs --tail=200 app web postgres redis
```

Comprobar Laravel:

```bash
docker compose exec app php artisan about
docker compose exec app php artisan migrate:status
```

## Roadmap

- Orquestación reproducible mediante Ansible.
- Publicación HTTPS detrás de un reverse proxy.
- Gestión de secretos con Ansible Vault.
- Restauración programada de la demo.
- Backups externos cifrados.
- Métricas y alertas con Prometheus y Grafana.
- Pipeline CI/CD con análisis de dependencias y pruebas.

## Autoría y alcance

VG Import es un proyecto técnico de portafolio. No representa una empresa comercial activa y no ofrece productos para la venta.
