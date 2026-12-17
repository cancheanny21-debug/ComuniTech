# Arquitectura del Sistema — ComuniTech

## 1. Patrón Arquitectónico
ComuniTech implementa una **arquitectura monolítica modular basada en el patrón MVC (Modelo-Vista-Controlador)** sobre **Laravel 13**.

```text
Navegador (Blade + Tailwind CSS + Alpine.js + Chart.js + Leaflet.js)
        │
        ▼
Rutas Web (routes/web.php) + Middlewares (auth, active, role)
        │
        ▼
Form Requests (Validación & Rate Limiting) + Policies (Autorización)
        │
        ▼
Controladores (app/Http/Controllers) + Servicios (AuditService)
        │
        ▼
Modelos Eloquent + Enums (app/Models, app/Enums)
        │
        ▼
MySQL / MariaDB (comunitech_db / comunitech_testing)
```

## 2. Capas Principales
1. **Presentación:** Vistas Blade con componentes reutilizables (`x-logo`), Tailwind CSS v4, modo claro/oscuro persistente en `localStorage`, Alpine.js para interactividad, Chart.js para analítica y Leaflet.js para mapas.
2. **Seguridad y Validación:** `LoginRequest` con `RateLimiter`, `StoreReportRequest` / `UpdateReportStatusRequest` con reglas estrictas, y `ReportPolicy` / `AnnouncementPolicy`.
3. **Lógica de Negocio:** Transacciones `DB::transaction` para creación de reportes, historiales automáticos de estado, notificaciones en base de datos (`DatabaseChannel`) y generación de documentos PDF/XLSX.
4. **Persistencia:** 17 tablas normalizadas en MySQL con integridad referencial, índices compuestos y eliminación lógica (`SoftDeletes`).
