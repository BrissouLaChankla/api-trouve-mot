<aside class="d-flex flex-column shadow-sm top-0 left-0 flex-shrink-0 p-3 bg-white vh-100 position-fixed sidebar overflow-y-auto" style="width: 280px;" aria-label="Navigation principale">
    <a href="{{ url('/') }}" class="d-flex align-items-center pb-3 mb-3 link-dark text-decoration-none border-bottom">
        <img src="{{ asset('img/logo.webp') }}" width="50" height="50" class="logo me-2" alt="Logo Trouve-mot">
        <span class="h6 text-muted m-0 fs-5 fw-semibold">Trouve-mot</span>
    </a>

    <nav aria-label="Sommaire et ressources">
        <ul class="list-unstyled ps-0">
            <li class="mb-1">
                <button class="btn btn-toggle align-items-center rounded" data-bs-toggle="collapse" data-bs-target="#mots-collapse" aria-expanded="{{ request()->routeIs('content.*') ? 'false' : 'true' }}">
                    Mot
                </button>
                <div class="collapse {{ request()->routeIs('content.*') ? '' : 'show' }}" id="mots-collapse">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li><a href="{{ url('/') }}#random" class="link-dark rounded">Aléatoire</a></li>
                        <li><a href="{{ url('/') }}#startwith" class="link-dark rounded">Commençant par _</a></li>
                        <li><a href="{{ url('/') }}#belongsto" class="link-dark rounded">Appartenant à la catégorie _</a></li>
                        <li><a href="{{ url('/') }}#size" class="link-dark rounded">Selon sa longueur</a></li>
                        <li><a href="{{ url('/') }}#daily" class="link-dark rounded">Du jour / semaine / mois</a></li>
                    </ul>
                </div>
            </li>

            <li class="border-top my-3"></li>

            <li class="mb-1">
                <button class="btn btn-toggle align-items-center rounded" data-bs-toggle="collapse" data-bs-target="#ressources-collapse" aria-expanded="{{ request()->routeIs('content.*') ? 'true' : 'false' }}">
                    Outils &amp; guides
                </button>
                <div class="collapse {{ request()->routeIs('content.*') ? 'show' : '' }}" id="ressources-collapse">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li><a href="{{ route('content.index') }}" class="link-dark rounded">Toutes les ressources</a></li>
                        <li><a href="{{ route('content.random') }}" class="link-dark rounded">Générateur aléatoire</a></li>
                        <li><a href="{{ route('content.letter') }}" class="link-dark rounded">Mots par lettre</a></li>
                        <li><a href="{{ route('content.length') }}" class="link-dark rounded">Mots par longueur</a></li>
                        <li><a href="{{ route('content.games') }}" class="link-dark rounded">Idées de jeux</a></li>
                        <li><a href="{{ route('content.api-guide') }}" class="link-dark rounded">Guide de l’API</a></li>
                    </ul>
                </div>
            </li>

            <li class="mb-1">
                <a href="{{ route('blog.index') }}" class="btn btn-toggle align-items-center rounded w-100 text-start">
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

    <div class="mt-auto pt-3">
        <script type="text/javascript" src="https://cdnjs.buymeacoffee.com/1.0.0/button.prod.min.js" data-name="bmc-button" data-slug="brissou" data-color="#5F7FFF" data-emoji="" data-font="Lato" data-text="Buy me a coffee" data-outline-color="#000000" data-font-color="#ffffff" data-coffee-color="#FFDD00"></script>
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
