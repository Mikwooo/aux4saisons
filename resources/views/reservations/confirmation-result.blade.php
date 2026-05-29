@extends('layouts.app')

@section('title', $success ? 'Réservation confirmée' : 'Lien invalide')

@section('content')
<section style="max-width:720px;margin:4rem auto;padding:0 1.5rem">
    <div style="background:#fff;border-radius:18px;padding:3rem 2rem;text-align:center;box-shadow:0 8px 30px rgba(0,0,0,.08)">

        @if($success)
            <div style="font-size:4rem;margin-bottom:1rem">✅</div>
            <h1 style="font-family:'Fraunces',serif;color:var(--olive-deep);font-size:2rem;margin-bottom:1rem">
                @if(!empty($alreadyConfirmed))
                    Déjà confirmée
                @else
                    Réservation confirmée !
                @endif
            </h1>
            <p style="color:#6b6453;font-size:1.05rem;margin-bottom:2rem;line-height:1.6">
                {{ $message }}
            </p>

            @if(!empty($reservation))
                <div style="background:#f6f0e4;border-radius:12px;padding:1.5rem;margin:2rem 0;text-align:left">
                    <h3 style="font-family:'Fraunces',serif;color:var(--olive-deep);font-size:1.2rem;margin-bottom:1rem;border-bottom:2px solid #ece2cd;padding-bottom:.5rem">
                        Récapitulatif
                    </h3>
                    <p style="margin:.4rem 0;color:#6b6453"><strong style="color:var(--olive-deep)">Date de retrait :</strong> {{ \Carbon\Carbon::parse($reservation->pickup_date)->locale('fr')->translatedFormat('l j F Y') }}</p>
                    <p style="margin:.4rem 0;color:#6b6453"><strong style="color:var(--olive-deep)">Créneau :</strong> {{ $reservation->pickup_slot }}</p>
                    <p style="margin:.4rem 0;color:#6b6453"><strong style="color:var(--olive-deep)">Quantité :</strong> {{ $reservation->quantity }} panier(s)</p>
                </div>
            @endif

        @else
            <div style="font-size:4rem;margin-bottom:1rem">⚠️</div>
            <h1 style="font-family:'Fraunces',serif;color:var(--terracotta);font-size:2rem;margin-bottom:1rem">
                Lien invalide
            </h1>
            <p style="color:#6b6453;font-size:1.05rem;margin-bottom:2rem;line-height:1.6">
                {{ $message }}
            </p>
        @endif

        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:2rem">
            <a href="{{ route('accueil') }}" class="btn-primary">Retour à l'accueil</a>
            <a href="{{ route('contact.show') }}" class="btn-ghost">Nous contacter</a>
        </div>

    </div>
</section>
@endsection
