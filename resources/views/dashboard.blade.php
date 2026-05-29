<x-mon-compte-layout>
    <x-slot name="header">
        Bienvenue, {{ Auth::user()->name }}
    </x-slot>

    <div class="auth-section">
        <h3>Votre espace personnel</h3>
        <p style="color:#6b6453;margin-bottom:1.5rem">
            Vous êtes connecté à votre compte Aux 4 Saisons. Depuis cet espace, vous pouvez gérer vos informations personnelles et bientôt retrouver l'historique de vos réservations.
        </p>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;margin-top:2rem">
            <a href="{{ route('profile.edit') }}" class="btn-auth" style="text-align:center">Modifier mon profil</a>
            <a href="{{ route('panier.show') }}" class="btn-ghost-auth" style="text-align:center">Réserver un panier</a>
            <a href="{{ route('produits.index') }}" class="btn-ghost-auth" style="text-align:center">Voir les produits</a>
        </div>

        @if(auth()->user()->role === 'admin')
            <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--cream-deep)">
                <p style="color:#6b6453;font-size:.9rem;margin-bottom:.8rem">Accès administrateur</p>
                <a href="/admin" class="btn-auth" style="background:var(--terracotta)">Accéder au back-office</a>
            </div>
        @endif
    </div>
</x-mon-compte-layout>
