@extends('layouts.app')

@section('title', 'Catalogue')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-12">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-stone-900">Catalogue</h1>
            <p class="mt-2 text-stone-600">Sélectionnez les produits pour préparer votre demande de devis.</p>
        </div>

        
    </div>

    <div class="mt-10 grid gap-10 lg:grid-cols-4">
        <aside class="lg:col-span-1">
            <div class="rounded-2xl border border-stone-200 p-5">
                <h2 class="text-lg font-semibold text-stone-900">Familles</h2>

                <ul class="mt-4 space-y-3">
                    <li>
                        <a href="{{ route('catalog.index') }}"
                           class="{{ empty($familyId) ? 'font-semibold text-stone-900' : 'text-stone-600' }}">
                            Toutes les familles
                        </a>
                    </li>

                    @foreach ($families as $family)
                        <li>
                            <a href="{{ route('catalog.index', ['family' => $family['id_fam']]) }}"
                               class="{{ (string) $familyId === (string) $family['id_fam'] ? 'font-semibold text-stone-900' : 'text-stone-600' }}">
                                {{ $family['famille'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        <section class="lg:col-span-3">
            @if(count($products))
                <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <article class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                            <div class="aspect-[4/3] bg-stone-100"></div>

                            <div class="p-5">
                                <p class="text-xs uppercase tracking-wide text-stone-500">
                                    {{ $product['famille'] ?? '' }}
                                </p>

                                <h2 class="mt-2 text-lg font-semibold text-stone-900">
                                    {{ $product['libelle'] ?? 'Produit' }}
                                </h2>

                                <div class="mt-3 space-y-1 text-sm text-stone-600">
                                    @if(isset($product['stock']))
                                        <p>Stock : {{ $product['stock'] }}</p>
                                    @endif

                                    @if(($product['livraison'] ?? 'n') === 'o')
                                        <p>Livraison possible</p>
                                    @endif
                                </div>

                                <div class="mt-5 flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm text-stone-500">À partir de</p>
                                        <p class="text-lg font-semibold text-stone-900">
                                            {{ number_format((float) ($product['prixLocTtc'] ?? 0), 2, ',', ' ') }} €
                                        </p>
                                    </div>

                                    <a href="{{ route('catalog.show', $product['idProduit']) }}"
                                       class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-800">
                                        Voir
                                    </a>
                                </div>

                                <form action="{{ route('quote.add') }}" method="POST" class="mt-4 flex items-center gap-3">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $product['idProduit'] }}">
                                    <input type="hidden" name="name" value="{{ $product['libelle'] ?? '' }}">
                                    <input type="hidden" name="price" value="{{ $product['prixLocTtc'] ?? 0 }}">

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="1"
                                        min="1"
                                        class="w-20 rounded-lg border border-stone-300 px-3 py-2"
                                    >

                                    <button type="submit"
                                            class="rounded-full bg-stone-900 px-4 py-2 text-sm font-medium text-white">
                                        Ajouter
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-stone-300 p-10 text-center text-stone-500">
                    Aucun produit trouvé.
                </div>
            @endif
        </section>
    </div>
</div>
@endsection