<x-guest-layout>
    <h2>Créer un compte</h2>
    <p class="intro">Rejoignez Aux 4 Saisons pour suivre vos réservations et profiter d'offres exclusives.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label for="name">Nom complet</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="email">Adresse email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            @error('password_confirmation') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-top:1.5rem">
            <a class="auth-link" href="{{ route('login') }}">Déjà inscrit ?</a>
            <button type="submit">Créer mon compte</button>
        </div>
    </form>
</x-guest-layout>
