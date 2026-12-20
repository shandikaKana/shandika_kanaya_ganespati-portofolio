<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projectunggulanpribadi as ProjectunggulanpribadiModel;

class Projectunggulanpribadicontroller extends Controller
{
    public function create()
    {
        return view('dashboard.dashboardadmins.tambahprojectunggulanpribadi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_project'     => ['required', 'string', 'max:255'],
            'project_unggulan' => ['required', 'string'],
            'link_project'     => ['nullable', 'url', 'max:255'],
            'skill'            => ['required', 'array', 'min:1'],
            'skill.*'          => ['string', 'in:laravel,ui/ux,html, css, js'],
        ]);

        ProjectunggulanpribadiModel::create($validated);

        return redirect()
            ->route('admin.projectunggulanpribadi.create')
            ->with('success', 'Project unggulan pribadi berhasil disimpan.');
    }

    public function destroy($id)
    {
        $project = ProjectunggulanpribadiModel::findOrFail($id);
        $project->delete();

        return back()->with('success', 'Project unggulan pribadi berhasil dihapus.');
    }
}
