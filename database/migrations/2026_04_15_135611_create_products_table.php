<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
             $table->string('idProduit'); 
            $table->string('code_produit'); 
            $table->string('libelle');
             $table->string('id_fam');
            $table->string('famille');
            $table->string('sousfam');
            $table->string('id_emb');
            $table->string('condt');
            $table->string('tva_prod');
            $table->string('stock');
            $table->string('kit');
             $table->string('actif');
              $table->string('livraison');
              $table->string('propre');
            $table->string('qtiteProduitKit');
            $table->string('prixLocHt');
            $table->string('prixLocTtc');
            $table->string('prixCessionHt');
            $table->string('prixcessionTtc');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
