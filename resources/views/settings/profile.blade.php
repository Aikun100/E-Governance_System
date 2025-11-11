@extends('layouts.app')

@section('title', 'Profile Settings - E-Governance')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profile Settings</h1>
            <p class="mt-2 text-lg text-gray-600">
                Manage your account profile information and email address.
            </p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-8 md:grid-cols-3">
            <!-- Left Sidebar - Navigation -->
            <div class="md:col-span-1">
                <div class="bg-white shadow rounded-lg">
                    <nav class="space-y-1 p-4">
                        <a href="{{ route('profile.edit') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-md">
                            <i class="fas fa-user-circle mr-3"></i>
                            Profile Information
                        </a>
                        <a href="{{ route('user-password.edit') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-lock mr-3"></i>
                            Update Password
                        </a>
                        <a href="{{ route('two-factor.show') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-shield-alt mr-3"></i>
                            Two-Factor Authentication
                        </a>
                        <a href="#" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>
                    </nav>
                </div>

                <!-- Account Stats -->
                <div class="mt-6 bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Overview</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Member since</span>
                            <span class="text-sm font-medium text-gray-900">
                                {{ $user->created_at->format('M d, Y') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Email verified</span>
                            <span class="text-sm font-medium {{ $user->hasVerifiedEmail() ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Service requests</span>
                            <span class="text-sm font-medium text-gray-900">
                                {{ $user->serviceRequests()->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Profile Form -->
            <div class="md:col-span-2">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Profile Information
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Update your account's profile information and email address.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" class="px-4 py-5 sm:p-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Name -->
                            <div class="sm:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Full Name
                                </label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                    placeholder="Enter your full name"
                                >
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="sm:col-span-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email Address
                                </label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    value="{{ old('email', $user->email) }}"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                    placeholder="Enter your email address"
                                >
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Verification Status -->
                            @if (!$user->hasVerifiedEmail())
                                <div class="sm:col-span-2">
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                                            </div>
                                            <div class="ml-3">
                                                <h3 class="text-sm font-medium text-yellow-800">
                                                    Email Not Verified
                                                </h3>
                                                <div class="mt-2 text-sm text-yellow-700">
                                                    <p>Your email address is not verified. Please check your email for a verification link.</p>
                                                    <form method="POST" action="{{ route('verification.send') }}" class="mt-2">
                                                        @csrf
                                                        <button type="submit" class="text-sm text-yellow-800 hover:text-yellow-900 underline">
                                                            Resend verification email
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="sm:col-span-2">
                                    <div class="bg-green-50 border border-green-200 rounded-md p-4">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-check-circle text-green-400"></i>
                                            </div>
                                            <div class="ml-3">
                                                <h3 class="text-sm font-medium text-green-800">
                                                    Email Verified
                                                </h3>
                                                <div class="mt-2 text-sm text-green-700">
                                                    <p>Your email address has been successfully verified.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6 flex justify-end">
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Delete Account Section -->
                <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 text-red-600">
                            Delete Account
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Permanently delete your account and all associated data.
                        </p>
                    </div>

                    <div class="px-4 py-5 sm:p-6">
                        <div class="bg-red-50 border border-red-200 rounded-md p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">
                                        Are you sure you want to delete your account?
                                    </h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p>Once your account is deleted, all of your resources and data will be permanently erased. This action cannot be undone.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Account Form -->
                        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4" id="deleteAccountForm">
                            @csrf
                            @method('DELETE')

                            <div class="mb-4">
                                <label for="password" class="block text-sm font-medium text-gray-700">
                                    Confirm Password
                                </label>
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter your password to confirm"
                                >
                            </div>

                            <button type="button" 
                                    onclick="confirmDelete()"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <i class="fas fa-trash mr-2"></i>
                                Delete Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Script -->
<script>
function confirmDelete() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
        document.getElementById('deleteAccountForm').submit();
    }
}
</script>

<!-- Font Awesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection