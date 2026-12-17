<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\Sector;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        AuditService::log('auth.login', 'Inicio de sesión exitoso en la plataforma.', Auth::user());

        return redirect()->intended(route('dashboard'))
            ->with('success', '¡Bienvenido de nuevo a ComuniTech!');
    }

    public function showRegister()
    {
        $sectors = Sector::active()->orderBy('name')->get();

        return view('auth.register', compact('sectors'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->string('name'),
            'email' => $request->string('email'),
            'phone' => $request->input('phone'),
            'sector_id' => $request->input('sector_id'),
            'address' => $request->input('address'),
            'password' => Hash::make($request->string('password')),
            'is_active' => true,
        ]);

        $citizenRole = Role::where('name', UserRole::CIUDADANO->value)->first();
        if ($citizenRole) {
            $user->roles()->attach($citizenRole->id);
        }

        Auth::login($user);

        AuditService::log('auth.register', 'Registro de nuevo ciudadano en ComuniTech.', $user, null, [
            'email' => $user->email,
        ], $user->id);

        return redirect()->route('dashboard')
            ->with('success', 'Cuenta creada exitosamente. Ya puedes reportar problemas comunitarios en Calderón.');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            AuditService::log('auth.logout', 'Cierre de sesión del usuario.', Auth::user());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Has cerrado sesión correctamente.');
    }
}
