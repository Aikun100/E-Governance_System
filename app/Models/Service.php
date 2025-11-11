<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', // Make sure this matches the migration
        'department_id',
        'name',
        'description',
        'requirements',
        'processing_time_days',
        'fee',
        'is_online',
        'is_active'
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'is_online' => 'boolean',
        'is_active' => 'boolean',
        'requirements' => 'array'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }
}