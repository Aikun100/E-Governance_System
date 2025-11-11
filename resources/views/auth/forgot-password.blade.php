@extends('layouts.auth')

@section('title', 'Forgot Password - E-Governance')

@section('auth-title', 'Forgot password')
@section('auth-description', 'Enter your email to receive a password reset link')

@section('auth-content')
    @if (session('status'))
        <div class="mb-4 text-center text-sm font-medium text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus 
                autocomplete="email"
                placeholder="email@example.com"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
            >
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end">
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Email password reset link
            </button>
        </div>

        <!-- Back to Login -->
        <div class="mt-4 text-center text-sm text-gray-600">
            Or, return to 
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-900">log in</a>
        </div>
    </form>
@endsection