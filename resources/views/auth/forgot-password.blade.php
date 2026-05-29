<x-guest-layout>
    <h2>Mot de passe oublié</h2>
    <p class="intro">
        Pas de panique. Indiquez-nous votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
    </p>

    @if (session('status'))
        <div style="background:#f6f0e4;color:var(--olive-deep);padding:.8rem 1rem;border-radius:10px;margin-bottom:1rem;font-size:.9rem">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="field">
            <label for="email">Adresse email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-top:1rem">
            <a class="auth-link" href="{{ route('login') }}">Retour à la connexion</a>
            <button type="submit">Envoyer le lien</button>
        </div>
    </form>
</x-guest-layout>
