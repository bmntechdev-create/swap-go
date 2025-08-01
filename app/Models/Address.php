<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country_id',
        'type',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Get the parent addressable model (customer, user, etc.).
     */
    public function addressable()
    {
        return $this->morphTo();
    }

    /**
     * Get the country for this address
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the full address as a formatted string
     */
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country?->name
        ]);

        return implode(', ', $parts);
    }

    /**
     * Scope for default addresses
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope for addresses by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
} 