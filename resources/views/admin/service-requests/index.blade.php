@extends('layouts.app')

@section('title', 'Manage Service Requests - Admin Panel')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-4 sm:mb-0">
                    <h1 class="text-3xl font-bold text-gray-900">Service Requests Management</h1>
                    <p class="mt-2 text-lg text-gray-600">
                        Monitor and manage all service requests across departments
                    </p>
                </div>
                <div class="flex space-x-3">
                    <button onclick="exportToExcel()" 
                            class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-download mr-2"></i>
                        Export
                    </button>
                    <button onclick="refreshData()" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Enhanced Statistics Cards -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5 mb-8">
            @php
                $stats = [
                    'total' => [
                        'count' => \App\Models\ServiceRequest::count(),
                        'icon' => 'fas fa-tasks',
                        'color' => 'blue',
                        'trend' => '+12%'
                    ],
                    'pending' => [
                        'count' => \App\Models\ServiceRequest::where('status', 'pending')->count(),
                        'icon' => 'fas fa-clock',
                        'color' => 'yellow',
                        'trend' => '+5%'
                    ],
                    'under_review' => [
                        'count' => \App\Models\ServiceRequest::where('status', 'under_review')->count(),
                        'icon' => 'fas fa-search',
                        'color' => 'blue',
                        'trend' => '+8%'
                    ],
                    'approved' => [
                        'count' => \App\Models\ServiceRequest::where('status', 'approved')->count(),
                        'icon' => 'fas fa-check-circle',
                        'color' => 'green',
                        'trend' => '+15%'
                    ],
                    'completed' => [
                        'count' => \App\Models\ServiceRequest::where('status', 'completed')->count(),
                        'icon' => 'fas fa-flag-checkered',
                        'color' => 'green',
                        'trend' => '+20%'
                    ],
                ];
                
                $colorClasses = [
                    'blue' => 'bg-blue-500',
                    'yellow' => 'bg-yellow-500',
                    'green' => 'bg-green-500',
                    'red' => 'bg-red-500',
                ];
            @endphp

            @foreach($stats as $key => $stat)
            <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-lg transition-shadow duration-200">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 {{ $colorClasses[$stat['color']] }} rounded-lg flex items-center justify-center">
                                <i class="{{ $stat['icon'] }} text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-4 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate capitalize">{{ str_replace('_', ' ', $key) }}</dt>
                                <dd class="text-2xl font-bold text-gray-900">{{ $stat['count'] }}</dd>
                            </dl>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>{{ $stat['trend'] }} from last week</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Search and Filter Section -->
        <div class="mb-6 bg-white shadow rounded-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search Requests</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" id="search" 
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Search by tracking number, user, or service...">
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" 
                            class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="under_review">Under Review</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <!-- Department Filter -->
                <div>
                    <label for="department" class="block text-sm font-medium text-gray-700 mb-2">Department</label>
                    <select id="department" name="department" 
                            class="block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Departments</option>
                        @foreach(\App\Models\Department::all() as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-4 flex flex-wrap gap-2">
                <button onclick="applyFilters()" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                    <i class="fas fa-filter mr-2"></i>
                    Apply Filters
                </button>
                <button onclick="clearFilters()" 
                        class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-times mr-2"></i>
                    Clear
                </button>
                <div class="ml-auto flex items-center text-sm text-gray-500">
                    <i class="fas fa-info-circle mr-2"></i>
                    Showing {{ $serviceRequests->count() }} of {{ $serviceRequests->total() }} requests
                </div>
            </div>
        </div>

        @if($serviceRequests->count() > 0)
            <!-- Enhanced Table -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Service Requests
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-600">
                                Recent service requests from all departments
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-500">Sort by:</span>
                            <select id="sort" class="text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                                <option value="newest">Newest First</option>
                                <option value="oldest">Oldest First</option>
                                <option value="status">Status</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <span>Tracking No.</span>
                                        <i class="fas fa-sort ml-1 text-gray-400"></i>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Service & Department
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    User Details
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Timeline
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($serviceRequests as $request)
                                <tr class="hover:bg-blue-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-barcode text-blue-600"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-blue-600">
                                                    <a href="{{ route('admin.service-requests.show', $request) }}" class="hover:text-blue-900">
                                                        {{ $request->tracking_number }}
                                                    </a>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $request->submitted_at->format('M d, Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $request->service->name }}</div>
                                        <div class="text-sm text-gray-500 flex items-center mt-1">
                                            <i class="fas fa-building mr-1 text-gray-400"></i>
                                            {{ $request->service->department->name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $request->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $request->user->email }}</div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ $request->submitted_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusConfig = [
                                                'pending' => ['color' => 'yellow', 'icon' => 'clock'],
                                                'under_review' => ['color' => 'blue', 'icon' => 'search'],
                                                'approved' => ['color' => 'green', 'icon' => 'check-circle'],
                                                'rejected' => ['color' => 'red', 'icon' => 'times-circle'],
                                                'completed' => ['color' => 'gray', 'icon' => 'flag-checkered'],
                                            ];
                                            $config = $statusConfig[$request->status] ?? ['color' => 'gray', 'icon' => 'question'];
                                            $colors = [
                                                'yellow' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'blue' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'green' => 'bg-green-100 text-green-800 border-green-200',
                                                'red' => 'bg-red-100 text-red-800 border-red-200',
                                                'gray' => 'bg-gray-100 text-gray-800 border-gray-200',
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border {{ $colors[$config['color']] }}">
                                            <i class="fas fa-{{ $config['icon'] }} mr-1.5"></i>
                                            {{ str_replace('_', ' ', $request->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">Submitted: {{ $request->submitted_at->format('M d') }}</div>
                                        @if($request->processed_at)
                                            <div class="text-sm text-gray-500">Processed: {{ $request->processed_at->format('M d') }}</div>
                                        @endif
                                        @if($request->completed_at)
                                            <div class="text-sm text-green-600">Completed: {{ $request->completed_at->format('M d') }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('admin.service-requests.show', $request) }}" 
                                               class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                                <i class="fas fa-eye mr-1"></i>
                                                Manage
                                            </a>
                                            <button onclick="quickUpdate('{{ $request->id }}')"
                                                    class="inline-flex items-center px-3 py-1.5 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                <i class="fas fa-edit mr-1"></i>
                                                Quick Action
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Enhanced Pagination -->
            <div class="mt-6 bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow">
                <div class="flex-1 flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing 
                            <span class="font-medium">{{ $serviceRequests->firstItem() }}</span>
                            to 
                            <span class="font-medium">{{ $serviceRequests->lastItem() }}</span>
                            of 
                            <span class="font-medium">{{ $serviceRequests->total() }}</span>
                            results
                        </p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-700">Rows per page:</span>
                        <select onchange="updatePerPage(this.value)" class="text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                            <option value="10" {{ $serviceRequests->perPage() == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $serviceRequests->perPage() == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $serviceRequests->perPage() == 50 ? 'selected' : '' }}>50</option>
                        </select>
                    </div>
                </div>
                <div class="flex-1 flex justify-end">
                    {{ $serviceRequests->links() }}
                </div>
            </div>
        @else
            <!-- Enhanced Empty State -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-12 text-center">
                    <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-blue-100">
                        <i class="fas fa-inbox text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No service requests found</h3>
                    <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
                        There are currently no service requests matching your criteria. Try adjusting your filters or check back later for new requests.
                    </p>
                    <div class="mt-6">
                        <button onclick="clearFilters()" 
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-refresh mr-2"></i>
                            Clear Filters
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- JavaScript for Enhanced Functionality -->
<script>
function applyFilters() {
    const search = document.getElementById('search').value;
    const status = document.getElementById('status').value;
    const department = document.getElementById('department').value;
    
    let url = new URL(window.location.href);
    let params = new URLSearchParams();
    
    if (search) params.append('search', search);
    if (status) params.append('status', status);
    if (department) params.append('department', department);
    
    window.location.href = url.pathname + '?' + params.toString();
}

function clearFilters() {
    window.location.href = window.location.pathname;
}

function updatePerPage(perPage) {
    let url = new URL(window.location.href);
    url.searchParams.set('per_page', perPage);
    window.location.href = url.toString();
}

function exportToExcel() {
    // Implement export functionality
    alert('Export functionality would be implemented here');
}

function refreshData() {
    window.location.reload();
}

function quickUpdate(requestId) {
    // Implement quick action modal
    alert('Quick action for request: ' + requestId);
}

// Add real-time search functionality
document.getElementById('search').addEventListener('input', function(e) {
    // Debounce search implementation
    clearTimeout(this.searchTimeout);
    this.searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection