# Base de Datos — ComuniTech (`comunitech_db`)

## 1. Configuración
- **Motor:** MySQL / MariaDB (`10.4.32-MariaDB` vía XAMPP)
- **Puerto:** `3306`
- **Base de datos desarrollo:** `comunitech_db`
- **Base de datos pruebas:** `comunitech_testing`
- **Codificación:** `utf8mb4_unicode_ci`

## 2. Diagrama Entidad-Relación (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ REPORTS : registra
    USERS }o--o{ ROLES : tiene
    ROLES }o--o{ PERMISSIONS : posee
    SECTORS ||--o{ USERS : pertenece
    SECTORS ||--o{ REPORTS : ubica
    CATEGORIES ||--o{ REPORTS : clasifica
    RESPONSIBLE_ENTITIES ||--o{ REPORTS : atiende
    REPORTS ||--o{ REPORT_IMAGES : contiene
    REPORTS ||--o{ REPORT_STATUS_HISTORIES : registra
    REPORTS ||--o{ REPORT_COMMENTS : recibe
    REPORTS ||--o{ REPORT_ASSIGNMENTS : genera
    RESPONSIBLE_ENTITIES ||--o{ REPORT_ASSIGNMENTS : asignado_a
    USERS ||--o{ ANNOUNCEMENTS : publica
    USERS ||--o{ AUDIT_LOGS : ejecuta
```

## 3. Tablas Principales
| Tabla | Propósito |
| --- | --- |
| `users` | Usuarios del sistema (ciudadanos, representantes, administradores) con perfil y `softDeletes` |
| `roles`, `permissions`, `role_user`, `permission_role` | Control de acceso basado en roles y permisos |
| `sectors` | Sectores y barrios de la parroquia Calderón con coordenadas de referencia |
| `categories` | Categorías de problemas comunitarios con icono Lucide y color hexadecimal |
| `responsible_entities` | Entidades responsables (EPMAPS, EEQ, EPMMOP, EMASEO, GAD Calderón) |
| `reports` | Reportes comunitarios con código único `CT-YYYY-00001`, estado, prioridad y coordenadas |
| `report_images` | Evidencias fotográficas asociadas a cada reporte |
| `report_status_histories` | Trazabilidad completa de cada cambio de estado |
| `report_comments` | Comentarios públicos y notas internas de seguimiento |
| `report_assignments` | Bitácora de gestiones realizadas ante entidades responsables |
| `announcements` | Avisos comunitarios publicados |
| `notifications` | Notificaciones internas de Laravel (UUID) |
| `audit_logs` | Registro de auditoría de acciones críticas |
| `settings` | Configuraciones globales del sistema |
