<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Products;

class Categories extends Model
{
    use HasFactory;

    // Colonnes que l'on peut remplir via mass assignment
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function products()
{
    return $this->hasMany(Products::class);
}
}
