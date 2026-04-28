<?php

namespace App\Http\Controllers;

use App\Services\CatalogApiService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function __construct(private CatalogApiService $api) {}

    public function index(Request $request)
    {
        $familyId = $request->query('family');

        $families = $this->api->getFamilies();
        $products = $this->api->getProductsByFamily($familyId);

        return view('catalog.index', compact('families', 'products', 'familyId'));
    }

    public function show(string $id)
    {
        $product = $this->api->getProduct($id);

        abort_if(!$product, 404);

        return view('catalog.show', compact('product'));
    }
}