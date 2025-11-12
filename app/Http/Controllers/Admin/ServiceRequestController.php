<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Actions\UpdateServiceRequestStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function index(): View
    {
        $serviceRequests = ServiceRequest::with(['user', 'service.department'])
            ->latest()
            ->paginate(15);

        return view('admin.service-requests.index', compact('serviceRequests'));
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        $serviceRequest->load(['user', 'service.department']);
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function update(
        Request $request, 
        ServiceRequest $serviceRequest, 
        UpdateServiceRequestStatus $updateStatus
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,under_review,approved,rejected,completed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $updatedRequest = $updateStatus->run(
            serviceRequest: $serviceRequest,
            status: $validated['status'],
            adminNotes: $validated['admin_notes']
        );

        return redirect()->route('admin.service-requests.show', $serviceRequest)
            ->with('success', 'Service request status updated successfully');
    }
}