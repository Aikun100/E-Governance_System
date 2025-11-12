@extends('layouts.app')

@section('title', 'Process Service Request - Staff Panel')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Process Service Request</h1>

        <!-- Request Details -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Request Details - {{ $serviceRequest->tracking_number }}
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Service request information and user details.
                </p>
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
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Request Details</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->details ?? 'No additional details provided' }}</dd>
                    </div>
                    @if($serviceRequest->form_data && count($serviceRequest->form_data) > 0)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Submitted Information</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        @foreach($serviceRequest->form_data as $key => $value)
                                            <div>
                                                <dt class="text-sm font-medium text-gray-600">{{ ucfirst(str_replace('_', ' ', $key)) }}</dt>
                                                <dd class="mt-1 text-sm text-gray-900">{{ $value }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                </div>
                            </dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Submitted Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $serviceRequest->submitted_at->format('M d, Y g:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Current Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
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
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                                {{ str_replace('_', ' ', $serviceRequest->status) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Update Status Form -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Update Request Status
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Update the status and add notes for this service request.
                </p>
            </div>
            <div class="px-4 py-5 sm:p-6">
                <form method="POST" action="{{ route('staff.service-requests.update', $serviceRequest) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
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
                            <label for="admin_notes" class="block text-sm font-medium text-gray-700">Staff Notes</label>
                            <textarea name="admin_notes" id="admin_notes" rows="4"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Add any notes or comments about this request...">{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">These notes will be visible to the user.</p>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('staff.service-requests.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to List
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i>
                                Update Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Status History -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mt-6">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Status History
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Timeline of this service request.
                </p>
            </div>
            <div class="px-4 py-5 sm:p-6">
                <div class="flow-root">
                    <ul class="-mb-8">
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                            <i class="fas fa-check text-white text-sm"></i>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm text-gray-500">Request submitted</p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                            <time datetime="{{ $serviceRequest->submitted_at->format('Y-m-d') }}">{{ $serviceRequest->submitted_at->format('M d, Y') }}</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        
                        @if($serviceRequest->status != 'pending')
                        <li>
                            <div class="relative pb-8">
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                <div class="relative flex space-x-3">
                                    <div>
                                        <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                            <i class="fas fa-sync-alt text-white text-sm"></i>
                                        </span>
                                    </div>
                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                        <div>
                                            <p class="text-sm text-gray-500">Status changed to {{ str_replace('_', ' ', $serviceRequest->status) }}</p>
                                        </div>
                                        <div class="whitespace-nowrap text-right text-sm text-gray-500">
                                            <time datetime="{{ $serviceRequest->updated_at->format('Y-m-d') }}">{{ $serviceRequest->updated_at->format('M d, Y') }}</time>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection