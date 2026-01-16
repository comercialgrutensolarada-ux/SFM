<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|min:10',
            'icon' => 'nullable|image|mimes:svg,png,jpg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'slug' => 'required|string|unique:services|max:100',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        Service::create($validated);

        return redirect()->route('admin.services')->with('success', 'Service erstellt!');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', ['service' => $service]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'required|string|min:10',
            'icon' => 'nullable|image|mimes:svg,png,jpg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'slug' => 'required|string|unique:services,slug,' . $service->id . '|max:100',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        $service->update($validated);

        return redirect()->route('admin.services')->with('success', 'Service aktualisiert!');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Service gelöscht!');
    }
}
