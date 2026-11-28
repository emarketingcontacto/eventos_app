<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Aquí se inyectará el SEO particular de cada página --}}
    @yield('seo')

    {{-- Goole Search Console --}}
        <meta name="google-site-verification" content="HD-dKydKK4OsLA0a2HRnwFG_eDk6Lur_jxPmDqI6lhM" />
    {{-- Goole Search Console end --}}

    {{-- Google Tag Manager --}}
        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PGQM766Z"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        </script>
    {{-- end Google Tag Manager --}}

    {{-- schema local  --}}
    @include('partials.schema-local')

    {{-- Scripts Globales --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    {{-- Estilos Globales --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap');
        body { font-family: 'Outfit', sans-serif; }
    </style>

    {{-- CSS extra --}}
    @stack('styles')
</head>
<body class="initialised bg-slate-50 text-slate-800">

    {{-- Navegación Dinámica --}}
    <x-navigation />

    <main>
        {{-- contenido de cada página --}}
        @yield('content')

         {{-- modal zonas --}}
            <x-modal-zonas></x-modal-zonas>
        {{-- modal zonas end --}}
    </main>

    {{-- Footer  --}}
    <x-footer />

    {{-- JS extra (como un mapa o validación) --}}
    @stack('scripts')
    {{-- modal control --}}
    <script src="{{asset('script/script.js')}}"></script>
</body>
</html>
