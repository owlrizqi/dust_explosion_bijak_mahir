<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'users_id',
        'company_name',
        'location',
        'city',
        'state',
        'description',
        'date',
        'time',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'projects_id');
    }

    public function project_assets()
    {
        return $this->hasMany(ProjectAsset::class, 'projects_id');
    }
}
