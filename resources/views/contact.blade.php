@extends('layouts.app')

@section('title', 'Contact — Aux 4 Saisons')

@section('content')

<section class="block">
    <div class="sec-head" style="justify-content:center;text-align:center">
        <div>
            <span class="kicker">Une question ?</span>
            <h2>Contactez-nous</h2>
        </div>
    </div>

    <div class="contact-wrap">
        {{-- Colonne infos --}}
        <div class="contact-infos">
            <h3>Aux 4 Saisons</h3>
            <p>📍 6 rue Salvador Allende<br>08200 Sedan, Ardennes</p>
            <p>📞 07 69 95 45 94</p>
            <p>✉️ aux4saisons08@gmail.com</p>

            <h4 style="margin-top:1.5rem">Horaires</h4>
            <ul class="hours-contact">
                <li><span>Lundi</span><span>14h – 19h</span></li>
                <li><span>Mardi – Samedi</span><span>8h – 12h/ 14h – 19h</span></li>
                <li><span>Dimanche</span><span>9h – 14h</span></li>
            </ul>
            <div style="margin-top:1.2rem">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2580.7922066440265!2d4.939059775885473!3d49.695885771457995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47ea6f3ef95559a1%3A0xa761816158d43f36!2sAux%204%20saisons!5e0!3m2!1sfr!2sfr!4v1779659275177!5m2!1sfr!2sfr"
        width="100%"
        height="200"
        style="border:0;border-radius:10px"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
        </div>

        {{-- Colonne formulaire --}}
        <div class="contact-form">
            @if(session('success'))
                <div class="alert-success">✅ {{ session('success') }}</div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
                    @error('nom') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="sujet">Sujet</label>
                    <input type="text" id="sujet" name="sujet" value="{{ old('sujet') }}">
                    @error('sujet') <span class="error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message') <span class="error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn-primary" style="width:100%">Envoyer le message</button>
            </form>
        </div>
    </div>
</section>

@endsection