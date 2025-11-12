@extends('layouts.app')

@section('title', 'Create New Service - Admin Panel')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.services.index') }}" 
               class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-900 mb-4">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Services
            </a>
            
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Create New Service</h1>
                    <p class="mt-2 text-lg text-gray-600">
                        Add a new government service to the system
                    </p>
                </div>
                <div class="flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-lightbulb"></i>
                    <span>All fields are required</span>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400 text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">
                            {{ session('success') }}
                        </h3>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-8 divide-y divide-gray-200">
                @csrf
                
                <!-- Basic Information Section -->
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Basic Information
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Essential details about the service
                            </p>
                        </div>

                        <!-- Service Name -->
                        <div class="col-span-1">
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Service Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                   placeholder="e.g., Business Registration, Building Permit">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category and Department -->
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700">
                                    Category <span class="text-red-500">*</span>
                                </label>
                                <select name="category_id" id="category_id" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('category_id') border-red-500 @enderror">
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Department -->
                            <div>
                                <label for="department_id" class="block text-sm font-medium text-gray-700">
                                    Department <span class="text-red-500">*</span>
                                </label>
                                <select name="department_id" id="department_id" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('department_id') border-red-500 @enderror">
                                    <option value="">Select a department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Description
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror"
                                      placeholder="Describe the service, its purpose, and benefits...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Service Details Section -->
                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Service Details
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Configuration and requirements for the service
                            </p>
                        </div>

                        <!-- Requirements -->
                        <div>
                            <label for="requirements" class="block text-sm font-medium text-gray-700">
                                Requirements
                            </label>
                            <div class="mt-1">
                                <textarea name="requirements" id="requirements" rows="4"
                                          class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('requirements') border-red-500 @enderror"
                                          placeholder="Enter each requirement on a new line, or separate with commas">{{ old('requirements') ? (is_array(old('requirements')) ? implode(', ', old('requirements')) : old('requirements')) : '' }}</textarea>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Separate requirements with commas or new lines
                            </p>
                            @error('requirements')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Processing Time and Fee -->
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Processing Time -->
                            <div>
                                <label for="processing_time_days" class="block text-sm font-medium text-gray-700">
                                    Processing Time (Days) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="processing_time_days" id="processing_time_days" 
                                       value="{{ old('processing_time_days', 7) }}" min="1" max="365" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('processing_time_days') border-red-500 @enderror">
                                @error('processing_time_days')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Fee -->
                            <div>
                                <label for="fee" class="block text-sm font-medium text-gray-700">
                                    Service Fee ($) <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" name="fee" id="fee" step="0.01" min="0" 
                                           value="{{ old('fee', 0) }}" required
                                           class="block w-full pl-7 border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('fee') border-red-500 @enderror">
                                </div>
                                @error('fee')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Service Options -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- Online Service -->
                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="is_online" id="is_online" value="1" 
                                           {{ old('is_online') ? 'checked' : '' }}
                                           class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="is_online" class="font-medium text-gray-700">Available Online</label>
                                    <p class="text-gray-500">Service can be applied for online</p>
                                </div>
                            </div>

                            <!-- Active Status -->
                            <div class="relative flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                                           {{ old('is_active', true) ? 'checked' : '' }}
                                           class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="is_active" class="font-medium text-gray-700">Active Service</label>
                                    <p class="text-gray-500">Service is available to the public</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="px-4 py-5 sm:p-6 bg-gray-50">
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Service Preview
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">
                                How the service will appear to users
                            </p>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-xl font-semibold text-gray-900" id="preview-name">
                                    {{ old('name', 'Service Name') }}
                                </h4>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <span id="preview-fee">${{ number_format(old('fee', 0), 2) }}</span>
                                </span>
                            </div>
                            
                            <p class="text-gray-600 mb-4" id="preview-description">
                                {{ old('description', 'Service description will appear here...') }}
                            </p>
                            
                            <div class="grid grid-cols-2 gap-4 text-sm text-gray-500 mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-clock mr-2 text-gray-400"></i>
                                    <span id="preview-processing-time">{{ old('processing_time_days', 7) }} days</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-building mr-2 text-gray-400"></i>
                                    <span id="preview-department">Department</span>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-4">
                                <h5 class="text-sm font-medium text-gray-700 mb-2">Requirements:</h5>
                                <ul class="text-sm text-gray-600 list-disc list-inside space-y-1" id="preview-requirements">
                                    @if(old('requirements'))
                                        @foreach(explode(',', old('requirements')) as $req)
                                            <li>{{ trim($req) }}</li>
                                        @endforeach
                                    @else
                                        <li class="text-gray-400">No requirements specified</li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-4 py-4 sm:px-6 bg-gray-50">
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.services.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-times mr-2"></i>
                            Cancel
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Create Service
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Live Preview -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update preview in real-time
    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');
    const feeInput = document.getElementById('fee');
    const processingTimeInput = document.getElementById('processing_time_days');
    const requirementsInput = document.getElementById('requirements');
    const departmentSelect = document.getElementById('department_id');

    // Name preview
    nameInput.addEventListener('input', function() {
        document.getElementById('preview-name').textContent = this.value || 'Service Name';
    });

    // Description preview
    descriptionInput.addEventListener('input', function() {
        document.getElementById('preview-description').textContent = this.value || 'Service description will appear here...';
    });

    // Fee preview
    feeInput.addEventListener('input', function() {
        const fee = parseFloat(this.value) || 0;
        document.getElementById('preview-fee').textContent = '$' + fee.toFixed(2);
    });

    // Processing time preview
    processingTimeInput.addEventListener('input', function() {
        const days = this.value || 7;
        document.getElementById('preview-processing-time').textContent = days + ' days';
    });

    // Requirements preview
    requirementsInput.addEventListener('input', function() {
        const requirementsList = document.getElementById('preview-requirements');
        requirementsList.innerHTML = '';
        
        if (this.value.trim()) {
            const requirements = this.value.split(/[\n,]/).filter(req => req.trim());
            requirements.forEach(req => {
                const li = document.createElement('li');
                li.textContent = req.trim();
                requirementsList.appendChild(li);
            });
        } else {
            const li = document.createElement('li');
            li.textContent = 'No requirements specified';
            li.className = 'text-gray-400';
            requirementsList.appendChild(li);
        }
    });

    // Department preview
    departmentSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('preview-department').textContent = selectedOption.text || 'Department';
    });
});
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection