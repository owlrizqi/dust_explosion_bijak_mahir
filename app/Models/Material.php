<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ignition',
        'oxygen',
        'combustible',
        'confinement',
        'dispersion',
        'ignition_descr',
        'oxygen_descr',
        'combustible_descr',
        'confinement_descr',
        'dispersion_descr',
        'projects_id',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'projects_id');
    }

}
