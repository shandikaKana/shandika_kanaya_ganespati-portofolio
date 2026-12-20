<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mediasosial;

class Mediasosialcontroller extends Controller
{
public function create()
    {
        return view('dashboard.dashboardadmins.tambahmediasosial');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'whatsapp'  => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'tiktok'    => ['nullable', 'url', 'max:255'],
            'github'    => ['nullable', 'url', 'max:255'],
        ]);

        if (
            empty($validated['whatsapp']) &&
            empty($validated['instagram']) &&
            empty($validated['tiktok']) &&
            empty($validated['github'])
        ) {
            return back()
                ->withInput()
                ->withErrors(['whatsapp' => 'Isi minimal satu link media sosial.']);
        }

        Mediasosial::create($validated);

        return redirect()
            ->route('admin.mediasosial.create')
            ->with('success', 'Data media sosial berhasil disimpan.');
    }

    public function destroy($id)
    {
        $mediasosial = Mediasosial::findOrFail($id);
        $mediasosial->delete();

        return back()->with('success', 'Data media sosial berhasil dihapus.');
    }
}
