<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Menampilkan formulir informasi dan kontak toko.
     */
    public function index(): View
    {
        $settings = StoreSetting::getAll();

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Menyimpan pembaruan informasi toko.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number'     => ['nullable', 'string', 'max:50'],
            'operational_weekday' => ['nullable', 'string', 'max:100'],
            'operational_weekend' => ['nullable', 'string', 'max:100'],
            'address'             => ['nullable', 'string', 'max:1000'],
            'facebook_url'        => ['nullable', 'string', 'max:255'],
            'instagram_handle'    => ['nullable', 'string', 'max:100'],
            'email'               => ['nullable', 'string', 'email', 'max:255'],
        ], [
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        foreach ($validated as $key => $value) {
            StoreSetting::set($key, $value);
        }

        Cache::forget('store_settings_all');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Informasi kontak dan operasional toko berhasil diperbarui.');
    }
}
