<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function index(): View
    {
        $serviceRequests = ServiceRequest::with(['service.category', 'service.department'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('service-requests.index', compact('serviceRequests'));
    }

    public function create(Service $service): View
    {
        $service->load(['category', 'department']);

        return view('service-requests.create', compact('service'));
    }

    public function store(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'details' => 'nullable|string|max:1000',
            'form_data' => 'required|array',
            'form_data.full_name' => 'required|string|max:255',
            'form_data.email' => 'required|email',
            'form_data.phone' => 'required|string|max:20',
            'form_data.address' => 'required|string|max:500',
            'form_data.purpose' => 'nullable|string|max:1000',
        ]);

        // Create service request
        $serviceRequest = ServiceRequest::create([
            'user_id' => auth()->id(),
            'service_id' => $service->id,
            'details' => $validated['details'] ?? null,
            'form_data' => $validated['form_data'],
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->route('service-requests.show', $serviceRequest)
            ->with('success', 'Service request submitted successfully. Tracking number: ' . $serviceRequest->tracking_number);
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        // Authorization - users can only view their own requests
        if ($serviceRequest->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $serviceRequest->load(['service.category', 'service.department']);

        return view('service-requests.show', compact('serviceRequest'));
    }
}