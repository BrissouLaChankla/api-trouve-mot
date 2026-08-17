@extends('layouts.content')

@section('title', 'Outils et guides autour des mots français | Trouve-mot')
@section('description', 'Générez des mots français, filtrez-les par lettre ou longueur, trouvez des idées de jeux et apprenez à utiliser gratuitement l’API Trouve-mot.')
@section('canonical', route('content.index'))

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Outils et guides Trouve-mot',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Générateur de mots aléatoires', 'url' => route('content.random')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Mots commençant par une lettre', 'url' => route('content.letter')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Mots par longueur', 'url' => route('content.length')],
        ['@type' => 'ListItem', 'position' => 4, 'name' => 'Idées de jeux de mots', 'url' => route('content.games')],
        ['@type' => 'ListItem', 'position' => 5, 'name' => 'Guide de l’API', 'url' => route('content.api-guide')],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<section class="content-hero border-bottom">
    <div class="container-fluid">
        <nav aria-label="Fil d’Ariane" class="content-breadcrumb mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Outils &amp; guides</li>
            </ol>
        </nav>
        <p class="text-muted fw-semibold mb-2">RESSOURCES GRATUITES</p>
        <h1 class="display-5 mb-3">Outils et guides autour des mots français</h1>
        <p class="lead text-muted mb-0">Une sélection de générateurs directement utilisables, de méthodes de jeu et d’exemples de code pour trouver le bon mot sans perdre de temps.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-md-6 col-xl-4">
                <article class="resource-card bg-white p-4">
                    <span class="resource-kicker">Outil</span>
                    <h2 class="h4 mt-2">Générateur aléatoire</h2>
                    <p class="text-muted">Obtenez de 1 à 10 mots français avec leur catégorie. Pratique pour un tirage, une consigne créative ou un prototype.</p>
                    <a href="{{ route('content.random') }}" class="stretched-link">Générer des mots</a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4">
                <article class="resource-card bg-white p-4">
                    <span class="resource-kicker">Outil</span>
                    <h2 class="h4 mt-2">Mots par lettre</h2>
                    <p class="text-muted">Choisissez une initiale et créez une liste de mots pour le Petit Bac, un atelier d’écriture ou un exercice de vocabulaire.</p>
                    <a href="{{ route('content.letter') }}" class="stretched-link">Choisir une lettre</a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4">
                <article class="resource-card bg-white p-4">
                    <span class="resource-kicker">Outil</span>
                    <h2 class="h4 mt-2">Mots par longueur</h2>
                    <p class="text-muted">Recherchez des mots d’une longueur exacte, minimale ou maximale et adaptez la difficulté à votre activité.</p>
                    <a href="{{ route('content.length') }}" class="stretched-link">Filtrer par longueur</a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4">
                <article class="resource-card bg-white p-4">
                    <span class="resource-kicker">Guide pratique</span>
                    <h2 class="h4 mt-2">Idées de jeux de mots</h2>
                    <p class="text-muted">Des règles simples pour transformer un tirage de mots en partie de dessin, mime, devinettes ou création d’histoires.</p>
                    <a href="{{ route('content.games') }}" class="stretched-link">Découvrir les jeux</a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4">
                <article class="resource-card bg-white p-4">
                    <span class="resource-kicker">Guide technique</span>
                    <h2 class="h4 mt-2">Utiliser l’API Trouve-mot</h2>
                    <p class="text-muted">Comprenez les endpoints et intégrez un générateur dans un site ou un script avec des exemples JavaScript, PHP et Python.</p>
                    <a href="{{ route('content.api-guide') }}" class="stretched-link">Lire le guide API</a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4">
                <article class="resource-card bg-white p-4">
                    <span class="resource-kicker">Documentation</span>
                    <h2 class="h4 mt-2">Référence des endpoints</h2>
                    <p class="text-muted">Consultez sur la page d’accueil toutes les routes disponibles, leurs paramètres, des exemples de réponses et les catégories.</p>
                    <a href="{{ url('/') }}#random" class="stretched-link">Voir la documentation</a>
                </article>
            </div>
        </div>

        @include('partials.adsense')

        <div class="editorial-content">
            <h2>Quel outil choisir&nbsp;?</h2>
            <p>Pour provoquer une idée inattendue, le <a href="{{ route('content.random') }}">générateur aléatoire</a> est le meilleur point de départ. Si votre activité impose une contrainte — une initiale au Petit Bac, par exemple — utilisez plutôt la recherche de <a href="{{ route('content.letter') }}">mots commençant par une lettre</a>. Le filtre de <a href="{{ route('content.length') }}">mots par longueur</a> convient aux grilles, aux exercices progressifs et aux interfaces où l’espace est limité.</p>
            <p>Ces outils s’appuient sur la même base de mots français que l’API. Chaque résultat indique aussi une catégorie : cette information aide à vérifier rapidement si le mot convient au contexte et permet d’imaginer des variantes de jeu.</p>

            <h2>Des ressources pensées pour plusieurs usages</h2>
            <p>Trouve-mot peut servir à préparer une activité en classe, débloquer une séance d’écriture, alimenter un jeu entre amis ou tester une application. Les générateurs répondent au besoin immédiat ; les guides expliquent ensuite comment construire une activité équilibrée ou intégrer les données dans un projet.</p>
            <p>Tout est accessible sans compte. Les pages sont reliées entre elles afin de pouvoir passer d’une idée à sa mise en pratique : choisir une règle, générer une liste adaptée, puis conserver l’URL de l’API si vous souhaitez automatiser le tirage.</p>
        </div>
    </div>
</section>
@endsection
