<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::with(['category', 'department'])->latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        return view('admin.services.create', compact('categories', 'departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:service_categories,id',
            'department_id' => 'required|exists:departments,id',
            'requirements' => 'nullable|array',
            'processing_time_days' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'is_online' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['requirements'] = $validated['requirements'] ?? [];
        $validated['is_online'] = $request->has('is_online');
        $validated['is_active'] = $request->has('is_active');

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service): View
    {
        $categories = ServiceCategory::where('is_active', true)->get();
        $departments = Department::where('is_active', true)->get();
        return view('admin.services.edit', compact('service', 'categories', 'departments'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:service_categories,id',
            'department_id' => 'required|exists:departments,id',
            'requirements' => 'nullable|array',
            'processing_time_days' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'is_online' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['requirements'] = $validated['requirements'] ?? [];
        $validated['is_online'] = $request->has('is_online');
        $validated['is_active'] = $request->has('is_active');

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();
        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}
