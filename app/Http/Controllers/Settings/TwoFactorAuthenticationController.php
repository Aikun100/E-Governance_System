<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class TwoFactorAuthenticationController extends Controller
{
    public function show(): View
    {
        return view('settings.two-factor', [
            'user' => Auth::user()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        // In a real implementation, you would verify the 2FA code here
        // For demo purposes, we'll just set a session value

        $request->session()->put('two_factor_verified', true);

        return back()->with('success', 'Two-factor authentication has been enabled.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('two_factor_verified');

        return back()->with('success', 'Two-factor authentication has been disabled.');
    }
}