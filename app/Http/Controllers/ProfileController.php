<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Sector;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $sectors = Sector::active()->orderBy('name')->get();

        return view('profile.edit', compact('user', 'sectors'));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $old = $user->only(['name', 'email', 'phone', 'sector_id', 'address']);

        $user->update($request->validated());

        AuditService::log('profile.updated', 'Actualización de perfil de usuario.', $user, $old, $user->only(['name', 'email', 'phone', 'sector_id', 'address']));

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditService::log('profile.password_updated', 'Cambio de contraseña realizado por el usuario.', $request->user());

        return back()->with('success', 'Contraseña actualizada con éxito.');
    }
}
