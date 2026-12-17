<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('group')->orderBy('id')->get();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $settings = Setting::all();

        foreach ($settings as $setting) {
            if ($setting->type === 'boolean') {
                Setting::setValue($setting->key, $request->has("settings.{$setting->key}") ? '1' : '0');
            } elseif ($request->has("settings.{$setting->key}")) {
                Setting::setValue($setting->key, $request->input("settings.{$setting->key}"));
            }
        }

        AuditService::log('admin.settings_updated', 'Actualización de configuraciones globales del sistema.');

        return back()->with('success', 'Configuraciones actualizadas correctamente.');
    }
}
