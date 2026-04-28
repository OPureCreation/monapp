<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class FamilleApiService
{

public function fetch()
{
    return Http::get('http://1clicreceptionv2.consonanceweb.info/cwlocvsl/ws/demandeProduitFamille.php?famille&token=CYzBz69dKMmj5vHQrGft')->json();
}
}
