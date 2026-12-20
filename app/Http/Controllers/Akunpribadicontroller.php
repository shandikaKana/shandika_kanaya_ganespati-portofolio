<?php

namespace App\Http\Controllers;

use App\Models\Akunpribadi as AkunpribadiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class Akunpribadicontroller extends Controller
{
    private string $profileStorageDir = 'C:\\laragon\\www\\shandikaportofolio\\storage\\Profile';

    public function index()
    {
        $akun = AkunpribadiModel::latest()->first();

        return view('dashboard.dashboardadmins.akunpribadi', compact('akun'));
    }

    public function create()
    {
        $akun = AkunpribadiModel::latest()->first();

        return view('dashboard.dashboardadmins.tambahakunpribadi', compact('akun'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'        => ['required', 'string', 'max:255'],
            'email'               => ['nullable', 'email', 'max:255'],
            'jabatan_atau_status' => ['nullable', 'string', 'max:255'],
            'foto_profil'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if (! File::exists($this->profileStorageDir)) {
            File::makeDirectory($this->profileStorageDir, 0755, true);
        }

        $akun = AkunpribadiModel::latest()->first();
        $savedFilename = $akun?->foto_profil;

        if ($request->hasFile('foto_profil')) {
            if (! empty($savedFilename)) {
                $oldPath = $this->profileStorageDir . DIRECTORY_SEPARATOR . basename($savedFilename);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('foto_profil');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($this->profileStorageDir, $filename);
            $savedFilename = $filename;
        }

        if ($akun) {
            $akun->update([
                'nama_lengkap'        => $validated['nama_lengkap'],
                'email'               => $validated['email'] ?? null,
                'jabatan_atau_status' => $validated['jabatan_atau_status'] ?? null,
                'foto_profil'         => $savedFilename,
            ]);
        } else {
            AkunpribadiModel::create([
                'nama_lengkap'        => $validated['nama_lengkap'],
                'email'               => $validated['email'] ?? null,
                'jabatan_atau_status' => $validated['jabatan_atau_status'] ?? null,
                'foto_profil'         => $savedFilename,
            ]);
        }

        return redirect()
            ->route('admin.akunpribadi.index')
            ->with('success', 'Data akun pribadi dan foto profil berhasil disimpan.');
    }

    public function foto(string $filename)
    {
        $safeName = basename($filename);
        $fullPath = $this->profileStorageDir . DIRECTORY_SEPARATOR . $safeName;

        abort_unless(File::exists($fullPath), 404);

        return response()->file($fullPath);
    }
}
