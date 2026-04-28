@extends('layouts.app')

@section('title', 'Location de décoration et mobilier pour mariage')

@section('content')
    <section class="relative overflow-hidden bg-stone-100">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:px-8">
            <div>
                <span class="inline-block rounded-full bg-white px-4 py-1 text-sm font-medium text-stone-600 shadow-sm">
                    Location mariage & événements
                </span>

                <h1 class="mt-6 text-4xl font-semibold leading-tight text-stone-900 md:text-5xl">
                    Sublimez votre mariage avec une décoration élégante à louer
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-stone-600">
                    Mobilier, arches, vaisselle, décoration de table et accessoires :
                    créez une ambiance unique pour le plus beau jour de votre vie.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}"
                       class="rounded-full bg-stone-900 px-6 py-3 text-sm font-medium text-white transition hover:opacity-90">
                        Voir le catalogue
                    </a>

                    <a href="#categories"
                       class="rounded-full border border-stone-300 px-6 py-3 text-sm font-medium text-stone-800 transition hover:bg-white">
                        Découvrir nos univers
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-[2rem] shadow-2xl">
                    <img
                        src="{{ asset('images/hero-mariage.jpg') }}"
                        alt="Décoration de mariage élégante"
                        class="h-[520px] w-full object-cover"
                    >
                </div>

                <div class="absolute -bottom-6 -left-6 hidden rounded-3xl bg-white p-6 shadow-xl md:block">
                    <p class="text-sm text-stone-500">Ambiance</p>
                    <p class="mt-1 text-lg font-semibold text-stone-900">Chic, romantique & sur-mesure</p>
                </div>
            </div>
        </div>
    </section>

    <section id="categories" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">
                    Nos catégories
                </p>
                <h2 class="mt-4 text-3xl font-semibold text-stone-900">
                    Tout le nécessaire pour une réception harmonieuse
                </h2>
                <p class="mt-4 text-stone-600">
                    Sélectionnez les éléments qui correspondent à votre univers et composez une décoration cohérente.
                </p>
            </div>

            <div class="mt-14 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('products.index', ['category' => 'arche']) }}" class="group overflow-hidden rounded-3xl bg-stone-50">
                    <img src="{{ asset('images/categories/arche.jpg') }}" alt="Arches de mariage" class="h-72 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-stone-900">Arches & cérémonies</h3>
                        <p class="mt-2 text-sm text-stone-600">Des décors forts pour votre cérémonie laïque ou religieuse.</p>
                    </div>
                </a>

                <a href="{{ route('products.index', ['category' => 'table']) }}" class="group overflow-hidden rounded-3xl bg-stone-50">
                    <img src="{{ asset('images/categories/table.jpg') }}" alt="Décoration de table" class="h-72 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-stone-900">Art de la table</h3>
                        <p class="mt-2 text-sm text-stone-600">Vaisselle, verrerie, nappage et détails raffinés.</p>
                    </div>
                </a>

                <a href="{{ route('products.index', ['category' => 'mobilier']) }}" class="group overflow-hidden rounded-3xl bg-stone-50">
                    <img src="{{ asset('images/categories/mobilier.jpg') }}" alt="Mobilier événementiel" class="h-72 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-stone-900">Mobilier</h3>
                        <p class="mt-2 text-sm text-stone-600">Assises, tables, bars et pièces déco pour structurer vos espaces.</p>
                    </div>
                </a>

                <a href="{{ route('products.index', ['category' => 'decoration']) }}" class="group overflow-hidden rounded-3xl bg-stone-50">
                    <img src="{{ asset('images/categories/deco.jpg') }}" alt="Décoration événementielle" class="h-72 w-full object-cover transition duration-500 group-hover:scale-105">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-stone-900">Décoration</h3>
                        <p class="mt-2 text-sm text-stone-600">Bougeoirs, vases, signalétique et accessoires d’ambiance.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-stone-50 py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex items-end justify-between gap-6">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-stone-500">
                        Sélection
                    </p>
                    <h2 class="mt-4 text-3xl font-semibold text-stone-900">
                        Nos indispensables du moment
                    </h2>
                </div>

                <a href="{{ route('products.index') }}" class="hidden text-sm font-medium text-stone-700 md:block">
                    Voir tous les produits →
                </a>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @forelse($featuredProducts ?? [] as $product)
                    <article class="overflow-hidden rounded-3xl bg-white shadow-sm">
                        <a href="{{ route('products.show', $product) }}">
                            <img
                                src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.jpg') }}"
                                alt="{{ $product->name }}"
                                class="h-72 w-full object-cover"
                            >
                        </a>

                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-stone-900">{{ $product->name }}</h3>

                            @if(!empty($product->short_description))
                                <p class="mt-2 text-sm text-stone-600">{{ $product->short_description }}</p>
                            @endif

                            <div class="mt-5 flex items-center justify-between">
                                <span class="text-base font-semibold text-stone-900">
                                    {{ number_format($product->price, 2, ',', ' ') }} €
                                </span>

                                <a href="{{ route('products.show', $product) }}"
                                   class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-800 hover:bg-stone-100">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-4">
                        <div class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center text-stone-500">
                            Ajoute quelques produits mis en avant pour alimenter cette section.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-3 lg:px-8">
            <div class="rounded-3xl bg-stone-50 p-8">
                <h3 class="text-xl font-semibold text-stone-900">1. Je sélectionne</h3>
                <p class="mt-3 text-stone-600">
                    Parcourez le catalogue et repérez les pièces qui correspondent à votre thème.
                </p>
            </div>

            <div class="rounded-3xl bg-stone-50 p-8">
                <h3 class="text-xl font-semibold text-stone-900">2. Je demande un devis</h3>
                <p class="mt-3 text-stone-600">
                    Envoyez votre sélection avec la date de votre événement pour vérifier la disponibilité.
                </p>
            </div>

            <div class="rounded-3xl bg-stone-50 p-8">
                <h3 class="text-xl font-semibold text-stone-900">3. Je prépare mon jour J</h3>
                <p class="mt-3 text-stone-600">
                    Nous organisons ensemble le retrait, la livraison ou l’installation selon vos besoins.
                </p>
            </div>
        </div>
    </section>

    <section class="bg-stone-900 py-20 text-white">
        <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-stone-300">
                Votre événement commence ici
            </p>

            <h2 class="mt-4 text-3xl font-semibold md:text-4xl">
                Créez une décoration de mariage qui vous ressemble
            </h2>

            <p class="mt-6 text-lg text-stone-300">
                Besoin d’un accompagnement ou d’une sélection sur mesure ?
                Contactez-nous pour préparer votre réception sereinement.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('products.index') }}"
                   class="rounded-full bg-white px-6 py-3 text-sm font-medium text-stone-900">
                    Parcourir le catalogue
                </a>

                <a href="{{ route('contact') }}"
                   class="rounded-full border border-white/30 px-6 py-3 text-sm font-medium text-white">
                    Demander un devis
                </a>
            </div>
        </div>
    </section>
@endsection