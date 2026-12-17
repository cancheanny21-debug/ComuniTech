<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Reportes
            ['name' => 'reports.view_own', 'display_name' => 'Ver reportes propios', 'module' => 'reportes'],
            ['name' => 'reports.view_all', 'display_name' => 'Ver todos los reportes', 'module' => 'reportes'],
            ['name' => 'reports.create', 'display_name' => 'Registrar reportes', 'module' => 'reportes'],
            ['name' => 'reports.update_own', 'display_name' => 'Editar reportes propios', 'module' => 'reportes'],
            ['name' => 'reports.manage', 'display_name' => 'Gestionar y validar reportes', 'module' => 'reportes'],
            ['name' => 'reports.change_status', 'display_name' => 'Actualizar estados de reportes', 'module' => 'reportes'],
            ['name' => 'reports.assign_entity', 'display_name' => 'Asignar entidad responsable', 'module' => 'reportes'],
            ['name' => 'reports.comment', 'display_name' => 'Comentar en reportes', 'module' => 'reportes'],
            ['name' => 'reports.export', 'display_name' => 'Generar informes PDF y Excel', 'module' => 'informes'],

            // Avisos
            ['name' => 'announcements.view', 'display_name' => 'Consultar avisos comunitarios', 'module' => 'avisos'],
            ['name' => 'announcements.manage', 'display_name' => 'Publicar y gestionar avisos', 'module' => 'avisos'],

            // Administración
            ['name' => 'categories.manage', 'display_name' => 'Administrar categorías', 'module' => 'administracion'],
            ['name' => 'sectors.manage', 'display_name' => 'Administrar sectores', 'module' => 'administracion'],
            ['name' => 'entities.manage', 'display_name' => 'Administrar entidades responsables', 'module' => 'administracion'],
            ['name' => 'users.manage', 'display_name' => 'Administrar usuarios y roles', 'module' => 'administracion'],
            ['name' => 'settings.manage', 'display_name' => 'Gestionar configuraciones', 'module' => 'administracion'],
            ['name' => 'audit.view', 'display_name' => 'Consultar registros de auditoría', 'module' => 'auditoria'],
        ];

        $permissionModels = [];
        foreach ($permissions as $perm) {
            $permissionModels[$perm['name']] = Permission::updateOrCreate(
                ['name' => $perm['name']],
                $perm
            );
        }

        $ciudadano = Role::updateOrCreate(
            ['name' => UserRole::CIUDADANO->value],
            [
                'display_name' => 'Ciudadano',
                'description' => 'Habitante de Calderón que registra problemas comunitarios y da seguimiento a sus reportes.',
            ]
        );

        $representante = Role::updateOrCreate(
            ['name' => UserRole::REPRESENTANTE->value],
            [
                'display_name' => 'Representante Comunitario',
                'description' => 'Líder barrial o delegado encargado de validar, priorizar, gestionar reportes y publicar avisos.',
            ]
        );

        $admin = Role::updateOrCreate(
            ['name' => UserRole::ADMINISTRADOR->value],
            [
                'display_name' => 'Administrador',
                'description' => 'Administrador integral de la plataforma ComuniTech.',
            ]
        );

        $ciudadano->permissions()->sync([
            $permissionModels['reports.view_own']->id,
            $permissionModels['reports.create']->id,
            $permissionModels['reports.update_own']->id,
            $permissionModels['reports.comment']->id,
            $permissionModels['announcements.view']->id,
        ]);

        $representante->permissions()->sync([
            $permissionModels['reports.view_own']->id,
            $permissionModels['reports.view_all']->id,
            $permissionModels['reports.create']->id,
            $permissionModels['reports.manage']->id,
            $permissionModels['reports.change_status']->id,
            $permissionModels['reports.assign_entity']->id,
            $permissionModels['reports.comment']->id,
            $permissionModels['reports.export']->id,
            $permissionModels['announcements.view']->id,
            $permissionModels['announcements.manage']->id,
        ]);

        $admin->permissions()->sync(collect($permissionModels)->pluck('id')->all());
    }
}
