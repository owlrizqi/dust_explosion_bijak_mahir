<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'img_name',
        'doc_name',
        'img_path',
        'doc_path',
    ];

    public function projects()
    {
        return $this->belongsTo(Project::class, 'projects_id');
    }
}
