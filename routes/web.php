<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceRequestController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Staff\StaffServiceRequestController;

// Public / Guest Routes
Route::get('/', fn() => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
    Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', ['token' => $token]))->name('password.reset');
});

// Email Verification
Route::get('/email/verify', fn() => view('auth.verify-email'))
    ->middleware('auth')
    ->name('verification.notice');

// Confirm Password
Route::get('/confirm-password', fn() => view('auth.confirm-password'))
    ->middleware('auth')
    ->name('password.confirm');

// Authenticated User Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn() => view('dashboard'))->name('dashboard');

    // E-Governance Routes
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

    Route::get('/service-requests', [ServiceRequestController::class, 'index'])->name('service-requests.index');
    Route::get('/service-requests/create/{service}', [ServiceRequestController::class, 'create'])->name('service-requests.create');
    Route::post('/service-requests/{service}', [ServiceRequestController::class, 'store'])->name('service-requests.store');
    Route::get('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('service-requests.show');
});

// Admin Routes
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Service Requests Management
    Route::get('/service-requests', [AdminServiceRequestController::class, 'index'])->name('service-requests.index');
    Route::get('/service-requests/{serviceRequest}', [AdminServiceRequestController::class, 'show'])->name('service-requests.show');
    Route::put('/service-requests/{serviceRequest}', [AdminServiceRequestController::class, 'update'])->name('service-requests.update');

    // Staff Management
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    // Services Management
    Route::resource('services', Admin\ServiceController::class);
});

// Staff Routes - Using the registered middleware
Route::middleware(['auth', 'verified', 'check.staff.access'])->prefix('staff')->name('staff.')->group(function () {
    // Staff dashboard
    Route::get('/dashboard', function () {
        $departmentId = auth()->user()->department_id;
        
        $stats = [
            'total_requests' => \App\Models\ServiceRequest::whereHas('service', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->count(),
            'pending_requests' => \App\Models\ServiceRequest::whereHas('service', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->where('status', 'pending')->count(),
            'under_review' => \App\Models\ServiceRequest::whereHas('service', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->where('status', 'under_review')->count(),
            'completed_today' => \App\Models\ServiceRequest::whereHas('service', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->where('status', 'completed')
              ->whereDate('completed_at', today())->count(),
        ];

        $recentRequests = \App\Models\ServiceRequest::with(['user', 'service'])
            ->whereHas('service', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })
            ->latest()
            ->take(10)
            ->get();

        return view('admin.staff.dashboard', compact('stats', 'recentRequests'));
    })->name('dashboard');

    // Service requests routes - use controller directly
    Route::get('/service-requests', [\App\Http\Controllers\Staff\StaffServiceRequestController::class, 'index'])->name('service-requests.index');
    Route::get('/service-requests/{serviceRequest}', [\App\Http\Controllers\Staff\StaffServiceRequestController::class, 'show'])->name('service-requests.show');
    Route::put('/service-requests/{serviceRequest}', [\App\Http\Controllers\Staff\StaffServiceRequestController::class, 'update'])->name('service-requests.update');

});

// Include Settings Routes
require __DIR__.'/settings.php';