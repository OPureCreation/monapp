<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class ProductApiService
{

public function fetch()
{
    return Http::get('http://1clicreceptionv2.consonanceweb.info/cwlocvsl/ws/demandeProduitFamille.php?produits&token=CYzBz69dKMmj5vHQrGft')->json();
}
}
