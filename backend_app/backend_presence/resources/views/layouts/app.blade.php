<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PresenceApp - Gestion de présence')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    @stack('styles')
    
    @yield('custom-styles')
</head>
<body>
    @yield('content')
    
    <!-- Scripts -->
    <script>
        // Configuration globale
        window.appConfig = {
            csrf: '{{ csrf_token() }}',
            locale: '{{ app()->getLocale() }}',
            apiUrl: '{{ config('app.url') }}/api'
        };
    </script>
    
    @stack('scripts')
    
    @yield('custom-scripts')
</body>
</html>
