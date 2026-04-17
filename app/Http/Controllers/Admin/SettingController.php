<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Traits\HandlesUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    use HandlesUploads;
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = Setting::all();

        foreach ($settings as $setting) {
            if ($setting->type === 'image' && $request->hasFile($setting->key)) {
                // Supprimer l'ancienne image si elle existe
                $this->deleteFile($setting->value);
                
                // Télécharger la nouvelle
                $path = $this->uploadFile($request->file($setting->key), 'settings');
                $setting->update(['value' => $path]);
            } elseif ($request->has($setting->key)) {
                $setting->update(['value' => $request->get($setting->key)]);
            }
        }

        // Nettoyer le cache pour forcer la mise à jour sur le frontend
        Cache::forget('home_settings_public');
        Cache::forget('home_latest_projects');
        Cache::forget('home_services');
        Cache::forget('home_partners');

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }

    /**
     * Endpoint public pour le frontend
     */
    public function publicSettings()
    {
        return Cache::remember('home_settings_public', 3600, function() {
            return Setting::select('key', 'value', 'label', 'type')->get();
        });
    }
}
