<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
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
        'name',
        'national_id',
        'birthdate',
        'password',
        'type',
        'iban',
        'commercial_record',
        'commercial_record_file',
        'proxy_file',
        'email',
        'phone',
        'related_national_id',
        'contract_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    // Accessors / Mutators (optional)
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    // Relationships (if needed later)
    public function contractsAsLessor()
    {
        return $this->hasMany(Contract::class, 'lessor_id');
    }

    public function contractsAsTenant()
    {
        return $this->hasMany(Contract::class, 'tenant_id');
    }
    public function ownedProperties()
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function lessorContracts()
    {
        return $this->hasMany(Contract::class, 'lessor_id');
    }

    public function tenantContracts()
    {
        return $this->hasMany(Contract::class, 'tenant_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'payer_id');
    }
}
