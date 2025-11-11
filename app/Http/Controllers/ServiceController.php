<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $categories = ServiceCategory::with(['activeServices.department'])
            ->where('is_active', true)
            ->get();

        return view('services.index', compact('categories'));
    }

    public function show(Service $service): View
    {
        $service->load(['category', 'department']);

        return view('services.show', compact('service'));
    }
}