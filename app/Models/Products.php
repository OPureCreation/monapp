<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
Use  App\Models\Categories;


class Products extends Model
{
    use HasFactory;

    // Colonnes que l'on peut remplir via mass assignment
    protected $fillable = [
        'idProduit',
        'code_produit',
        'libelle',
        'id_fam',
        'famille',
        'sousfam',
        'id_emb',
        'condt',
        'tva_prod',
        'stock',
        'actif',
        'propre',
        'livraison',
        'kit',
        'qtiteProduitKit',
        'prixLocHt',
        'prixLocTtc',
        'prixCessionHt',
        'prixCessionTtc',
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class);
    }

   
}
