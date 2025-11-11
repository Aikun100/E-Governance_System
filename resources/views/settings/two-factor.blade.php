@extends('layouts.app')

@section('title', 'Two-Factor Authentication - E-Governance')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Two-Factor Authentication</h1>
            <p class="mt-2 text-lg text-gray-600">
                Add an extra layer of security to your account.
            </p>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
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
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-lock mr-3"></i>
                            Update Password
                        </a>
                        <a href="{{ route('two-factor.show') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-md">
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

                <!-- Security Status -->
                <div class="mt-6 bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Security Status</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Password Strength</span>
                            <span class="text-sm font-medium text-green-600">Strong</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">2FA Status</span>
                            <span class="text-sm font-medium {{ session('two_factor_verified') ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ session('two_factor_verified') ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Last Login</span>
                            <span class="text-sm font-medium text-gray-900">
                                {{ now()->subDays(1)->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - 2FA Setup -->
            <div class="md:col-span-2">
                @if(session('two_factor_verified'))
                    <!-- 2FA Enabled State -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Two-Factor Authentication Enabled
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Your account is protected with two-factor authentication.
                            </p>
                        </div>

                        <div class="px-4 py-5 sm:p-6">
                            <div class="bg-green-50 border border-green-200 rounded-md p-4 mb-6">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-green-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-green-800">
                                            Two-factor authentication is active
                                        </h3>
                                        <div class="mt-2 text-sm text-green-700">
                                            <p>Your account is now protected with an extra layer of security.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-900 mb-2">Recovery Codes</h4>
                                    <p class="text-sm text-gray-600 mb-3">Save these codes in a secure place to recover access if you lose your device.</p>
                                    <div class="bg-white p-3 rounded border">
                                        <code class="text-sm font-mono text-gray-800">ABCD-1234</code><br>
                                        <code class="text-sm font-mono text-gray-800">EFGH-5678</code><br>
                                        <code class="text-sm font-mono text-gray-800">IJKL-9012</code>
                                    </div>
                                    <button class="mt-3 text-sm text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-download mr-1"></i>
                                        Download Recovery Codes
                                    </button>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-medium text-gray-900 mb-2">Manage Devices</h4>
                                    <p class="text-sm text-gray-600 mb-3">View and manage trusted devices.</p>
                                    <ul class="space-y-2 text-sm">
                                        <li class="flex justify-between items-center">
                                            <span>Chrome on Windows</span>
                                            <span class="text-green-600 text-xs">Trusted</span>
                                        </li>
                                        <li class="flex justify-between items-center">
                                            <span>Safari on iPhone</span>
                                            <span class="text-green-600 text-xs">Trusted</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Disable 2FA -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <form method="POST" action="{{ route('two-factor.destroy') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <i class="fas fa-times mr-2"></i>
                                        Disable Two-Factor Authentication
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- 2FA Setup State -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Set Up Two-Factor Authentication
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Protect your account with an extra layer of security.
                            </p>
                        </div>

                        <div class="px-4 py-5 sm:p-6">
                            <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle text-blue-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-blue-800">
                                            Enhanced Security
                                        </h3>
                                        <div class="mt-2 text-sm text-blue-700">
                                            <p>Two-factor authentication adds an extra layer of security to your account by requiring more than just a password to sign in.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Setup Steps -->
                            <div class="space-y-6">
                                <!-- Step 1 -->
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                            1
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-medium text-gray-900">Download an Authenticator App</h4>
                                        <p class="mt-1 text-gray-600">Get an authenticator app like Google Authenticator, Authy, or Microsoft Authenticator on your phone.</p>
                                        <div class="mt-3 grid grid-cols-3 gap-4">
                                            <div class="text-center">
                                                <i class="fab fa-google text-2xl text-gray-600 mb-2"></i>
                                                <p class="text-xs text-gray-600">Google Authenticator</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fas fa-mobile-alt text-2xl text-gray-600 mb-2"></i>
                                                <p class="text-xs text-gray-600">Authy</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fab fa-microsoft text-2xl text-gray-600 mb-2"></i>
                                                <p class="text-xs text-gray-600">Microsoft Authenticator</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                            2
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-medium text-gray-900">Scan QR Code</h4>
                                        <p class="mt-1 text-gray-600">Scan this QR code with your authenticator app.</p>
                                        <div class="mt-3 bg-white p-4 rounded-lg border-2 border-dashed border-gray-300 inline-block">
                                            <!-- Placeholder for QR Code -->
                                            <div class="w-48 h-48 bg-gray-200 flex items-center justify-center">
                                                <span class="text-gray-500">QR Code Placeholder</span>
                                            </div>
                                        </div>
                                        <p class="mt-2 text-sm text-gray-500">Or enter this code manually: <code class="font-mono">JBSWY3DPEHPK3PXP</code></p>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                            3
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-medium text-gray-900">Enter Verification Code</h4>
                                        <p class="mt-1 text-gray-600">Enter the 6-digit code from your authenticator app to verify setup.</p>
                                        
                                        <form method="POST" action="{{ route('two-factor.store') }}" class="mt-3">
                                            @csrf
                                            <div class="max-w-xs">
                                                <label for="code" class="block text-sm font-medium text-gray-700">Verification Code</label>
                                                <input 
                                                    type="text" 
                                                    name="code" 
                                                    id="code"
                                                    required
                                                    maxlength="6"
                                                    pattern="[0-9]{6}"
                                                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-center text-lg font-mono"
                                                    placeholder="000000"
                                                >
                                                <button type="submit" 
                                                        class="mt-3 w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                    <i class="fas fa-shield-alt mr-2"></i>
                                                    Enable Two-Factor Authentication
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Benefits -->
                <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Why Enable Two-Factor Authentication?</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-600">
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-green-500 mt-1 mr-3"></i>
                            <span>Protects against password theft</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-user-shield text-green-500 mt-1 mr-3"></i>
                            <span>Prevents unauthorized access</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-lock text-green-500 mt-1 mr-3"></i>
                            <span>Adds extra security layer</span>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-bell text-green-500 mt-1 mr-3"></i>
                            <span>Get alerts for login attempts</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection