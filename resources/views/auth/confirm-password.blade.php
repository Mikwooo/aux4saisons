<x-guest-layout>
    <h2>Confirmer votre identité</h2>
    <p class="intro">
        Cette zone est sécurisée. Veuillez confirmer votre mot de passe avant de continuer.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" autofocus>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:1.5rem">
            <button type="submit">Confirmer</button>
        </div>
    </form>
</x-guest-layout>
