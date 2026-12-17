# Requisitos del Sistema — ComuniTech

## 1. Objetivo General
Desarrollar una plataforma web moderna, segura y modular para que los habitantes de la parroquia **Calderón (Quito, Ecuador)** comuniquen, registren y den seguimiento a problemas de servicios básicos, facilitando la articulación entre ciudadanos, representantes comunitarios y entidades responsables.

## 2. Requisitos Funcionales
- **RF-01 Landing Page Pública:** Presentación institucional, estadísticas reales desde BD, servicios comunitarios, reportes recientes, avisos y mapa comunitario.
- **RF-02 Autenticación y Roles:** Registro ciudadano, inicio de sesión con limitación de intentos, y control de acceso por roles (`ciudadano`, `representante`, `administrador`).
- **RF-03 Gestión de Reportes:** CRUD completo con código único automático (`CT-YYYY-00001`), categorías configurables, sectores de Calderón, prioridad, evidencias fotográficas y filtros avanzados.
- **RF-04 Seguimiento y Estados:** Flujo completo (`Pendiente`, `En revisión`, `Validado`, `Remitido`, `En proceso`, `Resuelto`, `Rechazado`) con línea de tiempo visual y confirmación explícita obligatoria para marcar como `Resuelto`.
- **RF-05 Geolocalización:** Integración con Leaflet.js y OpenStreetMap para seleccionar coordenadas y visualizar mapa comunitario con privacidad protegida.
- **RF-06 Avisos Comunitarios:** Publicación de comunicados, cortes programados, reuniones y jornadas de limpieza.
- **RF-07 Entidades Responsables:** Registro de entidades y bitácora manual de gestiones realizadas.
- **RF-08 Notificaciones:** Campana con contador de no leídos y centro de notificaciones internas.
- **RF-09 Informes:** Exportación filtrada en formatos **PDF** y **Excel (.xlsx)**.
- **RF-10 Auditoría y Configuración:** Registro de acciones críticas y parámetros globales administrables.

## 3. Requisitos No Funcionales
- **Seguridad:** CSRF, Form Requests, hashing Bcrypt, Policies, Middleware, validación de archivos e imágenes, prevención XSS/SQLi.
- **Usabilidad:** Diseño responsive, modo claro/oscuro, indicadores de carga y estados vacíos claros.
- **Mantenibilidad:** Arquitectura monolítica modular MVC en Laravel 13 y PHP 8.4+.
