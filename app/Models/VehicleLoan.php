<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class VehicleLoan extends Model
{
    use HasFactory, LogsActivity;

    protected $guarded = [];

    public function getActivitylogOptions(): LogOptions
    {
        // TODO: Implement getActivitylogOptions() method.
        return LogOptions::defaults();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function vehicle_repayments(): HasMany
    {
        return $this->hasMany(VehicleRepayment::class);
    }

    public function vehicle_costs(): HasMany
    {
        return $this->hasMany(VehicleCost::class);
    }

    public function balance()
    {
        return $this->vehicle_repayments()->where('status', 'paid')->sum('amount');
    }

    public function cost()
    {
        return $this->vehicle_costs()->sum('usd_amount');
    }

    public function cost_balance()
    {
        return $this->vehicle_costs()->where('status', 'paid')->sum('usd_amount');
    }
}
