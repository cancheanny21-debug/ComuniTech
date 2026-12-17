<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['roles', 'sector'])->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $roleName = $request->string('role');
            $query->whereHas('roles', fn ($q) => $q->where('name', $roleName));
        }

        $users = $query->paginate(12)->withQueryString();
        $roles = Role::all();
        $sectors = Sector::active()->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles', 'sectors'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['required', 'boolean'],
            'sector_id' => ['nullable', 'exists:sectors,id'],
        ]);

        if ($user->id === $request->user()->id && ! $validated['is_active']) {
            return back()->withErrors(['user' => 'No puedes desactivar tu propia cuenta de administrador.']);
        }

        $oldRole = $user->primaryRoleName();
        $user->update([
            'is_active' => (bool) $validated['is_active'],
            'sector_id' => $validated['sector_id'] ?? $user->sector_id,
        ]);
        $user->roles()->sync([$validated['role_id']]);
        $newRole = Role::find($validated['role_id'])?->name;

        AuditService::log(
            'admin.user_updated',
            "Actualización de usuario {$user->email} (rol: {$newRole}, activo: " . ($user->is_active ? 'sí' : 'no') . ').',
            $user,
            ['role' => $oldRole],
            ['role' => $newRole, 'is_active' => $user->is_active]
        );

        return back()->with('success', "Usuario {$user->name} actualizado correctamente.");
    }
}
