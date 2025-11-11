@extends('layouts.app')

@section('title', 'Request #' . $serviceRequest->tracking_number)

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6">
            <a href="{{ route('service-requests.index') }}" 
               class="text-blue-600 hover:text-blue-900 mb-4 inline-block">
                ← Back to My Requests
            </a>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Service Request #{{ $serviceRequest->tracking_number }}
                    </h1>
                    <p class="mt-2 text-lg text-gray-600">
                        {{ $serviceRequest->service->name }}
                    </p>
                </div>
                
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'under_review' => 'bg-blue-100 text-blue-800',
                        'approved' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'completed' => 'bg-gray-100 text-gray-800',
                    ];
                    $color = $statusColors[$serviceRequest->status] ?? 'bg-gray-100 text-gray-800';
                @endphp
                <span class="px-3 py-1 text-sm font-medium rounded-full {{ $color }}">
                    {{ str_replace('_', ' ', $serviceRequest->status) }}
                </span>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Request Details
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Information about your service application
                    </p>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                    <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Service</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $serviceRequest->service->name }}
                            </dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Department</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $serviceRequest->service->department->name }}
                            </dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Submitted</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $serviceRequest->submitted_at->format('F j, Y g:i A') }}
                            </dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Processed</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $serviceRequest->processed_at ? $serviceRequest->processed_at->format('F j, Y g:i A') : 'Not yet' }}
                            </dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Completed</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ $serviceRequest->completed_at ? $serviceRequest->completed_at->format('F j, Y g:i A') : 'Not yet' }}
                            </dd>
                        </div>
                        @if($serviceRequest->details)
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">Additional Details</dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    {{ $serviceRequest->details }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Status Timeline
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Progress of your application
                    </p>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium">Submitted</p>
                                <p class="text-xs text-gray-500">
                                    {{ $serviceRequest->submitted_at->format('F j, Y g:i A') }}
                                </p>
                            </div>
                        </div>
                        
                        @if($serviceRequest->processed_at)
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <div>
                                    <p class="text-sm font-medium">Under Review</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $serviceRequest->processed_at->format('F j, Y g:i A') }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($serviceRequest->completed_at)
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <div>
                                    <p class="text-sm font-medium">Completed</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $serviceRequest->completed_at->format('F j, Y g:i A') }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($serviceRequest->admin_notes)
                <div class="md:col-span-2 bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Administrator Notes
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Feedback from the department
                        </p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                        <p class="text-sm text-gray-900">{{ $serviceRequest->admin_notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection