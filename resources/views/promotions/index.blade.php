@extends('layouts.app')

@section('title', 'Promotions de la semaine — Aux 4 Saisons')

@section('content')

<section class="block">
    <div class="sec-head" style="justify-content:center;text-align:center">
        <div>
            <span class="kicker">Bons plans</span>
            <h2>Promotions de la semaine</h2>
        </div>
    </div>

    <div class="grid-prod">
        @forelse($promotions as $promo)
            <article class="prod promo-card">
                <div class="ph">
                    @if($promo->discountPercent())
                        <span class="promo-badge">-{{ $promo->discountPercent() }}%</span>
                    @endif
                    @if($promo->image)
                        <img src="{{ asset('storage/' . $promo->image) }}" alt="{{ $promo->title }}">
                    @elseif($promo->product && $promo->product->image)
                        <img src="{{ asset('storage/' . $promo->product->image) }}" alt="{{ $promo->title }}">
                    @else
                        <div class="photo-ph">[ Photo ]</div>
                    @endif
                </div>
                <div class="body">
                    <h3>{{ $promo->title }}</h3>
                    @if($promo->description)
                        <p class="origin">{{ $promo->description }}</p>
                    @endif
                    <div class="promo-prices">
                        @if($promo->price)
                            <span class="price">{{ number_format($promo->price, 2, ',', ' ') }}€</span>
                        @endif
                        @if($promo->old_price)
                            <span class="old-price">{{ number_format($promo->old_price, 2, ',', ' ') }}€</span>
                        @endif
                    </div>
                    <span class="promo-dispo">✅ Disponible</span>
                </div>
            </article>
        @empty
            <p style="grid-column:1/-1;text-align:center;color:#6b6453;padding:2rem">
                Aucune promotion en cours pour le moment. Revenez bientôt ! 🍒
            </p>
        @endforelse
    </div>
</section>

@endsection