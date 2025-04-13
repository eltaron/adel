<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Project_interest extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string'; 
    public $incrementing = false; 

    protected $fillable = ['project_id', 'name', 'email', 'phone', 'massage'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
