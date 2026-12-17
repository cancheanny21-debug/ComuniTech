<div align="center">

<img src="docs/logo-comunitech.svg" alt="ComuniTech — Tecnología para ayudar a la comunidad" width="420">

# ComuniTech

### *Tecnología para ayudar a la comunidad*

**Plataforma web de comunicación, gestión y seguimiento de problemas comunitarios para la parroquia Calderón, Quito - Ecuador**

![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP 8.4](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-XAMPP%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![GitHub](https://img.shields.io/badge/GitHub-ComuniTech-181717?style=for-the-badge&logo=github&logoColor=white)
![Estado](https://img.shields.io/badge/Estado-Funcional%20%2F%20Producci%C3%B3n%20Acad%C3%A9mica-16A34A?style=for-the-badge)

</div>

---

## Descripción

**ComuniTech** es una plataforma web desarrollada para facilitar la comunicación, el registro, la gestión y el seguimiento de los problemas comunitarios de la parroquia **Calderón (Quito, Ecuador)**. Permite a los habitantes reportar necesidades relacionadas con el **agua potable**, **energía eléctrica**, **infraestructura vial**, **limpieza y medio ambiente**, **seguridad comunitaria** (con advertencia explícita de no sustituir al ECU 911) y otros servicios básicos, brindando trazabilidad transparente entre ciudadanos, representantes comunitarios y entidades responsables.

---

## Características principales

- **Autenticación segura de usuarios:** Registro ciudadano, inicio de sesión con limitación de intentos (rate limiting) y protección de rutas privadas.
- **Gestión de roles y permisos:** Roles diferenciados (`Ciudadano`, `Representante comunitario` y `Administrador`) respaldados por middleware y policies.
- **Registro de reportes comunitarios:** CRUD completo con código único autogenerado (`CT-YYYY-00001`), categorías configurables, sectores de Calderón, prioridades y filtros por fecha, categoría, sector, estado y prioridad.
- **Seguimiento de problemas:** Flujo de 7 estados (`Pendiente`, `En revisión`, `Validado`, `Remitido`, `En proceso`, `Resuelto`, `Rechazado`) con línea de tiempo visual y confirmación explícita obligatoria para marcar como resuelto.
- **Evidencias fotográficas:** Carga de hasta 4 fotografías validadas por reporte con vista previa en modal.
- **Geolocalización:** Selección interactiva en mapa y mapa público comunitario con **Leaflet.js** y **OpenStreetMap**, solicitando autorización al usuario antes de consultar la ubicación del dispositivo y protegiendo direcciones privadas.
- **Avisos comunitarios:** Publicación y gestión de cortes programados, reuniones, jornadas de limpieza y comunicados locales.
- **Notificaciones internas:** Campana con contador de mensajes no leídos y centro de notificaciones al registrar reportes, actualizar estados, comentar o publicar avisos.
- **Panel administrativo y por rol:** Dashboards diferenciados con métricas reales obtenidas directamente desde MySQL.
- **Estadísticas dinámicas:** Gráficos de barras, circular y líneas mensuales generados con **Chart.js**.
- **Generación de informes PDF y Excel:** Exportación filtrada en `.pdf` (`DomPDF`) y `.xlsx` (`OpenSpout`) con encabezado institucional y resumen estadístico.
- **Diseño moderno y responsive:** Interfaz minimalista con modo claro/oscuro, barra lateral desplegable, modales e indicadores de carga.

---

## Tecnologías utilizadas

| Capa | Tecnologías |
| --- | --- |
| **Backend** | Laravel 13 (`^13.0`), PHP `8.3+` (verificado en `8.4.28`), Composer |
| **Base de datos** | MySQL / MariaDB mediante XAMPP (puerto `3306`) y phpMyAdmin |
| **Frontend** | Blade Templates, HTML5, CSS3, Tailwind CSS v4, JavaScript, Alpine.js, Vite |
| **Visualización y mapas** | Chart.js, Leaflet.js, OpenStreetMap, Lucide Icons |
| **Exportación** | `barryvdh/laravel-dompdf` (PDF), `openspout/openspout` (Excel `.xlsx`) |
| **Control de versiones** | Git y GitHub |

---

## Capturas de pantalla

Las siguientes capturas corresponden al funcionamiento real de ComuniTech ejecutándose localmente con Laravel 13 y MySQL (`http://127.0.0.1:8002`).

### Página principal y vista móvil
| Página principal (escritorio) | Interfaz móvil responsive |
| :---: | :---: |
| ![Página principal](docs/screenshots/01-home.png) | ![Interfaz móvil](docs/screenshots/08-mobile.png) |

### Autenticación ciudadana
| Inicio de sesión | Registro de usuarios |
| :---: | :---: |
| ![Inicio de sesión](docs/screenshots/02-login.png) | ![Registro de usuarios](docs/screenshots/03-register.png) |

### Panel administrativo y mapa comunitario
| Dashboard administrativo | Mapa comunitario (Leaflet + OpenStreetMap) |
| :---: | :---: |
| ![Dashboard administrativo](docs/screenshots/04-dashboard-admin.png) | ![Mapa comunitario](docs/screenshots/07-mapa-comunitario.png) |

### Registro y seguimiento de reportes
| Formulario de reportes | Seguimiento y línea de tiempo |
| :---: | :---: |
| ![Formulario de reportes](docs/screenshots/05-formulario-reporte.png) | ![Seguimiento de problemas](docs/screenshots/06-seguimiento-reporte.png) |

---

## Instalación del proyecto

### 1. Clonar el repositorio

```bash
git clone https://github.com/cancheanny21-debug/ComuniTech.git
cd ComuniTech
```

### 2. Instalar las dependencias

```bash
composer install
npm install
```

### 3. Crear el archivo de configuración en PowerShell

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4. Iniciar el servicio de base de datos desde XAMPP

Abrir el **Panel de Control de XAMPP** e iniciar **Apache** y **MySQL** en el puerto `3306`.

### 5. Acceder a phpMyAdmin y crear la base de datos `comunitech_db`

Ingresar a `http://localhost/phpmyadmin` y crear la base de datos `comunitech_db` con cotejamiento `utf8mb4_unicode_ci` (opcionalmente crear `comunitech_testing` para pruebas automatizadas).

### 6. Configurar las variables de entorno

Verificar en `.env`:

```env
APP_NAME=ComuniTech
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8002

APP_LOCALE=es
APP_FALLBACK_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=comunitech_db
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Ejecutar las migraciones y seeders

```bash
php artisan migrate --seed
php artisan storage:link
```

### 8. Compilar los recursos visuales

```bash
npm run build
```

### 9. Iniciar el servidor local

```bash
php artisan serve --port=8002
```

### 10. Acceder al sistema

Abrir en el navegador: [http://127.0.0.1:8002](http://127.0.0.1:8002)

> **Cuentas de demostración (exclusivas para entorno local):**
> - **Administrador:** `admin@comunitech.ec` / `ComuniTech2027!`
> - **Representante comunitario:** `representante@comunitech.ec` / `ComuniTech2027!`
> - **Ciudadano:** `ciudadano@comunitech.ec` / `ComuniTech2027!`

---

## Arquitectura MVC

ComuniTech sigue una arquitectura **monolítica modular basada en el patrón MVC**:

- **Modelos (`app/Models/` y `app/Enums/`):** Encapsulan las entidades Eloquent, relaciones, ámbitos públicos y enums tipados (`ReportStatus`, `ReportPriority`, `UserRole`, `AnnouncementType`).
- **Vistas (`resources/views/`):** Plantillas Blade modulares organizadas por rol y módulo (`public`, `auth`, `ciudadano`, `representante`, `admin`, `reportes`, `avisos`, `informes`, `layouts`, `components`).
- **Controladores (`app/Http/Controllers/`):** Orquestan las solicitudes HTTP tras pasar por Form Requests, middlewares y policies, delegando auditoría y generación de documentos a servicios dedicados.

---

## Estructura de carpetas

```text
COMUNITECH/
├── app/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   └── Auth/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Notifications/
│   ├── Policies/
│   └── Services/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docs/
│   ├── screenshots/
│   ├── ARQUITECTURA.md
│   ├── BASE_DE_DATOS.md
│   ├── MANUAL_TECNICO.md
│   ├── MANUAL_USUARIO.md
│   ├── PRUEBAS.md
│   ├── REQUISITOS.md
│   └── SEGURIDAD.md
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── avisos/
│       ├── ciudadano/
│       ├── components/
│       ├── informes/
│       ├── layouts/
│       ├── notifications/
│       ├── partials/
│       ├── profile/
│       ├── public/
│       ├── reportes/
│       └── representante/
├── routes/
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── README.md
├── SKILL.md
└── SOURCE.md
```

---

## Diagrama entidad-relación

```mermaid
erDiagram
    USERS ||--o{ REPORTS : registra
    USERS }o--o{ ROLES : posee
    ROLES }o--o{ PERMISSIONS : incluye
    SECTORS ||--o{ USERS : agrupa
    SECTORS ||--o{ REPORTS : ubica
    CATEGORIES ||--o{ REPORTS : clasifica
    RESPONSIBLE_ENTITIES ||--o{ REPORTS : atiende
    REPORTS ||--o{ REPORT_IMAGES : adjunta
    REPORTS ||--o{ REPORT_STATUS_HISTORIES : registra
    REPORTS ||--o{ REPORT_COMMENTS : recibe
    REPORTS ||--o{ REPORT_ASSIGNMENTS : genera
    RESPONSIBLE_ENTITIES ||--o{ REPORT_ASSIGNMENTS : gestiona
    USERS ||--o{ ANNOUNCEMENTS : publica
    USERS ||--o{ AUDIT_LOGS : audita
```

---

## Requisitos del sistema

- **Sistema operativo:** Windows 10/11 (compatible con Linux/macOS).
- **PHP:** `>= 8.3` (probado con PHP `8.4.28`) con extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `zip`, `bcmath`.
- **Base de datos:** MySQL 8+ o MariaDB 10.4+ (XAMPP) en puerto `3306`.
- **Node.js / NPM:** Node `18+` y NPM para compilar recursos con Vite.
- **Composer:** `2.x`.

---

## Roles y funcionalidades

| Rol | Funcionalidades principales |
| --- | --- |
| **Ciudadano** | Registro e inicio de sesión, edición de perfil, creación y edición de reportes propios, carga de fotografías, selección de ubicación en mapa, seguimiento por línea de tiempo, comentarios, notificaciones y lectura de avisos. |
| **Representante comunitario** | Panel estadístico con gráficos y mapa, validación y priorización de reportes, cambio de estado con confirmación de solución, registro de gestiones ante entidades responsables, publicación de avisos y exportación de informes PDF y Excel. |
| **Administrador** | Control total de usuarios, roles, categorías, sectores, entidades responsables, reportes, avisos, informes PDF/Excel, registros de auditoría y configuraciones globales del sistema. |

---

## Pruebas automatizadas

Las pruebas automatizadas se ejecutan contra la base de datos independiente `comunitech_testing` configurada en `phpunit.xml`:

```bash
php artisan test
```

Cobertura validada (`16 passed / 77 assertions`):
- Registro, autenticación e inhabilitación de usuarios (`AuthTest`).
- Control de acceso por roles y rutas protegidas (`RoleAccessTest`).
- Flujo completo de reportes, generación de códigos `CT-YYYY-00001`, carga de imágenes, confirmación obligatoria para resolver y asignación a entidades (`ReportWorkflowTest`).
- Generación real de informes PDF y Excel y notificaciones de avisos (`ExportAndAnnouncementTest`).
- CRUD administrativo de categorías, sectores y entidades (`AdminManagementTest`).
- Renderizado de páginas públicas con datos reales de BD (`PublicPagesTest`).

---

## Medidas de seguridad

- Protección CSRF en todos los formularios.
- Validación estricta mediante **Form Requests** dedicados.
- Escapado automático XSS en Blade y consultas parametrizadas Eloquent contra inyección SQL.
- Cifrado de contraseñas con **Bcrypt**.
- Control de acceso mediante middleware (`EnsureUserHasRole`, `EnsureUserIsActive`) y policies (`ReportPolicy`, `AnnouncementPolicy`).
- Limitación de intentos de inicio de sesión (`RateLimiter`).
- Validación de tipos MIME y tamaño máximo para evidencias fotográficas.
- Protección de datos personales y direcciones privadas en reportes públicos y mapa comunitario.
- Registro de auditoría (`audit_logs`) y exclusión de credenciales sensibles en `.gitignore`.

---

## Solución de errores frecuentes

| Problema | Solución |
| --- | --- |
| **Error de conexión MySQL (`10061`)** | Verificar que el módulo MySQL en XAMPP esté iniciado en el puerto `3306` y que exista la base de datos `comunitech_db`. |
| **Imágenes subidas no se visualizan** | Ejecutar `php artisan storage:link` para enlazar `public/storage` con `storage/app/public`. |
| **Estilos o gráficos no cargan** | Ejecutar `npm install` y `npm run build` para generar el manifiesto en `public/build`. |
| **Puerto 8002 ocupado** | Ejecutar en un puerto alterno libre: `php artisan serve --port=8003`. |

---

## Estado actual del proyecto

- **Estado:** Completamente funcional, probado y documentado para demostración académica.
- **Documentación adicional disponible:**
  - [docs/REQUISITOS.md](docs/REQUISITOS.md)
  - [docs/ARQUITECTURA.md](docs/ARQUITECTURA.md)
  - [docs/BASE_DE_DATOS.md](docs/BASE_DE_DATOS.md)
  - [docs/MANUAL_USUARIO.md](docs/MANUAL_USUARIO.md)
  - [docs/MANUAL_TECNICO.md](docs/MANUAL_TECNICO.md)
  - [docs/PRUEBAS.md](docs/PRUEBAS.md)
  - [docs/SEGURIDAD.md](docs/SEGURIDAD.md)

---

## Mejoras futuras

- Envío de notificaciones por correo electrónico institucional o WhatsApp/SMS mediante colas configurables.
- Autenticación de doble factor (2FA) para cuentas administrativas.
- Aplicación móvil progresiva (PWA) para captura offline en campo.
- Integración vía API REST con sistemas municipales cuando exista convenio oficial.

---

## Autoría

- **Desarrolladora:** Anny Liseth Canche Montaño
- **GitHub:** [https://github.com/cancheanny21-debug](https://github.com/cancheanny21-debug)
- **Institución:** Instituto Superior Tecnológico Alberto Enríquez (ISTAE)
- **Carrera:** Desarrollo de Software
- **Proyecto:** ComuniTech
