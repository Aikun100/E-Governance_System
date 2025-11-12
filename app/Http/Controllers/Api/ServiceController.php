<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Service::with(['category', 'department'])
            ->where('is_active', true);

        // Filter by category if provided
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by department if provided
        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $services = $query->get();

        return response()->json([
            'data' => $services,
            'message' => 'Services retrieved successfully'
        ]);
    }

    public function show(Service $service): JsonResponse
    {
        $service->load(['category', 'department']);

        return response()->json([
            'data' => $service,
            'message' => 'Service retrieved successfully'
        ]);
    }
}