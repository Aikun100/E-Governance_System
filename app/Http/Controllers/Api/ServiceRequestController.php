<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        if ($user->isAdmin() || $user->isStaff()) {
            // Staff/Admin can see all requests
            $serviceRequests = ServiceRequest::with(['user', 'service.category', 'service.department'])
                ->latest()
                ->paginate(15);
        } else {
            // Regular users can only see their own requests
            $serviceRequests = ServiceRequest::with(['service.category', 'service.department'])
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(15);
        }

        return response()->json([
            'data' => $serviceRequests,
            'message' => 'Service requests retrieved successfully'
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'details' => 'required|string|max:1000',
            'form_data' => 'nullable|array',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        // Create service request
        $serviceRequest = ServiceRequest::create([
            'user_id' => Auth::id(),
            'service_id' => $validated['service_id'],
            'details' => $validated['details'],
            'form_data' => $validated['form_data'] ?? [],
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $serviceRequest->load(['service.category', 'service.department']);

        return response()->json([
            'data' => $serviceRequest,
            'message' => 'Service request submitted successfully. Tracking number: ' . $serviceRequest->tracking_number
        ], 201);
    }

    public function show(ServiceRequest $serviceRequest): JsonResponse
    {
        $user = Auth::user();
        
        // Authorization check
        if (!$user->isAdmin() && !$user->isStaff() && $serviceRequest->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $serviceRequest->load(['user', 'service.category', 'service.department']);

        return response()->json([
            'data' => $serviceRequest,
            'message' => 'Service request retrieved successfully'
        ]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest): JsonResponse
    {
        // Only staff/admin can update service requests
        if (!Auth::user()->isAdmin() && !Auth::user()->isStaff()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,under_review,approved,rejected,completed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $serviceRequest->update($validated);

        // Update timestamps based on status
        if ($validated['status'] === 'completed') {
            $serviceRequest->update(['completed_at' => now()]);
        }

        $serviceRequest->load(['user', 'service.category', 'service.department']);

        return response()->json([
            'data' => $serviceRequest,
            'message' => 'Service request updated successfully'
        ]);
    }
}