<img width="1000" height="260" alt="banner" src="https://github.com/user-attachments/assets/0deb475a-7ef4-4df5-ab31-8fa24a4c54e1" />
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 260" width="1000" height="260" xmlns:c2pa="http://c2pa.org/manifest">
  <defs>
    <linearGradient id="fondo" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="100%" stop-color="#1e1b4b"/>
    </linearGradient>
    <linearGradient id="titulo" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="#38bdf8"/>
      <stop offset="50%" stop-color="#a78bfa"/>
      <stop offset="100%" stop-color="#f472b6"/>
    </linearGradient>
  </defs>

  <rect width="1000" height="260" fill="url(#fondo)"/>

  <!-- Círculos flotando -->
  <circle cx="120" cy="60" r="70" fill="#38bdf8" opacity="0.15">
    <animateTransform attributeName="transform" type="translate" values="0 0; 40 30; 0 0" dur="8s" repeatCount="indefinite"/>
  </circle>
  <circle cx="880" cy="200" r="90" fill="#f472b6" opacity="0.12">
    <animateTransform attributeName="transform" type="translate" values="0 0; -50 -20; 0 0" dur="10s" repeatCount="indefinite"/>
  </circle>



  

  <!-- Línea de pulso que recorre el banner -->
  <line x1="0" y1="210" x2="1000" y2="210" stroke="#334155" stroke-width="2"/>
  <rect x="-200" y="207" width="200" height="6" rx="3" fill="#38bdf8">
    <animate attributeName="x" values="-200;1000" dur="3s" repeatCount="indefinite"/>
  </rect>



  <line x1="0" y1="210" x2="1000" y2="210" stroke="#334155" stroke-width="2"/>
  <rect x="-200" y="207" width="200" height="6" rx="3" fill="#38bdf8">
    <animate attributeName="x" values="-200;1000" dur="3s" repeatCount="indefinite"/>
  </rect>




<p align="center">
  <img src="./banner.svg" alt="E-commerce CI/CD" width="100%"/>
</p>

<p align="center">
  <a href="https://github.com/OWNER/REPO/actions/workflows/laravel.yml">
    <img src="https://github.com/OWNER/REPO/actions/workflows/laravel.yml/badge.svg" alt="CI/CD"/>
  </a>
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12"/>
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white" alt="PHP 8.2"/>
  <img src="https://img.shields.io/badge/Tests-16%20pasando-22c55e" alt="Tests"/>
  <img src="https://img.shields.io/badge/Deploy-Railway-0B0D0E?logo=railway&logoColor=white" alt="Railway"/>
</p>

<h3 align="center">Aplicación de e-commerce con verificación en dos pasos, pruebas automáticas e integración y despliegue continuos</h3>

<p align="center">
  <a href="https://web-production-46893f80.up.railway.app"><b>🌐 Ver la aplicación en producción</b></a>
</p>

---

## 📖 Descripción

Proyecto de la **Unidad 4** de Programación Web Avanzada. Tomamos el sistema del **Mini Proyecto 3** (Laravel 12 con inicio de sesión en dos pasos) y lo convertimos en una aplicación publicada en internet, con un pipeline de **Integración Continua** que corre las pruebas en cada cambio y un flujo de **Despliegue Continuo** que publica automáticamente cada cambio que llega a `main`.

## 🧭 Flujo de trabajo

```mermaid
flowchart LR
    A[💻 Push o Pull Request] --> B[⚙️ GitHub Actions]
    B --> C{🧪 Pruebas}
    C -- Fallan --> X[❌ Se detiene]
    C -- Pasan --> D{¿Rama main?}
    D -- No --> E[✅ Solo CI]
    D -- Sí --> F[🚀 Railway]
    F --> G[🌐 Producción]
```

| Etapa | Qué hace |
|---|---|
| **CI** | Instala PHP y dependencias, compila assets, prepara SQLite, migra, ejecuta seeders y corre las pruebas |
| **CD** | Solo en `main`, y solo si el CI pasó: envía el código a Railway con `railway up` |
| **Producción** | Migraciones, seeders y `storage:link` al arrancar (ver `Procfile`) |

## 🔀 Git y GitHub

**Flujo que seguimos**

1. Nunca trabajamos directo en `main`.
2. Cada integrante crea una rama con un nombre descriptivo (`feat/...`, `fix/...`).
3. Hacemos commits pequeños y con mensaje claro.
4. Subimos la rama y abrimos un **Pull Request** hacia `main`.
5. El CI corre en el PR; si pasa, hacemos merge.

**Ramas y Pull Requests usados**

