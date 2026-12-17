<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ResponsibleEntityController;
use App\Http\Controllers\Admin\SectorController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportExportController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/reportes-publicos', [PublicController::class, 'reports'])->name('public.reports');
Route::get('/reportes-publicos/{report}', [PublicController::class, 'showReport'])->name('public.reports.show');
Route::get('/avisos-comunitarios', [PublicController::class, 'announcements'])->name('announcements.public');
Route::get('/avisos-comunitarios/{announcement}', [PublicController::class, 'showAnnouncement'])->name('announcements.public.show');
Route::get('/mapa-comunitario', [PublicController::class, 'map'])->name('public.map');

// Autenticación
Route::middleware('guest')->group(function () {
    Route::get('/iniciar-sesion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/iniciar-sesion', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/registrarse', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registrarse', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/cerrar-sesion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Rutas privadas autenticadas
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/panel', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/perfil/contrasena', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notificaciones
    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notificaciones/{id}/leer', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notificaciones/leer-todas', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Reportes (ciudadano, representante y administrador)
    Route::resource('reportes', ReportController::class)->names('reports')->parameters([
        'reportes' => 'report',
    ]);
    Route::post('/reportes/{report}/comentarios', [ReportController::class, 'storeComment'])->name('reports.comments.store');
    Route::delete('/reportes/{report}/imagenes/{image}', [ReportController::class, 'destroyImage'])->name('reports.images.destroy');

    // Gestión de reportes, avisos e informes (Representante y Administrador)
    Route::middleware('role:representante,administrador')->group(function () {
        Route::patch('/reportes/{report}/estado', [ReportController::class, 'updateStatus'])->name('reports.status.update');
        Route::post('/reportes/{report}/asignar-entidad', [ReportController::class, 'assignEntity'])->name('reports.assign-entity');

        Route::resource('avisos', AnnouncementController::class)
            ->except(['show'])
            ->names('announcements')
            ->parameters(['avisos' => 'announcement']);

        Route::get('/informes', [ReportExportController::class, 'index'])->name('exports.index');
        Route::get('/informes/pdf', [ReportExportController::class, 'exportPdf'])->name('exports.pdf');
        Route::get('/informes/excel', [ReportExportController::class, 'exportExcel'])->name('exports.excel');
    });

    // Administración exclusiva (Administrador)
    Route::middleware('role:administrador')->prefix('administracion')->name('admin.')->group(function () {
        Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
        Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('users.update');

        Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categorias', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categorias/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categorias/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/sectores', [SectorController::class, 'index'])->name('sectors.index');
        Route::post('/sectores', [SectorController::class, 'store'])->name('sectors.store');
        Route::put('/sectores/{sector}', [SectorController::class, 'update'])->name('sectors.update');

        Route::get('/entidades', [ResponsibleEntityController::class, 'index'])->name('entities.index');
        Route::post('/entidades', [ResponsibleEntityController::class, 'store'])->name('entities.store');
        Route::put('/entidades/{entity}', [ResponsibleEntityController::class, 'update'])->name('entities.update');
        Route::delete('/entidades/{entity}', [ResponsibleEntityController::class, 'destroy'])->name('entities.destroy');

        Route::get('/auditoria', [AuditLogController::class, 'index'])->name('audit.index');

        Route::get('/configuracion', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/configuracion', [SettingController::class, 'update'])->name('settings.update');
    });
});
