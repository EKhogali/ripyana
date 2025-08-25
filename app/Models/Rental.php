<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    /** @use HasFactory<\Database\Factories\RentalFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id','car_id','driver_id','work_place','invoice_number',
        'start_date','end_date','daily_rate','days_count','total_cost',
        'status','rebiana_pct_amount','operate_pct_amount',
    ];

    protected $casts = [
        'start_date'          => 'datetime',
        'end_date'            => 'datetime',
        'daily_rate'          => 'decimal:2',
        'days_count'          => 'decimal:2',
        'total_cost'          => 'decimal:2',
        'rebiana_pct_amount'  => 'decimal:2',
        'operate_pct_amount'  => 'decimal:2',
    ];

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function car(): BelongsTo { return $this->belongsTo(Car::class); }
    public function driver(): BelongsTo { return $this->belongsTo(Driver::class); }
}
