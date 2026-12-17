---
name: comunitech-platform
description: Guía operativa, arquitectura y flujo de desarrollo de la plataforma comunitaria ComuniTech en Laravel 13 y MySQL.
---

# ComuniTech — Skill de Desarrollo y Operación

## Propósito
ComuniTech ("Tecnología para ayudar a la comunidad") es una plataforma web MVC en Laravel 13 diseñada para la comunidad de Calderón, Quito - Ecuador, orientada al registro, gestión y seguimiento de problemas de servicios básicos.

## Stack Técnico
- **Backend:** PHP 8.4+, Laravel 13 (`^13.0`)
- **Base de datos:** MySQL / MariaDB (puerto `3306`, BD desarrollo `comunitech_db`, BD pruebas `comunitech_testing`)
- **Frontend:** Blade, Tailwind CSS v4, Alpine.js, Chart.js, Leaflet.js + OpenStreetMap, Lucide Icons, Vite
- **Reportes:** `barryvdh/laravel-dompdf` (PDF) y `openspout/openspout` (Excel `.xlsx`)

## Convenciones clave del proyecto
1. **Control de acceso:** Middleware `role` (`EnsureUserHasRole`), `active` (`EnsureUserIsActive`) y Policies (`ReportPolicy`, `AnnouncementPolicy`).
2. **Estados de reportes:** Gestionados mediante `App\Enums\ReportStatus`. Marcar un reporte como `resuelto` requiere confirmación explícita (`confirm_resolution = 1`) y registra automáticamente `ReportStatusHistory`, `AuditLog` y notificación al ciudadano.
3. **Privacidad:** En rutas públicas (`/reportes-publicos`, `/mapa-comunitario`) se ocultan datos personales del ciudadano y direcciones exactas salvo autorización explícita (`show_exact_location`).
4. **Pruebas:** Ejecutar `php artisan test` siempre contra `comunitech_testing` configurada en `phpunit.xml` sin alterar `comunitech_db`.
