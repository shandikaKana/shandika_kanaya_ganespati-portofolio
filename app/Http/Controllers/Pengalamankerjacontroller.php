<?php

namespace App\Http\Controllers;

use App\Models\Pengalamankerja as PengalamankerjaModel;
use Illuminate\Http\Request;

class Pengalamankerjacontroller extends Controller
{
    public function create()
    {
        return view('dashboard.dashboardadmins.tambahpengalamankerja');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'devisi'          => ['required', 'string', 'max:255'],
            'mulai_bekerja'   => ['required', 'date'],
            'akhir_bekerja'   => ['nullable', 'date', 'after_or_equal:mulai_bekerja'],
        ]);

        PengalamankerjaModel::create($validated);

        return redirect()
            ->route('admin.pengalamankerja.create')
            ->with('success', 'Pengalaman kerja berhasil disimpan.');
    }

    public function destroy($id)
    {
        $item = PengalamankerjaModel::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Pengalaman kerja berhasil dihapus.');
    }
}
