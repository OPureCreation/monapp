<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
   use HasFactory;

    // Colonnes que l'on peut remplir via mass assignment
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];
}
