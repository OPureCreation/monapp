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
            $table->string('famille');
            $table->string('sousFamille');
            $table->string('idEmballage');
            $table->string('conditionnementProduit');
            $table->string('tvaProduit');
            $table->string('stock');
            $table->string('kit');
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
