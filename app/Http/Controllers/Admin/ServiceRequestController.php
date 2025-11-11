<?php

namespace App\Http\Controllers\Admin;

use App\Actions\UpdateServiceRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ServiceRequestController extends Controller
{
    public function index(): Response
    {
        $serviceRequests = ServiceRequest::with(['user', 'service.category', 'service.department'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Admin/ServiceRequests/Index', [
            'serviceRequests' => $serviceRequests,
        ]);
    }

    public function show(ServiceRequest $serviceRequest): Response
    {
        $serviceRequest->load(['user', 'service.category', 'service.department']);

        return Inertia::render('Admin/ServiceRequests/Show', [
            'serviceRequest' => $serviceRequest,
        ]);
    }

    public function update(
        Request $request, 
        ServiceRequest $serviceRequest, 
        UpdateServiceRequestStatus $updateStatus
    ): RedirectResponse {
        $updatedRequest = $updateStatus->run(
            serviceRequest: $serviceRequest,
            status: $request->status,
            adminNotes: $request->admin_notes
        );

        return redirect()->back()
            ->with('success', 'Service request status updated successfully');
    }

    public function create(Service $service): View
    {
        $service->load(['category', 'department']);
        return view('service-requests.create', compact('service'));
    }
}