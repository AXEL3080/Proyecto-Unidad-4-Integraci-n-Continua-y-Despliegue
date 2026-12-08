# Proyecto Unidad 4: Integración Continua y Despliegue

Este proyecto toma la aplicación e-commerce con 2FA del Mini Proyecto 3 (Laravel 12) y la lleva a internet con un flujo profesional: control de versiones en GitHub, pruebas automáticas, un pipeline de CI en GitHub Actions y despliegue en Railway.

## 1. Git y GitHub

### Repositorio

- Repositorio público: https://github.com/AXEL3080/-MINI-PROYECTO-3-DE-LA-UNIDAD-3
- Rama principal: `main`. Los cambios se integran a `main` solo mediante pull request.
- Ramas de trabajo usadas en esta unidad:

| Rama | Propósito |
|---|---|
| `feat/ci-cd-unidad-4` | Workflow de CI/CD, pruebas, Procfile y documentación. |
| `fix/...` | Correcciones puntuales. |
| `docs/...` | Cambios solo de documentación. |

### Flujo básico de Git que seguimos

1. Actualizar `main` localmente: `git checkout main` y `git pull`.
2. Crear una rama para el cambio: `git checkout -b feat/nombre-del-cambio`.
3. Hacer cambios y confirmarlos con commits descriptivos: `git add` y `git commit -m "..."`.
4. Subir la rama: `git push -u origin feat/nombre-del-cambio`.
5. Abrir un pull request hacia `main` en GitHub. El pipeline de CI corre automáticamente sobre el PR.
6. Cuando las pruebas pasan y el equipo revisa, se hace merge a `main`. Ese merge dispara el despliegue.

### Commits de la unidad

Los mensajes describen qué cambió y por qué, por ejemplo:

- `Agregar workflow de GitHub Actions con pruebas y despliegue`
- `Eliminar prueba de ejemplo de Laravel`
- `Agregar pruebas del login en dos pasos`
- `Agregar pruebas de acceso al dashboard`
- `Agregar pruebas de creacion de productos`
- `Agregar Procfile para ejecutar la aplicacion en Railway`

Evitamos mensajes como `asdf`, `prueba`, `cambios` o `update`, porque no dicen qué se modificó.

### Commits de todos los integrantes

Cada integrante del equipo debe hacer al menos 5 commits significativos en el repositorio. Para verificarlo, el equipo revisa la pestaña **Insights > Contributors** o el historial con `git log --format='%an %s'`.

## 2. Integración Continua (CI)

### Qué es CI

La integración continua consiste en unir los cambios de todos los integrantes con frecuencia y verificar automáticamente, en un servidor limpio, que la aplicación sigue funcionando. Cada vez que alguien sube código, un robot instala la aplicación desde cero, crea la base de datos, ejecuta las pruebas y reporta si todo salió bien.

### Ventajas de automatizar pruebas

- Detecta errores en minutos, antes de que lleguen a `main`.
- Funciona igual en cualquier computadora, porque el servidor de GitHub siempre parte de un entorno limpio. Así se evita el clásico "en mi máquina sí funciona".
- Da confianza para cambiar código: si una prueba falla, se sabe qué rompió el cambio.
- Obliga a documentar el comportamiento esperado mediante pruebas.

### Archivo del workflow

El pipeline vive en `.github/workflows/laravel.yml`. Se ejecuta:

- En cada **push** a cualquier rama (`branches: ["**"]`).
- En cada **pull request** hacia `main`.

### Pasos del pipeline

| # | Paso | Qué hace |
|---|---|---|
| 1 | Clonar repositorio | `actions/checkout@v4` descarga el código del commit. |
| 2 | Instalar PHP | `shivammathur/setup-php@v2` instala PHP 8.2 con las extensiones de SQLite. |
| 3 | Instalar dependencias Composer | `composer install` descarga Laravel y las librerías del `composer.lock`. |
| 4 | Configurar entorno | Copia `.env.example` a `.env` y genera la `APP_KEY`. |
| 5 | Configurar SQLite para pruebas | Crea `database/database.sqlite` y apunta `DB_DATABASE` a ese archivo. |
| 6 | Ejecutar migraciones | `php artisan migrate --force` crea todas las tablas. |
| 7 | Ejecutar seeders | `php artisan db:seed --force` llena categorías, usuarios, productos y ventas. |
| 8 | Ejecutar pruebas automáticas | `php artisan test` ejecuta las pruebas de `tests/Feature`. |

Si cualquier paso falla, el pipeline se detiene y el PR o el commit se marca con una X roja.

### Cómo leer el resultado

En GitHub, entra a la pestaña **Actions**. Cada ejecución muestra una palomita verde (pipeline exitoso) o una X roja. Al abrirla, puedes ver el log de cada paso y el resumen de pruebas, por ejemplo `Tests: 12 passed`.

## 3. Pruebas automáticas

