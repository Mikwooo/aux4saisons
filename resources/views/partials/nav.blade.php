<div class="ticker"><span>🌱 Arrivage du jour : premières fraises de Sedan &nbsp;•&nbsp; Panier du jour à 25€ — réservez avant 16h &nbsp;•&nbsp; Click &amp; Collect ouvert &nbsp;•&nbsp; Ouvert du lundi au dimanche matin 🍅</span></div>
<nav>
    <a href="{{ route('accueil') }}" class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Aux 4 Saisons" style="height:42px;width:auto">
        Aux 4 Saisons
    </a>
    <ul class="nav-links">
        <li><a href="{{ route('promotions.index') }}">Promotions</a></li>
        <li><a href="{{ route('panier.show') }}">Panier du jour</a></li>
        <li><a href="{{ route('produits.index') }}">Produits</a></li>
        <li><a href="{{ route('contact.show') }}">Contact</a></li>
        <li><a href="{{ route('accueil') }}#infos">Horaires &amp; accès</a></li>
    </ul>

    @guest
        <a href="{{ route('login') }}" class="nav-cta">Connexion</a>
    @endguest

    @auth
        <div class="account-menu">
            <button type="button" class="nav-cta account-toggle" onclick="this.nextElementSibling.classList.toggle('open')">
                {{ auth()->user()->name }} ▾
            </button>
            <div class="account-dropdown">
                <a href="{{ route('dashboard') }}">Tableau de bord</a>
                <a href="{{ route('profile.edit') }}">Mon profil</a>
                @if(auth()->user()->role === 'admin')
                    <a href="/admin">Back-office</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Déconnexion</button>
                </form>
            </div>
        </div>
    @endauth

    <button class="burger"><span></span><span></span><span></span></button>
</nav>
