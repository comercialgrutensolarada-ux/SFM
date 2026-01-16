<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function create(): View
    {
        $services = Service::orderBy('name')->get();
        return view('admin.projects.create', ['services' => $services]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|min:10',
            'location' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'category' => 'required|string|max:100',
            'service_id' => 'nullable|exists:services,id',
            'order' => 'integer|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        Project::create($validated);

        return redirect()->route('admin.projects')->with('success', 'Projeto criado com sucesso!');
    }

    public function edit(Project $project): View
    {
        $services = Service::orderBy('name')->get();
        return view('admin.projects.edit', [
            'project' => $project,
            'services' => $services,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:100',
            'description' => 'nullable|string|min:10',
            'location' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'category' => 'required|string|max:100',
            'service_id' => 'nullable|exists:services,id',
            'order' => 'integer|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $project->update($validated);

        return redirect()->route('admin.projects')->with('success', 'Projeto atualizado com sucesso!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect()->route('admin.projects')->with('success', 'Projeto deletado com sucesso!');
    }
}
