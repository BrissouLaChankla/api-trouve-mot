<!DOCTYPE html>
<html lang="fr">
<head>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4X9B9HDC4D"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-4X9B9HDC4D');
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#ffffff">
    <meta name="google-adsense-account" content="ca-pub-4245635349326760">

    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">

    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Trouve-mot">
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title')))">
    <meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('description')))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="{{ asset('android-chrome-512x512.png') }}">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('og_title', trim($__env->yieldContent('title')))">
    <meta name="twitter:description" content="@yield('og_description', trim($__env->yieldContent('description')))">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Secular+One&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">

    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/app.js'])

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4245635349326760" crossorigin="anonymous"></script>

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Trouve-mot',
            'url' => url('/'),
            'inLanguage' => 'fr-FR',
            'description' => 'Outils gratuits et API pour générer des mots français selon une lettre, une longueur ou une catégorie.',
            'publisher' => [
                '@type' => 'Person',
                'name' => 'Brice Eliasse',
                'url' => 'https://brice-eliasse.com',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('structured-data')
</head>
<body class="antialiased content-page">
    <div id="backdrop" class="d-none"></div>
    @include('sidebar')

    <div id="app">
        <header class="border-bottom py-2 position-sticky bg-white top-0 left-0 w-100 align-items-center justify-content-between px-3 content-mobile-header">
            <a href="{{ url('/') }}" class="d-flex align-items-center link-dark text-decoration-none">
                <img src="{{ asset('img/logo.webp') }}" width="50" height="50" class="logo me-2" alt="Logo Trouve-mot">
                <span class="h6 text-muted m-0 fs-5 fw-semibold">Trouve-mot</span>
            </a>

            <div id="burger" aria-label="Ouvrir le menu" role="button" tabindex="0">
                <span></span><span></span><span></span>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        @include('partials.content-footer')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