Las pruebas están en `tests/Feature/`. Todas usan `RefreshDatabase`, así que cada prueba empieza con la base de datos vacía. En `phpunit.xml` las pruebas usan SQLite en memoria (`:memory:`), por lo que no tocan la base de datos real.

### Pruebas incluidas

| Archivo | Prueba | Qué valida |
|---|---|---|
| `PaginasPublicasTest` | `test_pagina_de_login_responde_correctamente` | `GET /login` responde 200, porque el login debe estar disponible para visitantes. |
| `PaginasPublicasTest` | `test_pagina_principal_redirige_al_login_sin_sesion` | `GET /` sin sesión redirige a `/login`, porque el inicio es solo para usuarios autenticados. |
| `PaginasPublicasTest` | `test_pagina_principal_responde_correctamente_con_sesion` | Con un usuario autenticado, `GET /` responde 200. |
| `LoginDosPasosTest` | `test_login_con_contrasena_incorrecta_muestra_error` | Una contraseña incorrecta regresa error en `email` y deja al visitante como invitado. |
| `LoginDosPasosTest` | `test_login_con_correo_inexistente_muestra_error` | Un correo que no existe regresa el mismo error genérico, sin revelar qué correos existen. |
| `LoginDosPasosTest` | `test_credenciales_correctas_generan_codigo_y_piden_verificacion` | El paso 1 guarda un código en `login_codes` y redirige a la pantalla del código. |
| `LoginDosPasosTest` | `test_codigo_incorrecto_no_inicia_sesion` | Un código de 6 dígitos equivocado no inicia sesión. |
| `LoginDosPasosTest` | `test_codigo_expirado_no_inicia_sesion` | Un código vencido se rechaza aunque sea el correcto. |
| `LoginDosPasosTest` | `test_codigo_correcto_inicia_sesion_y_se_elimina` | El código correcto autentica al usuario y el código se borra para que no se reutilice. |
| `AccesoDashboardTest` | `test_dashboard_requiere_autenticacion` | Un visitante es enviado al login al pedir `/dashboard`. |
| `AccesoDashboardTest` | `test_cliente_recibe_403_en_dashboard` | Un cliente recibe 403, porque la policy `viewDashboard` solo permite al administrador. |
| `AccesoDashboardTest` | `test_administrador_puede_ver_dashboard` | El administrador recibe 200 en `/dashboard`. |
| `CrearProductoTest` | `test_cliente_crea_producto_y_se_guarda_en_base_de_datos` | Un POST a `/products` guarda el producto en la tabla `products` (`assertDatabaseHas`). |
| `CrearProductoTest` | `test_producto_sin_categoria_no_se_guarda` | La validación de `ProductRequest` rechaza un producto sin categoría y no escribe en la base. |
| `CrearProductoTest` | `test_gerente_no_puede_crear_productos` | El gerente recibe 403 y el producto no se guarda. |

Hay 15 pruebas en total, por encima del mínimo de 3 que pide la unidad.

### Cómo ejecutarlas en local

```bash
php artisan test
```

Para ver solo una clase:

```bash
php artisan test --filter=LoginDosPasosTest
```

## 4. Despliegue en la nube (Railway)

### Plataforma

Usamos **Railway**, que construye la aplicación a partir del repositorio, la ejecuta en un contenedor y le asigna una URL pública `https://...up.railway.app`.

### Archivo de arranque: Procfile

`Procfile` le indica a Railway cómo iniciar la aplicación:

```
web: php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
```

- `migrate --force` aplica las migraciones pendientes antes de arrancar.
- `serve --host=0.0.0.0` escucha en todas las interfaces, necesario dentro de un contenedor.
- `${PORT}` lo asigna Railway automáticamente.

### Pasos para crear el servicio en Railway

1. Entra a railway.com e inicia sesión con GitHub.
2. Pulsa **New Project > Deploy from GitHub repo** y elige `-MINI-PROYECTO-3-DE-LA-UNIDAD-3`.
3. Railway detecta PHP y construye la app. Se puede seguir el progreso en la pestaña **Deployments**.
4. Agrega una base de datos: **+ New > Database > MySQL** (o PostgreSQL). Railway crea las variables `MYSQLHOST`, `MYSQLDATABASE`, etc., que se conectan con las variables `DB_*` de la sección siguiente.
5. En el servicio, ve a **Settings > Networking > Generate Domain** para obtener la URL pública.
6. Copia el nombre del servicio: lo necesitas para la variable `RAILWAY_SERVICE` de GitHub (sección 5).

> Nota sobre SQLite: el sistema de archivos de Railway es temporal, así que un archivo SQLite se pierde en cada despliegue. Por eso en producción usamos MySQL o PostgreSQL. SQLite solo se usa en el pipeline y en las pruebas.

### Variables de entorno configuradas en Railway

En el servicio, pestaña **Variables**:

