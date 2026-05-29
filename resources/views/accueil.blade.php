@extends('layouts.app')

@section('title', 'Aux 4 Saisons — Primeur à Sedan')

@section('content')

<header class="hero">
    <div>
        <span class="hero-tag"><span class="dot"></span> Primeur de quartier · Sedan</span>
        <h1>Bienvenue chez <em>Aux 4 Saisons</em></h1>
        <p class="lead">Fruits et légumes frais, sélectionnés chaque matin. Le bon goût du marché, à deux pas de chez vous.</p>
        <div class="hero-actions">
            <a href="{{ route('produits.index') }}" class="btn-ghost">Voir les produits</a>
            <a href="{{ route('panier.show') }}" class="btn-primary">Réserver le panier du jour</a>
        </div>
    </div>
    <div class="hero-photo">
        <img src="{{ asset('images/devanture.png') }}" alt="Devanture Aux 4 Saisons" style="height:100%;width:100%;object-fit:cover">
        <div class="float-card"><span class="ico">🌿</span><div><b>Arrivage 2 fois par semaine</b><span>Produits frais et bien conservés</span></div></div>
    </div>
</header>

{{-- PANIER DU JOUR --}}
@if($panierDuJour)
<section class="panier-jour" id="panier">
    <div class="pj-card">
        <div class="pj-photo">
            @if($panierDuJour->image)
                <img src="{{ asset('storage/' . $panierDuJour->image) }}" alt="{{ $panierDuJour->title }}">
            @else
                <div class="photo-ph">[ Photo du panier ]</div>
            @endif
        </div>
        <div class="pj-body">
            <span class="pj-badge">⭐ Le panier du jour</span>
            <h2>{{ $panierDuJour->title }}</h2>
            @if($panierDuJour->composition)
                <div class="pj-compo">{{ $panierDuJour->composition }}</div>
            @endif
            <div class="pj-meta">
                <div>Retrait<b>{{ $panierDuJour->date->translatedFormat('l d F') }}</b></div>
                @if($panierDuJour->reservation_deadline)
                    <div>Avant<b>{{ \Carbon\Carbon::parse($panierDuJour->reservation_deadline)->format('H\hi') }}</b></div>
                @endif
            </div>
            <div class="pj-foot">
                <span class="pj-price">{{ number_format($panierDuJour->price, 0) }}€</span>
                <a href="{{ route('panier.show') }}" class="btn-primary" style="background:var(--wheat);color:var(--ink)">Réserver mon panier</a>
                <span class="pj-stock">Plus que <b>{{ $panierDuJour->remainingStock() }} paniers</b> disponibles</span>
            </div>
        </div>
    </div>
</section>
@endif

{{-- PRODUITS DE SAISON --}}
<section class="block" id="produits">
    <div class="sec-head">
        <div><span class="kicker">Frais cette semaine</span><h2>Produits de saison</h2></div>
        <a href="{{ route('produits.index') }}">Voir tous les produits →</a>
    </div>
    <div class="grid-prod">
        @forelse($produitsSaison as $produit)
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
            <p>Les produits arrivent bientôt !</p>
        @endforelse
    </div>
</section>

{{-- HORAIRES / ADRESSE --}}
<section class="infos" id="infos">
    <div class="wrap">
        <div>
            <h3>Horaires</h3>
            <ul class="hours">
                <li class="closed"><span>Lundi</span><span>Fermé</span></li>
                <li><span>Mardi – Vendredi</span><span>8h – 19h</span></li>
                <li><span>Samedi</span><span>8h – 19h</span></li>
                <li><span>Dimanche</span><span>8h – 12h30</span></li>
            </ul>
        </div>
        <div>
            <h3>Nous trouver</h3>
            <address>
                <strong>Aux 4 Saisons</strong><br>
                6 rue Salvador Allende<br>
                08200 Sedan, Ardennes<br><br>
                📞 07 69 95 45 94
            </address>
        </div>
        <div>
            <h3>Accès</h3>
            <p style="opacity:.85;font-size:.9rem">Parking à proximité. Accessible à pied depuis le centre de Sedan.</p>
            <div class="map-ph">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2580.7922066440265!2d4.939059775885473!3d49.695885771457995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47ea6f3ef95559a1%3A0xa761816158d43f36!2sAux%204%20saisons!5e0!3m2!1sfr!2sfr!4v1779659275177!5m2!1sfr!2sfr"
        width="100%"
        height="170"
        style="border:0;border-radius:14px"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
        </div>
    </div>
</section>

@endsection