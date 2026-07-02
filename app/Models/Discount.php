<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\DiscountBundle;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'value',
        'min_purchase',
        'is_active',
        'started_at',
        'ended_at'
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'is_active' => 'boolean',
        'started_at' => 'datetime',
        'ended_at' => 'datetime'
    ];

    // Relationships
    public function bundles()
    {
        return $this->hasMany(DiscountBundle::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('started_at')
                  ->orWhere('started_at', '<=', now());
            })
            ->where(function($q) {
                $q->whereNull('ended_at')
                  ->orWhere('ended_at', '>=', now());
            });
    }



}