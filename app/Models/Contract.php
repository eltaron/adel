<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    use HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            // Ensure the model gets a UUID before it's created
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
    protected $fillable = [
        'contract_method',
        'contract_type',
        'contract_holder_type',
        'lessor_id',
        'tenant_id',
        'contract_number',
        'property_id',
        'rental_amount',
        'payment_frequency',
        'duration',
        'property_type',
        'city_id',
        'region_id',
        'postal_code',
        'building_number',
        'additional_number',
        'electricity_meter_number',
        'water_meter_number',
        'ejar_verification_number',
        'status',
        'contract_date',
        'insurance_amount',
        'daily_penalty_amount',
    ];

    protected $casts = [
        'contract_date' => 'date',
        'rental_amount' => 'decimal:2',
        'insurance_amount' => 'decimal:2',
        'daily_penalty_amount' => 'decimal:2',
        'duration' => 'integer',
    ];

    public function lessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lessor_id');
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
