# SOURCE.md — Estructura y Fuentes del Proyecto ComuniTech

## Resumen del Código Fuente
- **`app/Enums/`**: `ReportStatus`, `ReportPriority`, `UserRole`, `AnnouncementType`.
- **`app/Models/`**: `User`, `Role`, `Permission`, `Sector`, `Category`, `ResponsibleEntity`, `Report`, `ReportImage`, `ReportStatusHistory`, `ReportComment`, `ReportAssignment`, `Announcement`, `AuditLog`, `Setting`.
- **`app/Http/Controllers/`**:
  - `PublicController`: Landing page, reportes públicos, avisos públicos y mapa comunitario.
  - `Auth/AuthController`: Autenticación con `LoginRequest` (rate limiting) y registro ciudadano.
  - `DashboardController`: Paneles diferenciados para Ciudadano, Representante Comunitario y Administrador.
  - `ReportController`: CRUD completo de reportes, evidencias, línea de tiempo, cambios de estado, asignación de entidades y comentarios.
  - `AnnouncementController`: CRUD de avisos comunitarios con notificación masiva a ciudadanos.
  - `ReportExportController`: Generación de informes PDF (`DomPDF`) y Excel (`OpenSpout`).
  - `NotificationController`: Centro de notificaciones y marcado como leído.
  - `ProfileController`: Edición de perfil y cambio de contraseña.
  - `Admin/*`: Gestión de usuarios/roles, categorías, sectores, entidades responsables, auditoría y configuraciones.
- **`app/Policies/`**: `ReportPolicy`, `AnnouncementPolicy`.
- **`app/Services/`**: `AuditService` para trazabilidad de acciones.
- **`database/migrations/` y `database/seeders/`**: 13 archivos de migración (17 tablas principales + soporte Laravel) y 8 seeders de demostración para Calderón, Ecuador.
- **`resources/views/`**: Plantillas Blade organizadas en `layouts/`, `components/`, `public/`, `auth/`, `ciudadano/`, `representante/`, `admin/`, `reportes/`, `avisos/`, `informes/`, `notifications/`, `profile/`.
- **`tests/Feature/`**: Suite automatizada (`AuthTest`, `RoleAccessTest`, `ReportWorkflowTest`, `ExportAndAnnouncementTest`, `PublicPagesTest`).
