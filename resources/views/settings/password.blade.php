@extends('layouts.app')

@section('title', 'Update Password - E-Governance')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Update Password</h1>
            <p class="mt-2 text-lg text-gray-600">
                Ensure your account is using a long, random password to stay secure.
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
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-user-circle mr-3"></i>
                            Profile Information
                        </a>
                        <a href="{{ route('user-password.edit') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-md">
                            <i class="fas fa-lock mr-3"></i>
                            Update Password
                        </a>
                        <a href="{{ route('two-factor.show') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-shield-alt mr-3"></i>
                            Two-Factor Authentication
                        </a>
                        <a href="{{ route('notifications.edit') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>
                    </nav>
                </div>

                <!-- Password Tips -->
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">Password Tips</h3>
                    <ul class="space-y-2 text-sm text-blue-800">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            Use at least 8 characters
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            Include uppercase & lowercase letters
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            Add numbers and special characters
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            Avoid common words & patterns
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Right Content - Password Form -->
            <div class="md:col-span-2">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            Update Password
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Change your password to keep your account secure.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('user-password.update') }}" class="px-4 py-5 sm:p-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <!-- Current Password -->
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700">
                                    Current Password
                                </label>
                                <input 
                                    type="password" 
                                    name="current_password" 
                                    id="current_password"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('current_password') border-red-500 @enderror"
                                    placeholder="Enter your current password"
                                >
                                @error('current_password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">
                                    New Password
                                </label>
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                                    placeholder="Enter your new password"
                                >
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                    Confirm New Password
                                </label>
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    id="password_confirmation"
                                    required
                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Confirm your new password"
                                >
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Password Strength</h4>
                                <div class="flex space-x-2 mb-2">
                                    <div id="strength-1" class="h-2 flex-1 bg-gray-200 rounded"></div>
                                    <div id="strength-2" class="h-2 flex-1 bg-gray-200 rounded"></div>
                                    <div id="strength-3" class="h-2 flex-1 bg-gray-200 rounded"></div>
                                    <div id="strength-4" class="h-2 flex-1 bg-gray-200 rounded"></div>
                                </div>
                                <p id="strength-text" class="text-sm text-gray-600">Enter a password to check strength</p>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-6 flex justify-end">
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-key mr-2"></i>
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Security Tips -->
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-shield-alt text-yellow-400 text-xl"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-medium text-yellow-800">Security Recommendations</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Use a unique password for this account</li>
                                    <li>Change your password regularly</li>
                                    <li>Enable two-factor authentication for extra security</li>
                                    <li>Never share your password with anyone</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Password Strength Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const strengthBars = [
        document.getElementById('strength-1'),
        document.getElementById('strength-2'),
        document.getElementById('strength-3'),
        document.getElementById('strength-4')
    ];
    const strengthText = document.getElementById('strength-text');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        // Length check
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;

        // Complexity checks
        if (/[A-Z]/.test(password)) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        // Cap strength at 4
        strength = Math.min(strength, 4);

        // Update bars
        strengthBars.forEach((bar, index) => {
            if (index < strength) {
                let color;
                if (strength === 1) color = 'bg-red-500';
                else if (strength === 2) color = 'bg-orange-500';
                else if (strength === 3) color = 'bg-yellow-500';
                else color = 'bg-green-500';
                
                bar.className = `h-2 flex-1 rounded ${color}`;
            } else {
                bar.className = 'h-2 flex-1 bg-gray-200 rounded';
            }
        });

        // Update text
        const texts = [
            'Very Weak',
            'Weak',
            'Fair',
            'Good',
            'Strong'
        ];
        strengthText.textContent = texts[strength];
        strengthText.className = `text-sm font-medium ${
            strength === 0 ? 'text-red-600' :
            strength === 1 ? 'text-red-600' :
            strength === 2 ? 'text-orange-600' :
            strength === 3 ? 'text-yellow-600' : 'text-green-600'
        }`;
    });
});
</script>

<!-- Font Awesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection