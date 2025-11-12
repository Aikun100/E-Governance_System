<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(): View
    {
        $staff = User::where('role', 'staff')
            ->with('department')
            ->latest()
            ->paginate(10);

        return view('admin.staff.index', compact('staff'));
    }

    public function create(): View
    {
        $departments = Department::where('is_active', true)->get();
        return view('admin.staff.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'department_id' => ['required', 'exists:departments,id'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
            'department_id' => $validated['department_id'],
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function edit(User $staff): View
    {
        if (!$staff->isStaff()) {
            abort(404);
        }

        $departments = Department::where('is_active', true)->get();
        return view('admin.staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        if (!$staff->isStaff()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $staff->id],
            'department_id' => ['required', 'exists:departments,id'],
            'is_active' => ['boolean'],
        ]);

        $staff->update($validated);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff account updated successfully.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        if (!$staff->isStaff()) {
            abort(404);
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff account deleted successfully.');
    }
}