@extends('layouts.app')

@section('title', 'Edit Service - Admin Panel')

@section('content')
<div class="max-w-2xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Service</h1>

        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf
            @method('PUT')
            <div class="space-y-6 bg-white shadow sm:rounded-lg px-4 py-5 sm:p-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $service->category_id)==$category->id?'selected':'' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Department</label>
                    <select name="department_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $service->department_id)==$department->id?'selected':'' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $service->description) }}</textarea>
                    @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Requirements (comma-separated)</label>
                    <input type="text" name="requirements" value="{{ old('requirements', implode(',', $service->requirements ?? [])) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('requirements') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Processing Time (days)</label>
                        <input type="number" name="processing_time_days" value="{{ old('processing_time_days', $service->processing_time_days) }}" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('processing_time_days') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fee</label>
                        <input type="number" name="fee" value="{{ old('fee', $service->fee) }}" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @error('fee') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center space-x-4 mt-4">
                    <label>
                        <input type="checkbox" name="is_online" {{ old('is_online', $service->is_online) ? 'checked' : '' }}> Is Online
                    </label>
                    <label>
                        <input type="checkbox" name="is_active" {{ old('is_active', $service->is_active) ? 'checked' : '' }}> Is Active
                    </label>
                </div>

                <div class="text-right mt-6">
                    <a href="{{ route('admin.services.index') }}" class="mr-3 px-4 py-2 bg-gray-200 rounded-md">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Service</button>
                </div>
            </div>
        </form>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
