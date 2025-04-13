<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Project_detail extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string'; 
    public $incrementing = false; 

    protected $fillable = [
        'project_id', 'parking', 'warehouse', 'elevator', 'floor_material','area','room',
        'bathroom','price', 'window_material', 'cooling_sys', 'heating_sys', 'location'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
