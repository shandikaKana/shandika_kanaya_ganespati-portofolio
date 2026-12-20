<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informasipribadi as InformasipribadiModel;

class Informasipribadicontroller extends Controller
{
    public function create()
    {
        return view('dashboard.dashboardadmins.tambahinformasipribadi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'       => ['required', 'string', 'max:255'],
            'pendidikan_pertama' => ['nullable', 'string', 'max:255'],
            'pendidikan_kedua'   => ['nullable', 'string', 'max:255'],
            'pendidikan_ketiga'  => ['nullable', 'string', 'max:255'],
            'domisili_wilayah'   => ['nullable', 'string', 'max:255'],
            'domisili_negara'    => ['nullable', 'string', 'max:255'],
            'ringkasan_profile'  => ['required', 'string'],
            'skill'              => ['required', 'in:laravel,ui/ux,html, css'],
        ]);

        InformasipribadiModel::create($validated);

        return redirect()
            ->route('admin.informasipribadi.create')
            ->with('success', 'Informasi pribadi dan ringkasan berhasil disimpan.');
    }

    public function destroy($id)
    {
        $item = InformasipribadiModel::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Data informasi pribadi berhasil dihapus.');
    }
}
