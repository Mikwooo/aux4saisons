<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Aux 4 Saisons' }} — Mon compte</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,900&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body>
    @include('partials.nav')
    <main class="auth-wrap">
        @isset($header)
            <div class="auth-header">{{ $header }}</div>
        @endisset
        <div class="auth-card auth-card-wide">
            {{ $slot }}
        </div>
    </main>
    @include('partials.footer')
    <script>
    document.addEventListener('click', function(e) {
        document.querySelectorAll('.account-dropdown.open').forEach(function(dropdown) {
            if (!dropdown.parentElement.contains(e.target)) dropdown.classList.remove('open');
        });
    });
    </script>
</body>
</html>
