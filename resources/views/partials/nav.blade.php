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
    <a href="#" class="nav-cta">Mon compte</a>
    <button class="burger"><span></span><span></span><span></span></button>
</nav>