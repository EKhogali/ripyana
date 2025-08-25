<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Driver extends Model
{
    /** @use HasFactory<\Database\Factories\DriverFactory> */
    use HasFactory;

    protected $fillable = [
        'name','email','phone','license_number','license_expires_at','status','notes',
    ];

    protected $casts = [
        'license_expires_at' => 'date',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
