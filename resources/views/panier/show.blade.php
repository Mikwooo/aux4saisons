@extends('layouts.app')

@section('title', 'Panier du jour — Aux 4 Saisons')

@section('content')

<section class="block">

    @if($panierDuJour)
        {{-- Le panier du jour --}}
        <div class="pj-card" style="margin-bottom:3rem">
            <div class="pj-photo">
                @if($panierDuJour->image)
                    <img src="{{ asset('storage/' . $panierDuJour->image) }}" alt="{{ $panierDuJour->title }}">
                @else
                    <div class="photo-ph">[ Photo du panier ]</div>
                @endif
            </div>
            <div class="pj-body">
                <span class="pj-badge">⭐ Le panier du jour</span>
                <h2>{{ $panierDuJour->title }}</h2>
                @if($panierDuJour->description)
                    <p style="opacity:.85;margin-bottom:1rem">{{ $panierDuJour->description }}</p>
                @endif
                @if($panierDuJour->composition)
                    <div class="pj-compo">{{ $panierDuJour->composition }}</div>
                @endif
                <div class="pj-meta">
                    <div>Date de retrait<b>{{ $panierDuJour->date->translatedFormat('l d F Y') }}</b></div>
                </div>
                <div class="pj-foot">
                    <span class="pj-price">{{ number_format($panierDuJour->price, 0) }}€</span>
                    <span class="pj-stock">Plus que <b>{{ $panierDuJour->remainingStock() }} paniers</b> disponibles</span>
                </div>
            </div>
        </div>

        {{-- Message de confirmation après réservation --}}
        @if(session('success'))
            <div class="alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- Le formulaire de réservation --}}
        @if($panierDuJour->remainingStock() > 0)
            <div class="form-resa">
                <h3>Réserver mon panier</h3>
                <p class="form-intro">Remplissez le formulaire ci-dessous. Pas besoin de compte !</p>

                <form action="{{ route('reservation.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="daily_basket_id" value="{{ $panierDuJour->id }}">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
                            @error('prenom') <span class="error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
                            @error('nom') <span class="error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="telephone">Téléphone *</label>
                            <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" required>
                            @error('telephone') <span class="error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email') <span class="error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="quantity">Nombre de paniers *</label>
                            <input type="number" id="quantity" name="quantity" min="1" max="{{ min(2, $panierDuJour->remainingStock()) }}" value="{{ old('quantity', 1) }}" required>
                            @error('quantity') <span class="error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="pickup_slot">Créneau de retrait *</label>
                            <select id="pickup_slot" name="pickup_slot" required>
                                <option value="">Choisir...</option>
                                <option value="9h - 12h" @selected(old('pickup_slot')=='9h - 12h')>9h - 12h</option>
                                <option value="12h - 14h" @selected(old('pickup_slot')=='12h - 14h')>12h - 14h</option>
                                <option value="16h - 19h" @selected(old('pickup_slot')=='16h - 19h')>16h - 19h</option>
                            </select>
                            @error('pickup_slot') <span class="error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Message (optionnel)</label>
                        <textarea id="message" name="message" rows="3">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary">Confirmer ma réservation</button>
                </form>
            </div>
        @else
            <div class="alert-warning">
                😔 Désolé, tous les paniers du jour sont réservés. Revenez demain !
            </div>
        @endif

    @else
        {{-- Aucun panier actif --}}
        <div class="sec-head"><h2>Panier du jour</h2></div>
        <p>Il n'y a pas de panier du jour disponible pour le moment. Revenez bientôt !</p>
    @endif

</section>

@endsection