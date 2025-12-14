<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Študijný portál')</title>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public-lessons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark-theme.css') }}">
    @stack('styles')
    <script src="{{ asset('js/theme-toggle.js') }}"></script>
</head>
<body>
    @include('components.header')

    <!-- Hlavný obsah -->
    <main class="site-main">
        @yield('content')
    </main>

    <!-- Footer (voliteľné) -->
    <footer class="site-footer">
        <div class="footer-container">
            <p class="footer-text">© {{ date('Y') }} Študijný portál. Všetky práva vyhradené.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
