<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationsController extends Controller
{
    public function edit(): View
    {
        return view('settings.notifications', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email_notifications' => ['boolean'],
            'sms_notifications' => ['boolean'],
            'push_notifications' => ['boolean'],
            'service_updates' => ['boolean'],
            'security_alerts' => ['boolean'],
            'marketing_emails' => ['boolean'],
        ]);

        // In a real application, you would save these preferences to the database
        $request->session()->put('notification_preferences', $validated);

        return back()->with('success', 'Notification preferences updated successfully.');
    }
}