

@extends('layouts.app')

@section('content')

  <div class="max-w-7xl mx-auto p-6">
<h1 class="text-4xl font-bold text-red-500">
    Hello Tailwind
</h1>
    <h1 class="text-2xl font-bold mb-6">
        Catalogue
    </h1>

    <div class="mt-6">
       @foreach($products as $product)
<div class="border p-4">

    <img src="{{ $product->image }}" class="h-32">

    <h2>{{ $product->name }}</h2>

    <p>{{ $product->price }} €</p>

    <button wire:click="add({{ $product->id }})">
        Ajouter
    </button>

</div>
@endforeach
</div>
@endsection

