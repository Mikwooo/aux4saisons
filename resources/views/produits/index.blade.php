@extends('layouts.app')

@section('title', 'Nos produits — Aux 4 Saisons')

@section('content')

<section class="block">
    <div class="sec-head">
        <div>
            <span class="kicker">Notre étal</span>
            <h2>Nos produits</h2>
        </div>
    </div>

    {{-- BARRE DE FILTRES --}}
    <div class="filtres">
        <a href="{{ route('produits.index') }}"
           class="filtre {{ $categorieActive === 'tous' ? 'actif' : '' }}">Tous</a>

        @foreach($categories as $categorie)
            <a href="{{ route('produits.index', ['categorie' => $categorie->slug]) }}"
               class="filtre {{ $categorieActive === $categorie->slug ? 'actif' : '' }}">
                {{ $categorie->name }}
            </a>
        @endforeach

        <a href="{{ route('produits.index', ['categorie' => 'saison']) }}"
           class="filtre {{ $categorieActive === 'saison' ? 'actif' : '' }}">De saison</a>

        <a href="{{ route('produits.index', ['categorie' => 'promos']) }}"
           class="filtre {{ $categorieActive === 'promos' ? 'actif' : '' }}">Mis en avant</a>
    </div>

    {{-- GRILLE DE PRODUITS --}}
    <div class="grid-prod">
        @forelse($produits as $produit)
            <article class="prod">
                <div class="ph">
                    @if($produit->image)
                        <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->name }}">
                    @else
                        <div class="photo-ph">[ Photo ]</div>
                    @endif
                </div>
                <div class="body">
                    <span class="cat">{{ $produit->category->name }}</span>
                    <h3>{{ $produit->name }}</h3>
                    @if($produit->origin)
                        <p class="origin">📍 {{ $produit->origin }}</p>
                    @endif
                    <span class="price">{{ number_format($produit->price, 2, ',', ' ') }}€ / {{ $produit->unit }}</span>
                </div>
            </article>
        @empty
            <p style="grid-column:1/-1;text-align:center;color:#6b6453;padding:2rem">
                Aucun produit dans cette catégorie pour le moment.
            </p>
        @endforelse
    </div>

</section>

@endsection