| Variable | Valor de ejemplo | Para qué sirve |
|---|---|---|
| `APP_NAME` | `E-commerce 2FA` | Nombre que se muestra en la aplicación. |
| `APP_ENV` | `production` | Indica que es producción. |
| `APP_DEBUG` | `false` | Oculta errores técnicos a los visitantes. |
| `APP_KEY` | `base64:...` | Clave de cifrado. Se genera con `php artisan key:generate --show`. |
| `APP_URL` | `https://tu-app.up.railway.app` | URL pública; se usa para generar enlaces. |
| `LOG_CHANNEL` | `stderr` | Envía los logs a la consola de Railway. |
| `DB_CONNECTION` | `mysql` | Motor de base de datos en producción. |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Desde las variables de MySQL de Railway | Conexión a la base de datos. |
| `SESSION_DRIVER` | `database` | Guarda las sesiones en la base de datos. |
| `MAIL_MAILER` | `log` | Los códigos 2FA se escriben en el log mientras no haya SMTP configurado. |

Diferencia entre desarrollo y producción:

| Aspecto | Desarrollo (local) | Producción (Railway) |
|---|---|---|
| `APP_DEBUG` | `true`, muestra errores detallados | `false`, muestra páginas genéricas |
| `APP_ENV` | `local` | `production` |
| Base de datos | SQLite local | MySQL en la nube, con datos persistentes |
| Logs | Archivo `storage/logs/laravel.log` | Consola de Railway (`stderr`) |
| Secretos | En `.env`, que no se sube a GitHub | En las variables de Railway y los secretos de GitHub |
| Acceso | `http://127.0.0.1:8000` | URL pública con HTTPS |

El archivo `.env` está en `.gitignore`, así que nunca se sube a GitHub. Por eso las credenciales de producción solo viven en Railway.

## 5. Despliegue continuo (CD)

### Qué es CD

El despliegue continuo es la extensión natural de CI: si los cambios pasan todas las pruebas, se publican automáticamente en producción, sin pasos manuales. Así, lo que llega a `main` siempre está disponible en internet.

### Cómo lo implementamos

El job `deploy` de `laravel.yml`:

- Solo corre en un **push a `main`**, no en ramas ni en PRs (`if: github.event_name == 'push' && github.ref == 'refs/heads/main'`).
- Depende del job `tests` (`needs: tests`). Si una prueba falla, no se despliega.
- Instala la Railway CLI y ejecuta `railway up --ci`, que sube el código y espera a que el despliegue termine.

### Configuración necesaria en GitHub

En el repositorio: **Settings > Secrets and variables > Actions**.

| Tipo | Nombre | Valor |
|---|---|---|
| Secret | `RAILWAY_TOKEN` | Token de proyecto generado en Railway (Project Settings > Tokens). |
| Variable | `RAILWAY_SERVICE` | Nombre del servicio de la aplicación en Railway. |

El token es un secreto: no se escribe en el código ni en los commits. GitHub lo oculta en los logs.

> Importante: si Railway ya tiene activado el despliegue automático desde GitHub, cada push a `main` desplegaría dos veces (una desde Railway y otra desde el pipeline). Para que el pipeline sea el único que despliega, desactiva **Settings > Source > Auto Deploy** en Railway.

### Flujo completo

1. Un integrante sube su rama y abre un pull request hacia `main`.
2. El pipeline corre las pruebas sobre el PR. Si fallan, se corrige antes del merge.
3. El equipo revisa y hace merge a `main`.
4. El push a `main` dispara el pipeline completo: pruebas y después despliegue.
5. Railway construye la nueva versión y reemplaza la anterior. La URL pública ya muestra el cambio.

### Ventajas del despliegue automático

- Cada cambio llega a producción en minutos, en lugar de esperar un despliegue manual.
- Los despliegues son repetibles: siempre siguen los mismos pasos.
- Un cambio que rompe las pruebas nunca llega a producción.
- Si algo sale mal, se revierte con un nuevo commit o desde el historial de despliegues de Railway.

## Evidencias para el reporte PDF

Capturas que el equipo debe incluir:

1. **Git y GitHub**: pantalla del repositorio público, lista de commits (`git log --oneline` o la pestaña Commits), lista de ramas, y el pull request con el merge.
2. **CI**: pestaña Actions con el workflow `Laravel CI/CD`, el detalle del job `tests` con los pasos en verde, y el resumen `Tests: 15 passed`.
3. **Pruebas automáticas**: salida de `php artisan test` en local y el log de las pruebas en GitHub Actions.
4. **Despliegue cloud**: pantalla de Railway con el servicio activo, la URL pública abierta en el navegador, y la pestaña Variables (con los valores sensibles ocultos).
5. **CD**: el job `deploy` en verde dentro de una ejecución disparada por un push a `main`, y el historial de despliegues de Railway.

Explicaciones que deben aparecer en el reporte: qué es Git y el flujo de ramas, qué es CI y sus ventajas, qué valida cada prueba, la diferencia entre desarrollo y producción, y qué es CD con sus ventajas.
