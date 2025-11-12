@extends('layouts.app')

@section('title', 'Service Request Details - Admin Panel')

@section('content')
<div class="max-w-6xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6">
            <a href="{{ route('admin.service-requests.index') }}" 
               class="text-blue-600 hover:text-blue-900 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to All Requests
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

        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Request Information -->
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Request Information
                        </h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Service</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->service->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Department</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->service->department->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">User</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->user->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">User Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->user->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Submitted</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->submitted_at->format('M d, Y g:i A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->updated_at->format('M d, Y g:i A') }}</dd>
                            </div>
                            @if($serviceRequest->details)
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Additional Details</dt>
                                    <dd class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $serviceRequest->details }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>

                <!-- Form Data -->
                @if($serviceRequest->form_data && count($serviceRequest->form_data) > 0)
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Submitted Information
                            </h3>
                        </div>
                        <div class="px-4 py-5 sm:p-6">
                            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                @foreach($serviceRequest->form_data as $key => $value)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">{{ ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Update Status -->
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Update Status
                        </h3>
                    </div>
                    <div class="px-4 py-5 sm:p-6">
                        <form method="POST" action="{{ route('admin.service-requests.update', $serviceRequest) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                    <select name="status" id="status" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="pending" {{ $serviceRequest->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="under_review" {{ $serviceRequest->status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                        <option value="approved" {{ $serviceRequest->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ $serviceRequest->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ $serviceRequest->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="admin_notes" class="block text-sm font-medium text-gray-700">Admin Notes</label>
                                    <textarea name="admin_notes" id="admin_notes" rows="4"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Add notes or comments...">{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-save mr-2"></i>
                                    Update Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Current Admin Notes -->
                @if($serviceRequest->admin_notes)
                    <div class="bg-yellow-50 shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6 border-b border-yellow-200">
                            <h3 class="text-lg leading-6 font-medium text-yellow-800">
                                <i class="fas fa-sticky-note mr-2"></i>
                                Current Notes
                            </h3>
                        </div>
                        <div class="px-4 py-5 sm:p-6">
                            <p class="text-sm text-yellow-700">{{ $serviceRequest->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection