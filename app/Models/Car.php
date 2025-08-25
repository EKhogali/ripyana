<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    /** @use HasFactory<\Database\Factories\CarFactory> */
    use HasFactory;
    protected $fillable = [
        'make','model','year','vin','plate_number',
        'hours_on_meter','status','rate_per_day','notes',
    ];

    protected $casts = [
        'year'          => 'integer',
        'hours_on_meter'=> 'integer',
        'rate_per_day'  => 'decimal:2',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
