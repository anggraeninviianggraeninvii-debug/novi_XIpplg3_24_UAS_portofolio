<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';
    
    protected $fillable = [
        'title',
        'description',
        'sql_code',
        'tech_tags'
    ];

    protected $casts = [
        'tech_tags' => 'array'
    ];
}