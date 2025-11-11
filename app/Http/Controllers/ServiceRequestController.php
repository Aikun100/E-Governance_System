<?php

namespace App\Http\Controllers;

use App\Actions\CreateServiceRequest;
use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    public function store(Request $request, Service $service, CreateServiceRequest $createServiceRequest): RedirectResponse
    {
        $serviceRequest = $createServiceRequest->run(
            user: $request->user(),
            service: $service,
            formData: $request->form_data,
            details: $request->details
        );

        return redirect()->route('service-requests.show', $serviceRequest)
            ->with('success', 'Service request submitted successfully. Tracking number: ' . $serviceRequest->tracking_number);
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        $this->authorize('view', $serviceRequest);

        $serviceRequest->load(['service.category', 'service.department']);

        return view('service-requests.show', compact('serviceRequest'));
    }
}