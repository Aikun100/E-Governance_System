<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\JsonResponse;

class ServiceCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = ServiceCategory::with(['activeServices.department'])
            ->where('is_active', true)
            ->get();

        return response()->json([
            'data' => $categories,
            'message' => 'Service categories retrieved successfully'
        ]);
    }
}