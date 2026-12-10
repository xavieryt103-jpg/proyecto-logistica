# Logística Integral Perú · Sistema de gestión de envíos

Ambiente de desarrollo estandarizado con Docker para el sistema web de consulta de envíos.
Permite levantar el servidor web y la base de datos sin instalar Apache, PHP ni MySQL en el equipo.

## Arquitectura

| Servicio | Contenedor | Imagen | Puerto local | Puerto interno |
|---|---|---|---|---|
| web | web-logistica | logistica-web:1.0 (PHP 8.4 + Apache + mysqli) | 8090 | 80 |
| mysql | mysql-logistica | mysql:8.4 | 3308 | 3306 |

- **Red:** `logistica-network` (bridge). La aplicación se conecta a MySQL con el nombre `mysql-logistica` y el puerto 3306.
- **Código fuente:** Bind Mount de `www/` en `/var/www/html` (solo lectura).
- **Persistencia:** volumen nombrado `logistica-data` en `/var/lib/mysql`.
- **Inicialización:** `database/init.sql` crea la tabla `envios` y 10 registros al iniciar con un volumen vacío.
- **Configuración:** variables de entorno en el archivo `.env`.

## Estructura

```
proyecto-logistica/
├── Dockerfile
├── compose.yaml
├── .dockerignore
├── .gitignore
├── .env.example
├── README.md
├── database/
│   └── init.sql
└── www/
    ├── index.html
    └── envios.php
```

## Requisitos

- Docker Desktop iniciado (incluye Docker Compose).
- Git.
- Puertos 8090 y 3308 libres.

## Configuración

1. Clonar el repositorio:

   ```
   git clone https://github.com/xavieryt103-jpg/proyecto-logistica.git
   cd proyecto-logistica
   ```

2. Crear el archivo `.env` a partir de la plantilla:

   ```
   Copy-Item .env.example .env
   ```

   En Git Bash o Linux: `cp .env.example .env`

3. Editar `.env` y definir las contraseñas. Usar solo letras y números.

| Variable | Propósito |
|---|---|
| MYSQL_ROOT_PASSWORD | Contraseña del administrador de MySQL |
| MYSQL_DATABASE | Nombre de la base de datos |
| MYSQL_USER | Usuario de la aplicación |
| MYSQL_PASSWORD | Contraseña del usuario de la aplicación |
| WEB_PORT | Puerto publicado del servidor web |
| MYSQL_PORT | Puerto publicado de MySQL |

El archivo `.env` no se publica en GitHub (está en `.gitignore`).

## Levantar el ambiente

```
docker compose up -d --build
```

La primera vez construye la imagen `logistica-web:1.0`, descarga MySQL y ejecuta `init.sql`.
El servicio web inicia cuando MySQL supera su healthcheck.

## Acceso

- Página principal: http://localhost:8090
- Consulta de envíos: http://localhost:8090/envios.php
- MySQL desde el equipo: host `127.0.0.1`, puerto `3308`, base `logistica_db`, usuario `developer`.

## Comandos de administración

| Comando | Acción |
|---|---|
| `docker compose ps` | Estado de los servicios |
| `docker compose logs -f` | Registros en vivo |
| `docker compose logs mysql` | Registros de MySQL |
| `docker compose exec mysql mysql -u developer -p logistica_db` | Cliente MySQL |
| `docker compose stop` / `start` / `restart` | Detener, iniciar o reiniciar |
| `docker compose down` | Eliminar contenedores y red, conservando los datos |
| `docker compose down -v` | Eliminar también el volumen y sus datos |

## Qué ejecutar según el cambio

| Cambio | Acción |
|---|---|
| HTML o PHP en `www/` | Guardar y recargar el navegador |
| `compose.yaml` o `.env` | `docker compose up -d` |
| `Dockerfile` | `docker compose up -d --build` |
| `init.sql` | Solo se aplica con un volumen nuevo: `docker compose down -v` y `docker compose up -d` (borra los datos) |

## Persistencia de datos

Los datos de MySQL se guardan en el volumen `logistica-data`.

- `docker compose down` elimina los contenedores y la red, pero **conserva el volumen**: al volver a levantar, los datos siguen disponibles.
- `docker compose down -v` elimina también el **volumen**: se pierden los datos y, al volver a levantar, `init.sql` crea de nuevo los 10 registros iniciales.

`init.sql` solo se ejecuta cuando el volumen está vacío.

## Equipo

| Integrante | Responsabilidad |
|---|---|
| Lluen Guevara Xavier | Repositorio, configuración, README y verificación |
| Mejia Diaz Anthony | Dockerfile y .dockerignore |
| Arbieto Huanca Israel | Script de inicialización SQL |
| Requejo Tello Carlos Daniel | Aplicación web |
| Reategui Huaycama Caleb | Docker Compose |
