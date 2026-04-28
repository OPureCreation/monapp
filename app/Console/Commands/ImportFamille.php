<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Famille ;// 👈 OBLIGATOIRE
use App\Models\SousFamille;
use App\Services\FamilleApiService;


use Illuminate\Support\Str;


class ImportFamille extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:famille';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(FamilleApiService $api)
    {
        $payload = $api->fetch();


$familles = $payload['famille'] ?? [];


        foreach ($familles as $item) {
    if (empty($item['idFamille'])) {
        continue;
    }

     $famille = Famille::updateOrCreate(
            ['api_id' => (int) $item['idFamille']],
            ['libelle' => $item['libelleFamille'] ?? null]
        );

foreach (($item['sousFamille'] ?? []) as $sousItem) {
            if (empty($sousItem['idSousFamille'])) {
                continue;
            }

            SousFamille::updateOrCreate(
                ['api_id' => (int) $sousItem['idSousFamille']],
                [
                    'famille_id' => $famille->id,
                    'libelle' => $sousItem['libelleSousFamille'] ?? null,
                ]
            );
        }

}
        $this->info('Familles importées avec succès');
    }
}
