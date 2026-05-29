<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aux 4 Saisons — Primeur à Sedan')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,900&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @stack('styles')
</head>
<body>
    @include('partials.nav')

    @if(session('success') || session('error'))
        <div id="toast-notification" class="toast {{ session('success') ? 'toast-success' : 'toast-error' }}">
            <span class="toast-icon">{{ session('success') ? '✓' : '⚠' }}</span>
            <span class="toast-message">{{ session('success') ?? session('error') }}</span>
            <button type="button" class="toast-close" onclick="document.getElementById('toast-notification').remove()">×</button>
        </div>
        <script>
            setTimeout(function(){
                var t = document.getElementById('toast-notification');
                if (!t) return;
                t.classList.add('toast-out');
                setTimeout(function(){ if (t) t.remove(); }, 400);
            }, 6000);
        </script>
    @endif

    <main>
        @yield('content')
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
