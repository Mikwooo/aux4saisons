<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="field">
        <label for="update_password_current_password">Mot de passe actuel</label>
        <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password">
        @error('current_password', 'updatePassword') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="update_password_password">Nouveau mot de passe</label>
        <input id="update_password_password" name="password" type="password" autocomplete="new-password">
        @error('password', 'updatePassword') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="update_password_password_confirmation">Confirmer le nouveau mot de passe</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
        @error('password_confirmation', 'updatePassword') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div style="display:flex;align-items:center;gap:1rem;margin-top:1rem">
        <button type="submit">Modifier le mot de passe</button>
        @if (session('status') === 'password-updated')
            <span style="color:var(--olive);font-size:.9rem">Mot de passe mis à jour.</span>
        @endif
    </div>
</form>
