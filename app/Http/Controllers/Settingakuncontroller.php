<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settingakun as SettingakunModel;

class Settingakuncontroller extends Controller
{
    private function getOrCreateSetting(): SettingakunModel
    {
        return SettingakunModel::firstOrCreate(['id' => 1]);
    }

    public function index()
    {
        $setting = $this->getOrCreateSetting();

        return view('dashboard.dashboardadmins.setting', compact('setting'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'setting_akun_aktif' => ['required', 'string', 'max:255'],
        ]);

        $setting = $this->getOrCreateSetting();
        $setting->update($validated);

        return redirect()
            ->route('admin.setting.index')
            ->with('success', 'Pengaturan akun berhasil disimpan.');
    }

    public function aktifitasIndex()
    {
        $setting = $this->getOrCreateSetting();

        return view('dashboard.dashboardadmins.settingakunaktifitas', compact('setting'));
    }

    public function aktifitasStore(Request $request)
    {
        $validated = $request->validate([
            'aktifitas'           => ['required', 'array'],
            'aktifitas.*.mulai'   => ['nullable', 'string', 'max:20'],
            'aktifitas.*.selesai' => ['nullable', 'string', 'max:20'],
            'aktifitas.*.aktif'   => ['nullable', 'boolean'],
        ]);

        $hariKeys = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
        $formatted = [];

        foreach ($hariKeys as $hari) {
            $raw = $validated['aktifitas'][$hari] ?? [];
            $formatted[$hari] = [
                'mulai'   => trim((string) ($raw['mulai'] ?? '08.00')) ?: '08.00',
                'selesai' => trim((string) ($raw['selesai'] ?? '16.00')) ?: '16.00',
                'aktif'   => filter_var($raw['aktif'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }

        $setting = $this->getOrCreateSetting();
        $setting->update([
            'aktifitas_harian' => $formatted,
        ]);

        return redirect()
            ->route('admin.settingakunaktifitas.index')
            ->with('success', 'Jadwal aktifitas Senin–Minggu (08.00 sampai 16.00) berhasil disimpan.');
    }
}
