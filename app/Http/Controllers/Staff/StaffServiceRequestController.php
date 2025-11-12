<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffServiceRequestController extends Controller
{
    // Remove the constructor - middleware is already applied in routes
    
    public function index(): View
    {
        $departmentId = auth()->user()->department_id;
        
        $serviceRequests = ServiceRequest::with(['user', 'service'])
            ->whereHas('service', function($query) use ($departmentId) {
                $query->where('department_id', $departmentId);
            })
            ->latest()
            ->paginate(15);

        return view('staff.service-requests.index', compact('serviceRequests'));
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        // Authorization - staff can only view requests from their department
        if ($serviceRequest->service->department_id !== auth()->user()->department_id) {
            abort(403, 'Unauthorized action. This request does not belong to your department.');
        }

        $serviceRequest->load(['user', 'service.department']);

        return view('staff.service-requests.show', compact('serviceRequest'));
    }

    public function update(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        // Authorization - staff can only update requests from their department
        if ($serviceRequest->service->department_id !== auth()->user()->department_id) {
            abort(403, 'Unauthorized action. This request does not belong to your department.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,under_review,approved,rejected,completed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $serviceRequest->update($validated);

        return redirect()->route('staff.service-requests.show', $serviceRequest)
            ->with('success', 'Service request status updated successfully');
    }
}