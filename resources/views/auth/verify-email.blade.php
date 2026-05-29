<x-guest-layout>
    <h2>Vérification de votre email</h2>
    <p class="intro">
        Merci pour votre inscription ! Avant de commencer, pourriez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ? Si vous n'avez rien reçu, nous pouvons vous renvoyer un email.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div style="background:#f6f0e4;color:var(--olive-deep);padding:.8rem 1rem;border-radius:10px;margin-bottom:1rem;font-size:.9rem">
            Un nouveau lien de vérification a été envoyé à l'adresse email que vous avez indiquée lors de votre inscription.
        </div>
    @endif

    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-top:1.5rem;flex-wrap:wrap">
        <form method="POST" action="{{ route('verification.send') }}" style="display:inline">
            @csrf
            <button type="submit">Renvoyer l'email de vérification</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;margin:0">
            @csrf
            <button type="submit" class="auth-link" style="background:none;border:none;cursor:pointer;font:inherit">
                Se déconnecter
            </button>
        </form>
    </div>
</x-guest-layout>
