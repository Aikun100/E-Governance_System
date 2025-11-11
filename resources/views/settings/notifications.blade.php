@extends('layouts.app')

@section('title', 'Notification Settings - E-Governance')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Notification Settings</h1>
            <p class="mt-2 text-lg text-gray-600">
                Manage how you receive notifications and updates.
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
                           class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                            <i class="fas fa-shield-alt mr-3"></i>
                            Two-Factor Authentication
                        </a>
                        <a href="{{ route('notifications.edit') }}" 
                           class="flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-md">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>
                    </nav>
                </div>

                <!-- Notification Summary -->
                <div class="mt-6 bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Notification Summary</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Active Channels</span>
                            <span class="text-sm font-medium text-gray-900">2/3</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Daily Notifications</span>
                            <span class="text-sm font-medium text-gray-900">3-5</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Last Updated</span>
                            <span class="text-sm font-medium text-gray-900">
                                {{ now()->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Notification Preferences -->
            <div class="md:col-span-2">
                <form method="POST" action="{{ route('notifications.update') }}">
                    @csrf
                    @method('PUT')

                    <!-- Email Notifications -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                                <i class="fas fa-envelope mr-2 text-blue-600"></i>
                                Email Notifications
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Control what type of emails you receive from us.
                            </p>
                        </div>

                        <div class="px-4 py-5 sm:p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <label for="service_updates" class="text-sm font-medium text-gray-900">
                                            Service Request Updates
                                        </label>
                                        <p class="text-sm text-gray-500">Get notified about your service request status changes</p>
                                    </div>
                                    <input type="checkbox" 
                                           name="service_updates" 
                                           id="service_updates"
                                           value="1"
                                           {{ session('notification_preferences.service_updates', true) ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <label for="security_alerts" class="text-sm font-medium text-gray-900">
                                            Security Alerts
                                        </label>
                                        <p class="text-sm text-gray-500">Important security notifications about your account</p>
                                    </div>
                                    <input type="checkbox" 
                                           name="security_alerts" 
                                           id="security_alerts"
                                           value="1"
                                           {{ session('notification_preferences.security_alerts', true) ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <label for="marketing_emails" class="text-sm font-medium text-gray-900">
                                            News & Updates
                                        </label>
                                        <p class="text-sm text-gray-500">Receive news about new services and features</p>
                                    </div>
                                    <input type="checkbox" 
                                           name="marketing_emails" 
                                           id="marketing_emails"
                                           value="1"
                                           {{ session('notification_preferences.marketing_emails', false) ? 'checked' : '' }}
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Push Notifications -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                                <i class="fas fa-bell mr-2 text-green-600"></i>
                                Push Notifications
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Receive instant notifications in your browser.
                            </p>
                        </div>

                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label for="push_notifications" class="text-sm font-medium text-gray-900">
                                        Enable Push Notifications
                                    </label>
                                    <p class="text-sm text-gray-500">Get real-time updates about your service requests</p>
                                </div>
                                <input type="checkbox" 
                                       name="push_notifications" 
                                       id="push_notifications"
                                       value="1"
                                       {{ session('notification_preferences.push_notifications', true) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            </div>
                        </div>
                    </div>

                    <!-- SMS Notifications -->
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 flex items-center">
                                <i class="fas fa-sms mr-2 text-purple-600"></i>
                                SMS Notifications
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Receive text messages for important updates.
                            </p>
                        </div>

                        <div class="px-4 py-5 sm:p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label for="sms_notifications" class="text-sm font-medium text-gray-900">
                                        Enable SMS Notifications
                                    </label>
                                    <p class="text-sm text-gray-500">Get text messages for urgent service updates</p>
                                </div>
                                <input type="checkbox" 
                                       name="sms_notifications" 
                                       id="sms_notifications"
                                       value="1"
                                       {{ session('notification_preferences.sms_notifications', false) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-save mr-2"></i>
                            Save Preferences
                        </button>
                    </div>
                </form>

                <!-- Notification Examples -->
                <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Notification Examples</h3>
                    <div class="space-y-3">
                        <div class="bg-white p-3 rounded border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">Service Request Approved</p>
                                    <p class="text-sm text-gray-600">Your business registration has been approved</p>
                                </div>
                                <span class="text-xs text-gray-500">2 hours ago</span>
                            </div>
                        </div>
                        <div class="bg-white p-3 rounded border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">Document Required</p>
                                    <p class="text-sm text-gray-600">Additional documents needed for your application</p>
                                </div>
                                <span class="text-xs text-gray-500">1 day ago</span>
                            </div>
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