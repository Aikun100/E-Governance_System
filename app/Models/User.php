<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department_id',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // Role methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isUser(): bool
    {
        return $this->role === 'user' || $this->role === null;
    }

    public function getRoleDisplayAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Administrator',
            'staff' => 'Staff Member',
            default => 'Citizen User'
        };
    }

    // This method might be called by some packages or legacy code
    public function hasRole($role): bool
    {
        return $this->role === $role;
    }

    // Alternative method for multiple role checks
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    // Check if user can access staff features
    public function canAccessStaffPanel(): bool
    {
        return $this->isStaff() || $this->isAdmin();
    }

    // Method for middleware authorization
    public function canStaff(): bool
    {
        return $this->isStaff() || $this->isAdmin();
    }
}