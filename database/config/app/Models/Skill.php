<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $table = 'skills';
    
    protected $fillable = [
        'category',
        'icon',
        'level',
        'description',
        'skills_list'
    ];

    protected $casts = [
        'skills_list' => 'array'
    ];
}