<x-guest-layout>
    <h2>Connexion</h2>
    <p class="intro">Heureux de vous revoir ! Connectez-vous pour gérer vos réservations.</p>

    @if (session('status'))
        <div style="background:#f6f0e4;color:var(--olive-deep);padding:.8rem 1rem;border-radius:10px;margin-bottom:1rem;font-size:.9rem">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">Adresse email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="checkbox-row">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me" style="margin:0;font-weight:400;color:#6b6453">Se souvenir de moi</label>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-top:1rem">
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
            @endif
            <button type="submit">Se connecter</button>
        </div>

        <div class="auth-footer">
            Pas encore de compte ? <a class="auth-link" href="{{ route('register') }}">Créer un compte</a>
        </div>
    </form>
</x-guest-layout>
