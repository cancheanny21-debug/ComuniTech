# Manual Técnico — ComuniTech

## 1. Requisitos de Entorno
- PHP `^8.3` (probado en `8.4.28`) con extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `zip`, `bcmath`.
- Composer `2.x`
- Node.js `18+` y NPM
- MySQL / MariaDB en puerto `3306` (XAMPP)

## 2. Instalación Paso a Paso
```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve --port=8002
```

## 3. Comandos de Mantenimiento
- Limpiar caché de configuración: `php artisan config:clear`
- Ejecutar pruebas automatizadas: `php artisan test`
- Compilar assets en producción: `npm run build`
- Formatear código PHP: `vendor/bin/pint`
