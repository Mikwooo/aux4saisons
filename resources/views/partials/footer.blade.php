<footer>
    <div class="foot-grid">
        <div>
            <h4>Aux 4 Saisons</h4>
            <p>Votre primeur de quartier à Sedan. Fruits et légumes frais, de saison, choisis chaque matin par notre équipe.</p>
        </div>
        <div>
            <h4>Le magasin</h4>
            <ul>
                <li><a href="{{ route('produits.index') }}">Nos produits</a></li>
                <li><a href="{{ route('panier.show') }}">Panier du jour</a></li>
                <li><a href="{{ route('qui-sommes-nous') }}">Qui sommes-nous</a></li>
                <li><a href="{{ route('contact.show') }}">Contact</a></li>
            </ul>
        </div>
        <div>
            <h4>Infos</h4>
            <ul>
                <li><a href="{{ route('mentions-legales') }}">Mentions légales</a></li>
                <li><a href="{{ route('politique-confidentialite') }}">Politique de confidentialité</a></li>
                <li><a href="{{ route('conditions-reservation') }}">Conditions de réservation</a></li>
            </ul>
        </div>
    </div>
    <div class="foot-bottom">© {{ date('Y') }} Aux 4 Saisons — Primeur à Sedan. Tous droits réservés.</div>
</footer>