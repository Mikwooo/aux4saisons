@extends('layouts.app')

@section('title', 'Trop de requêtes')

@section('content')
<section style="max-width:680px;margin:4rem auto;padding:0 1.5rem">
    <div style="background:#fff;border-radius:18px;padding:3rem 2rem;text-align:center;box-shadow:0 8px 30px rgba(0,0,0,.08)">

        <div style="font-size:4rem;margin-bottom:1rem">⏱️</div>

        <h1 style="font-family:'Fraunces',serif;color:var(--olive-deep);font-size:2rem;margin-bottom:1rem">
            Doucement !
        </h1>

        <p style="color:#6b6453;font-size:1.05rem;margin-bottom:2rem;line-height:1.6">
            {{ $message ?? 'Vous envoyez trop de requêtes à notre site. Pour la sécurité de tous, merci de patienter quelques instants avant de réessayer.' }}
        </p>

        <p style="color:#999;font-size:.9rem;margin-bottom:2rem">
            Erreur 429 — Too Many Requests
        </p>

        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:2rem">
            <a href="{{ route('accueil') }}" class="btn-primary">Retour à l'accueil</a>
            <a href="javascript:history.back()" class="btn-ghost">Page précédente</a>
        </div>

    </div>
</section>
@endsection
