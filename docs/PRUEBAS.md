# Documentación de Pruebas — ComuniTech

## 1. Estrategia de Pruebas
Las pruebas automatizadas se ejecutan mediante PHPUnit (`php artisan test`) sobre una base de datos MySQL independiente (`comunitech_testing`) configurada en `phpunit.xml`, garantizando que los datos de desarrollo en `comunitech_db` no se vean afectados.

## 2. Cobertura Implementada (`tests/Feature/`)
- **`AuthTest`:** Registro ciudadano con asignación automática de rol, inicio de sesión válido y bloqueo de usuarios inactivos.
- **`RoleAccessTest`:** Verificación de rutas privadas, bloqueo `403` para ciudadanos en rutas administrativas/exportación, acceso parcial para representantes y acceso total para administradores.
- **`ReportWorkflowTest`:** Creación de reportes con código `CT-YYYY-00001` y carga de evidencia fotográfica, exigencia de confirmación explícita para marcar como `Resuelto`, y registro de gestión ante entidades responsables.
- **`ExportAndAnnouncementTest`:** Descarga real de informes en formato PDF (`application/pdf`) y Excel (`.xlsx`), publicación de avisos y envío de notificaciones internas.
- **`AdminManagementTest`:** Creación y actualización de categorías, sectores y entidades responsables desde el módulo de administración.
- **`PublicPagesTest`:** Renderizado de páginas públicas con datos sembrados en BD.

## 3. Última Ejecución Verificada
- **Comando:** `php artisan test`
- **Resultado:** `16 passed (77 assertions)` — `0 failed`.
