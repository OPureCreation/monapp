<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Products; // 👈 OBLIGATOIRE
use App\Services\ProductApiService;
use App\Models\Categories;
use Illuminate\Support\Str;


class ImportProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(ProductApiService $api)
    {
        $products = $api->fetch();


        foreach ($products as $item) {
    if (empty($item['idProduit'])) {
        continue;
    }


    Products::updateOrCreate(
        ['idProduit' => $item['idProduit']],
        [
        'code_produit' => $item['code_produit'] ?? 0,
        'libelle' => $item['libelle'] ?? null,
        'id_fam' => $item['id_fam'] ?? 0,
        'famille' => $item['famille'] ?? null,
        'sousfam' => $item['sousfam'] ?? 0,
        'id_emb' => $item['id_emb'] ?? 0,
        'condt' => $item['condt'] ?? 0,
        'tva_prod' => $item['tva_prod'] ?? 0,
        'stock' => $item['stock'] ?? 0,
        'kit' => $item['kit'] ?? 'n',
        'livraison' => $item['livraison'] ?? 'n',
        'actif' => $item['actif'] ?? 'n',
        'propre' => $item['propre'] ?? 'o',
        'qtiteProduitKit' => $item['qtiteProduitKit'] ?? 0,
        'prixLocHt' => $item['prixLocHt'] ?? 0,
        'prixLocTtc' => $item['prixLocTtc'] ?? 0,
        'prixCessionHt' => $item['prixCessionHt'] ?? 0,
        'prixCessionTtc' => $item['prixCessionTtc'] ?? 0,
        ]
    );
}
        $this->info('Produits importés avec succès');
    }
}
