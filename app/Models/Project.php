<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Project extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['category_id', 'title', 'description', 'n_model', 'n_unit', 'area'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function image()
    {
        return $this->hasMany(Image::class);
    }

    public function interest()
    {
        return $this->hasMany(Project_interest::class);
    }

    public function detail()
    {
        return $this->hasOne(Project_detail::class);
    }

    public function vedio()
    {
        return $this->hasone(Vedio::class);
    }

    public function direction()
    {
        return $this->haone(Direaction::class);
    }
}
