@extends('layouts.app')

@section('title', 'Apply for ' . $service->name)

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <div class="mb-6">
            <a href="{{ route('services.show', $service) }}" 
               class="text-blue-600 hover:text-blue-900 mb-4 inline-block">
                ← Back to Service
            </a>
            
            <h1 class="text-3xl font-bold text-gray-900">Apply for {{ $service->name }}</h1>
            <p class="mt-2 text-lg text-gray-600">{{ $service->description }}</p>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Service Application Form
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Please fill out the form below to apply for this service.
                </p>
            </div>

            <form action="{{ route('service-requests.store', $service) }}" method="POST" class="px-4 py-5 sm:p-6">
                @csrf
                
                <!-- Service Requirements -->
                @if($service->requirements && count($service->requirements) > 0)
                    <div class="mb-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Required Information</h4>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600 mb-3">Please make sure you have the following ready:</p>
                            <ul class="list-disc list-inside space-y-1 text-sm text-gray-600">
                                @foreach($service->requirements as $requirement)
                                    <li>{{ $requirement }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Form Fields -->
                <div class="space-y-6">
                    <!-- Personal Information -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h4>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" name="form_data[full_name]" id="full_name" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ auth()->user()->name }}" required>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="form_data[email]" id="email" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ auth()->user()->email }}" required>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="tel" name="form_data[phone]" id="phone" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       required>
                            </div>
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                                <input type="text" name="form_data[address]" id="address" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Service Specific Information -->
                    <div>
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Service Details</h4>
                        <div class="space-y-4">
                            <div>
                                <label for="purpose" class="block text-sm font-medium text-gray-700">Purpose of Request</label>
                                <textarea name="form_data[purpose]" id="purpose" rows="3"
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Please describe why you need this service..."></textarea>
                            </div>
                            
                            @if($service->name === 'Business Registration')
                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                    <div>
                                        <label for="business_name" class="block text-sm font-medium text-gray-700">Business Name</label>
                                        <input type="text" name="form_data[business_name]" id="business_name" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label for="business_type" class="block text-sm font-medium text-gray-700">Business Type</label>
                                        <select name="form_data[business_type]" id="business_type" 
                                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                            <option value="">Select type...</option>
                                            <option value="sole_proprietorship">Sole Proprietorship</option>
                                            <option value="partnership">Partnership</option>
                                            <option value="corporation">Corporation</option>
                                            <option value="llc">LLC</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <div>
                        <label for="details" class="block text-sm font-medium text-gray-700">Additional Details (Optional)</label>
                        <textarea name="details" id="details" rows="4"
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Any additional information you'd like to provide..."></textarea>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Important Information</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <p>• Processing time: {{ $service->processing_time_days }} business days</p>
                                    <p>• Service fee: ${{ number_format($service->fee, 2) }}</p>
                                    <p>• You will receive a tracking number after submission</p>
                                    <p>• Incomplete applications may be delayed</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Submit Application
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection