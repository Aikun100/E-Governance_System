@extends('layouts.auth')

@section('title', 'Verify Email - E-Governance')

@section('auth-title', 'Verify email')
@section('auth-description', 'Please verify your email address by clicking on the link we just emailed to you.')

@section('auth-content')
    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-center text-sm font-medium text-green-600">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <div class="space-y-6 text-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-blue-600 hover:text-blue-900">
                Log out
            </button>
        </form>
    </div>
@endsection