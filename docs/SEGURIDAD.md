# Seguridad Informática — ComuniTech

## Medidas Implementadas
1. **Protección CSRF:** Token `@csrf` obligatorio en todos los formularios POST/PUT/PATCH/DELETE.
2. **Validación mediante Form Requests:** Validación estricta de tipos, longitudes y reglas de negocio en `LoginRequest`, `RegisterRequest`, `StoreReportRequest`, `UpdateReportRequest`, `UpdateReportStatusRequest`, `AssignEntityRequest` y `StoreAnnouncementRequest`.
3. **Limitación de intentos (Rate Limiting):** `LoginRequest` limita a 5 intentos fallidos por correo/IP antes de bloquear temporalmente por 60 segundos.
4. **Control de acceso por roles y Policies:** Middleware `EnsureUserHasRole`, `EnsureUserIsActive`, `ReportPolicy` y `AnnouncementPolicy`.
5. **Seguridad de contraseñas:** Hashing seguro mediante Bcrypt (`password => 'hashed'` / `Hash::make`).
6. **Prevención XSS e Inyección SQL:** Escapado automático en Blade (`{{ }}`) y consultas parametrizadas mediante Eloquent ORM.
7. **Validación de archivos e imágenes:** Restricción a `image`, formatos `jpg, jpeg, png, webp` y tamaño máximo configurable desde `settings`.
8. **Protección de privacidad:** En vistas públicas y mapa se ocultan datos personales del ciudadano y direcciones exactas por defecto.
9. **Auditoría:** Registro en `audit_logs` mediante `AuditService` con IP, usuario y descripción.
10. **Gestión de secretos:** `.env` y `.env.testing` excluidos en `.gitignore`.
