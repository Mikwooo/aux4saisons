<x-mon-compte-layout>
    <x-slot name="header">
        Mon profil
    </x-slot>

    <div class="auth-section">
        <h3>Informations personnelles</h3>
        <p style="color:#6b6453;font-size:.9rem;margin-bottom:1.5rem">Mettez à jour votre nom et votre adresse email.</p>
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="auth-section">
        <h3>Mot de passe</h3>
        <p style="color:#6b6453;font-size:.9rem;margin-bottom:1.5rem">Choisissez un mot de passe long et difficile à deviner.</p>
        @include('profile.partials.update-password-form')
    </div>

    <div class="auth-section">
        <h3 style="color:var(--terracotta)">Supprimer le compte</h3>
        <p style="color:#6b6453;font-size:.9rem;margin-bottom:1.5rem">
            Une fois votre compte supprimé, toutes vos données seront définitivement perdues. Téléchargez ce que vous souhaitez conserver avant de supprimer.
        </p>
        @include('profile.partials.delete-user-form')
    </div>
</x-mon-compte-layout>
