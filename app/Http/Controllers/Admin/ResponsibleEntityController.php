<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResponsibleEntity;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResponsibleEntityController extends Controller
{
    public function index()
    {
        $entities = ResponsibleEntity::withCount('reports')->orderBy('name')->get();

        return view('admin.entities.index', compact('entities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:responsible_entities,name'],
            'service_type' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'observations' => ['nullable', 'string', 'max:1000'],
        ]);

        $entity = ResponsibleEntity::create(array_merge($validated, ['is_active' => true]));

        AuditService::log('admin.entity_created', "Registro de entidad responsable: {$entity->name}.", $entity);

        return back()->with('success', "Entidad {$entity->name} registrada correctamente.");
    }

    public function update(Request $request, ResponsibleEntity $entity): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('responsible_entities', 'name')->ignore($entity->id)],
            'service_type' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'observations' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $entity->update(array_merge($validated, [
            'is_active' => $request->boolean('is_active', true),
        ]));

        AuditService::log('admin.entity_updated', "Actualización de entidad responsable: {$entity->name}.", $entity);

        return back()->with('success', "Entidad {$entity->name} actualizada.");
    }

    public function destroy(ResponsibleEntity $entity): RedirectResponse
    {
        if ($entity->reports()->exists()) {
            return back()->withErrors(['entity' => 'No se puede eliminar una entidad con reportes asignados. Desactívala en su lugar.']);
        }

        $name = $entity->name;
        $entity->delete();

        AuditService::log('admin.entity_deleted', "Eliminación de entidad responsable: {$name}.", $entity);

        return back()->with('success', "Entidad {$name} eliminada.");
    }
}
