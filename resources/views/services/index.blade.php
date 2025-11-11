@extends('layouts.app')

@section('title', 'Government Services')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Government Services</h1>
            <p class="mt-2 text-lg text-gray-600">
                Access various government services online
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($categories as $category)
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($category->icon)
                                    <span class="text-2xl">{{ $category->icon }}</span>
                                @endif
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    {{ $category->name }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $category->description }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">
                                Available Services ({{ $category->activeServices->count() }})
                            </h4>
                            <ul class="space-y-2">
                                @foreach($category->activeServices as $service)
                                    <li>
                                        <a href="{{ route('services.show', $service) }}" 
                                           class="flex justify-between items-center p-2 rounded hover:bg-gray-50 transition">
                                            <span class="text-sm text-gray-700">
                                                {{ $service->name }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                {{ $service->department->name }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection