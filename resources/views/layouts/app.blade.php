<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Atelier Nova</title>

    <meta name="description" content="Atelier Nova, studio de création digitale et de communication.">

    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
</head>
<body>

    <header class="header">
        <a href="{{ route('home') }}" class="logo">
            ATELIER<span>.</span>NOVA
        </a>

        <nav class="navigation">
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <a href="{{ route('contact') }}" class="header-button">
            Parlons de votre projet ↗
        </a>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div>
            <a href="{{ route('home') }}" class="logo footer-logo">
                ATELIER<span>.</span>NOVA
            </a>
            <p>Des idées fortes. Des expériences uniques.</p>
        </div>

        <div class="footer-right">
            <p>© 2026 Atelier Nova. Tous droits réservés.</p>
            <a href="{{ route('contact') }}">Nous contacter ↗</a>
        </div>
    </footer>

</body>
</html>