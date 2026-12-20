<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sertifikatpelatihan as SertifikatpelatihanModel;
use Illuminate\Support\Facades\Storage;

class Sertifikatpelatihancontroller extends Controller
{
    public function create()
    {
        return view('dashboard.dashboardadmins.tambahsertifikatpelatihan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kegiatan'          => ['required', 'in:workshop,pelatihan,seminar'],
            'nama_file'               => ['required', 'string', 'max:255'],
            'nama_mata_kuliah'        => ['required', 'string', 'max:255'],
            'file_sertifikat'         => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'tanggal_diselenggarakan' => ['required', 'date'],
        ]);

        $path = $request->file('file_sertifikat')->store('sertifikat', 'public');

        SertifikatpelatihanModel::create([
            'jenis_kegiatan'          => $validated['jenis_kegiatan'],
            'nama_file'               => $validated['nama_file'],
            'nama_mata_kuliah'        => $validated['nama_mata_kuliah'],
            'file_sertifikat'         => $path,
            'tanggal_diselenggarakan' => $validated['tanggal_diselenggarakan'],
        ]);

        return redirect()
            ->route('admin.sertifikatpelatihan.create')
            ->with('success', 'Sertifikat pelatihan berhasil disimpan.');
    }

    public function destroy($id)
    {
        $item = SertifikatpelatihanModel::findOrFail($id);

        if ($item->file_sertifikat && Storage::disk('public')->exists($item->file_sertifikat)) {
            Storage::disk('public')->delete($item->file_sertifikat);
        }

        $item->delete();

        return back()->with('success', 'Sertifikat pelatihan berhasil dihapus.');
    }
}
