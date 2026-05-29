<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="field">
        <label for="name">Nom complet</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="email">Adresse email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p style="margin-top:.6rem;font-size:.85rem;color:#6b6453">
                Votre adresse email n'est pas vérifiée.
                <button form="send-verification" type="submit" class="auth-link" style="background:none;border:none;padding:0;cursor:pointer">
                    Cliquez ici pour renvoyer l'email de vérification.
                </button>
            </p>

            @if (session('status') === 'verification-link-sent')
                <p style="margin-top:.5rem;font-size:.85rem;color:var(--olive)">
                    Un nouveau lien de vérification a été envoyé à votre adresse email.
                </p>
            @endif
        @endif
    </div>

    <div style="display:flex;align-items:center;gap:1rem;margin-top:1rem">
        <button type="submit">Enregistrer</button>
        @if (session('status') === 'profile-updated')
            <span style="color:var(--olive);font-size:.9rem">Enregistré.</span>
        @endif
    </div>
</form>
