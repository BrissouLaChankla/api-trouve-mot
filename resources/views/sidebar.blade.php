@php
    $contentSectionOpen = request()->routeIs('content.*');
@endphp

<aside class="d-flex flex-column top-0 left-0 flex-shrink-0 p-3 vh-100 position-fixed sidebar site-sidebar overflow-y-auto" style="width: 280px;" aria-label="Navigation principale">
    <a href="{{ url('/') }}" class="sidebar-brand text-decoration-none">
        <span class="sidebar-brand-logo">
            <img src="{{ asset('img/logo.webp') }}" width="46" height="46" class="logo" alt="Logo Trouve-mot">
        </span>
        <span class="sidebar-brand-copy">
            <strong>Trouve-mot</strong>
            <small>API de mots français</small>
        </span>
    </a>

    <nav aria-label="Sommaire et ressources" class="mt-3">
        <ul class="list-unstyled ps-0 sidebar-nav">
            <li class="sidebar-nav-group">
                <button class="sidebar-section-toggle" data-bs-toggle="collapse" data-bs-target="#mots-collapse" aria-expanded="{{ $contentSectionOpen ? 'false' : 'true' }}">
                    Documentation
                </button>
                <div class="collapse {{ $contentSectionOpen ? '' : 'show' }}" id="mots-collapse">
                    <ul class="list-unstyled sidebar-subnav">
                        <li><a href="{{ url('/') }}#random" class="sidebar-link">Mots aléatoires</a></li>
                        <li><a href="{{ url('/') }}#startwith" class="sidebar-link">Par première lettre</a></li>
                        <li><a href="{{ url('/') }}#belongsto" class="sidebar-link">Par catégorie</a></li>
                        <li><a href="{{ url('/') }}#size" class="sidebar-link">Par longueur</a></li>
                        <li><a href="{{ url('/') }}#daily" class="sidebar-link">Jour, semaine et mois</a></li>
                    </ul>
                </div>
            </li>

            <li class="sidebar-nav-group">
                <button class="sidebar-section-toggle" data-bs-toggle="collapse" data-bs-target="#ressources-collapse" aria-expanded="{{ $contentSectionOpen ? 'true' : 'false' }}">
                    Outils &amp; guides
                </button>
                <div class="collapse {{ $contentSectionOpen ? 'show' : '' }}" id="ressources-collapse">
                    <ul class="list-unstyled sidebar-subnav">
                        <li><a href="{{ route('content.index') }}" class="sidebar-link {{ request()->routeIs('content.index') ? 'is-active' : '' }}" @if(request()->routeIs('content.index')) aria-current="page" @endif>Toutes les ressources</a></li>
                        <li><a href="{{ route('content.random') }}" class="sidebar-link {{ request()->routeIs('content.random') ? 'is-active' : '' }}" @if(request()->routeIs('content.random')) aria-current="page" @endif>Générateur aléatoire</a></li>
                        <li><a href="{{ route('content.letter') }}" class="sidebar-link {{ request()->routeIs('content.letter') ? 'is-active' : '' }}" @if(request()->routeIs('content.letter')) aria-current="page" @endif>Mots par lettre</a></li>
                        <li><a href="{{ route('content.length') }}" class="sidebar-link {{ request()->routeIs('content.length') ? 'is-active' : '' }}" @if(request()->routeIs('content.length')) aria-current="page" @endif>Mots par longueur</a></li>
                        <li><a href="{{ route('content.games') }}" class="sidebar-link {{ request()->routeIs('content.games') ? 'is-active' : '' }}" @if(request()->routeIs('content.games')) aria-current="page" @endif>Idées de jeux</a></li>
                        <li><a href="{{ route('content.api-guide') }}" class="sidebar-link {{ request()->routeIs('content.api-guide') ? 'is-active' : '' }}" @if(request()->routeIs('content.api-guide')) aria-current="page" @endif>Guide de l’API</a></li>
                    </ul>
                </div>
            </li>

            <li class="sidebar-nav-group">
                <a href="{{ route('blog.index') }}" class="sidebar-direct-link {{ request()->routeIs('blog.*') ? 'is-active' : '' }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif>
                    Blog
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-ad mt-2" aria-label="Publicité">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-4245635349326760"
             data-ad-slot="3984419990"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
    </div>

    <div class="mt-auto pt-3 sidebar-bottom">
        <script type="text/javascript" src="https://cdnjs.buymeacoffee.com/1.0.0/button.prod.min.js" data-name="bmc-button" data-slug="brissou" data-color="#356DF3" data-emoji="" data-font="Lato" data-text="Soutenir le projet" data-outline-color="#000000" data-font-color="#ffffff" data-coffee-color="#FFDD00"></script>
        <div class="sidebar-legal text-center small mt-3">
            <a href="{{ route('content.about') }}">À propos</a>
            <span aria-hidden="true">·</span>
            <a href="{{ route('content.privacy') }}">Confidentialité</a>
        </div>
    </div>
</aside>

<script>
    (adsbygoogle = window.adsbygoogle || []).push({});
</script>
