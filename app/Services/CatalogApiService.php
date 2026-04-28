<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CatalogApiService
{
    protected string $url = 'http://1clicreceptionv2.consonanceweb.info/cwlocvsl/ws/demandeProduitFamille.php';
    protected string $token = 'CYzBz69dKMmj5vHQrGft';

    protected function fetch(): array
    {
        $response = Http::get($this->url, [
            'produits' => '',
            'token' => $this->token,
        ]);

        if ($response->failed()) {
            return [];
        }

        return $response->json();
    }

    public function getRawData(): array
    {
        return $this->fetch();
    }

    public function getProducts(): array
    {
        $data = $this->fetch();

        if (!is_array($data)) {
            return [];
        }

        return $data;
    }

    public function getActiveProducts(): array
    {
        return array_values(array_filter($this->getProducts(), function ($product) {
            return isset($product['actif']) && $product['actif'] === 'o';
        }));
    }

    public function getFamilies(): array
    {
        $products = $this->getActiveProducts();

        $families = [];

        foreach ($products as $product) {
            $idFam = $product['id_fam'] ?? null;
            $famille = $product['famille'] ?? null;

            if (!$idFam || !$famille) {
                continue;
            }

            $families[$idFam] = [
                'id_fam' => $idFam,
                'famille' => $famille,
            ];
        }

        return array_values($families);
    }

    public function getProductsByFamily(?string $familyId = null): array
    {
        $products = $this->getActiveProducts();

        if (!$familyId) {
            return $products;
        }

        return array_values(array_filter($products, function ($product) use ($familyId) {
            return isset($product['id_fam']) && (string) $product['id_fam'] === (string) $familyId;
        }));
    }

    public function getProduct(string $id): ?array
    {
        foreach ($this->getActiveProducts() as $product) {
            if (isset($product['idProduit']) && (string) $product['idProduit'] === (string) $id) {
                return $product;
            }
        }

        return null;
    }
}