| Rama | Pull Request | Contenido |
|---|---|---|
| `feat/ci-cd-unidad-4` | #1 | Pipeline de CI/CD con GitHub Actions |
| `feat/resend-mail` | #2 | Envío de correo con Resend |
| `fix/package-lock` | #3 | Se agrega `package-lock.json` para que `npm ci` funcione en el CI |

## 🔄 Integración Continua (CI)

El workflow está en `.github/workflows/laravel.yml` y se ejecuta en cada `push` y en cada `pull_request` hacia `main`.

**¿Qué es CI?** Es la práctica de integrar los cambios al repositorio con frecuencia y validarlos automáticamente con pruebas, para detectar errores antes de que lleguen a producción.

**Pasos del pipeline:**

1. Clonar el repositorio
2. Instalar PHP 8.2
3. Instalar dependencias de Composer
4. Instalar dependencias de Node y compilar assets (`npm ci` y `npm run build`)
5. Configurar el entorno (`.env`) y SQLite para pruebas
6. Ejecutar migraciones y seeders
7. Ejecutar las pruebas automáticas (`php artisan test`)

**Ventajas de automatizar las pruebas:** cada cambio se valida igual, sin depender de que alguien se acuerde de correrlas; los errores aparecen en el PR, antes del merge; y el equipo sabe en todo momento si `main` está estable.

## 🧪 Pruebas automáticas

Las pruebas viven en `tests/Feature/` y cubren:

- La página principal y el login responden correctamente
- El dashboard exige autenticación y niega el acceso por rol
- Un login incorrecto muestra error
- Un producto se guarda en la base de datos
- Un usuario autenticado puede entrar al dashboard
- El código de verificación inválido no inicia sesión

Para correrlas en tu computadora:

```bash
php artisan test
```

## 🚀 Despliegue continuo (CD)

Cuando un cambio llega a `main` y el CI pasa, el job **Despliegue continuo (Railway)** publica la aplicación automáticamente con `railway up`. El token de Railway está guardado como secreto de GitHub (`RAILWAY_TOKEN`), así que no aparece en el código.

**¿Qué es CD?** Es la práctica de dejar listo para producción cada cambio validado, y publicarlo de forma automática.

**Ventajas:** cada cambio llega a producción sin pasos manuales, se reduce el error humano y la versión publicada siempre corresponde a un commit que pasó las pruebas.

## ☁️ Despliegue en la nube

| Elemento | Valor |
|---|---|
| Plataforma | Railway |
| URL pública | https://web-production-46893f80.up.railway.app |
| Base de datos | SQLite (se reinicia en cada despliegue) |
| Correo | Resend |

**Variables de entorno configuradas en Railway** (solo los nombres; los valores son secretos):

`APP_NAME`, `APP_ENV`, `APP_DEBUG`, `APP_KEY`, `APP_URL`, `LOG_CHANNEL`, `LOG_LEVEL`, `DB_CONNECTION`, `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK`, `MAIL_MAILER`, `RESEND_API_KEY`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`

**Desarrollo vs producción**

| Aspecto | Desarrollo (tu computadora) | Producción (Railway) |
|---|---|---|
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` (muestra errores detallados) | `false` (no expone errores) |
| Correo | `MAIL_MAILER=log` (el código aparece en el log) | `MAIL_MAILER=resend` (correo real) |
| Configuración | archivo `.env` local | variables en Railway |
| Base de datos | SQLite local | SQLite en el contenedor, se reinicia en cada despliegue |

> ⚠️ En el plan gratuito de Resend, el código de verificación solo llega al correo de la cuenta del administrador. Para entrar en producción usa esa cuenta.

## 💻 Instalación local

```bash
git clone https://github.com/OWNER/REPO.git
cd REPO
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

> Para ver el código de verificación en local sin enviar correos, pon `MAIL_MAILER=log` en tu `.env`. El código aparece en `storage/logs/laravel.log`.

## ✨ Funcionalidades

- 🔐 Inicio de sesión con verificación en dos pasos por correo
- 👥 Roles: administrador, gerente, vendedor y comprador, con permisos por rol
- 📦 Gestión de productos
- 📊 Dashboard protegido por autenticación

## 👥 Equipo

| Integrante | Rol en el proyecto |
|---|---|
| Nombre del integrante 1 | Pruebas y CI |
| Nombre del integrante 2 | Pruebas de productos y login |
| Nombre del integrante 3 | Verificación en dos pasos y documentación |
| Axel | CI/CD, despliegue y Railway |

---

<p align="center"><sub>Hecho con 💜 para la Unidad 4 de Programación Web Avanzada</sub></p>
