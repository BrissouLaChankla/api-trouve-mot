@extends('layouts.content')

@section('title', 'À propos de Trouve-mot : API et outils de mots français')
@section('description', 'Découvrez l’objectif de Trouve-mot, le fonctionnement de ses générateurs de mots français, ses limites et la personne qui maintient le projet.')
@section('canonical', route('content.about'))

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'AboutPage',
    'name' => 'À propos de Trouve-mot',
    'url' => route('content.about'),
    'inLanguage' => 'fr-FR',
    'mainEntity' => [
        '@type' => 'WebSite',
        'name' => 'Trouve-mot',
        'url' => url('/'),
        'creator' => ['@type' => 'Person', 'name' => 'Brice Eliasse', 'url' => 'https://brice-eliasse.com'],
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
                <li class="breadcrumb-item active" aria-current="page">À propos</li>
            </ol>
        </nav>
        <p class="content-eyebrow mb-3">Le projet</p>
        <h1 class="display-5 mb-3">À propos de Trouve-mot</h1>
        <p class="lead text-muted mb-0">Trouve-mot est un projet indépendant qui met à disposition une API et des outils simples pour tirer des mots français selon plusieurs critères.</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container-fluid">
        <div class="editorial-content">
            <h2>Pourquoi ce site existe</h2>
            <p>Un générateur de mots paraît simple jusqu’au moment où un projet a besoin de données variées, structurées et faciles à récupérer. Trouve-mot est né pour répondre à ce besoin sans imposer d’inscription : obtenir un mot au hasard, plusieurs résultats, une initiale, une longueur ou une catégorie avec une URL lisible.</p>
            <p>Le site s’adresse autant aux personnes qui veulent lancer un jeu en quelques secondes qu’aux développeurs qui souhaitent alimenter un prototype. Les <a href="{{ route('content.index') }}">outils et guides</a> rendent les usages courants accessibles sans code ; la page d’accueil conserve la référence technique de l’API.</p>

            <h2>Comment fonctionnent les résultats</h2>
            <p>Les mots sont enregistrés dans une base et associés à une catégorie. Lorsqu’une requête est effectuée, le service applique le filtre demandé puis sélectionne le nombre de résultats attendu. L’API renvoie un tableau JSON contenant le mot et sa catégorie ; les générateurs visuels transforment ces données en liste lisible.</p>
            <p>Le hasard sert à varier les tirages, pas à établir une fréquence linguistique. Un résultat n’indique donc ni qu’un mot est courant, ni qu’il convient à tous les âges, ni qu’il est accepté dans le règlement officiel d’un jeu particulier.</p>

            <h2>Ce que Trouve-mot peut — et ne peut pas — garantir</h2>
            <ul>
                <li>Le service vise des usages créatifs, éducatifs et techniques généraux.</li>
                <li>La catégorie donne un repère pratique, mais un mot peut légitimement appartenir à plusieurs thèmes.</li>
                <li>La base peut contenir une omission ou une classification à améliorer. Elle n’a pas valeur de dictionnaire normatif.</li>
                <li>L’API est proposée gratuitement, sans engagement contractuel de disponibilité ou de délai de réponse.</li>
                <li>Pour une compétition, une publication ou un travail linguistique spécialisé, vérifiez le terme dans une source de référence adaptée.</li>
            </ul>

            <h2>Qui maintient le projet&nbsp;?</h2>
            <p>Trouve-mot est créé et maintenu par <a href="https://brice-eliasse.com" target="_blank" rel="author noopener">Brice Eliasse</a>. Les pages éditoriales expliquent des usages directement liés au service : organiser un jeu, choisir un filtre ou intégrer l’API proprement. Elles sont datées lorsqu’une mise à jour technique peut être utile au lecteur.</p>

            <h2>Signaler une erreur ou poser une question</h2>
            <p>Vous avez repéré un mot mal classé, une route qui ne répond pas comme prévu ou une explication à clarifier&nbsp;? Écrivez à <a href="mailto:hello@brice-eliasse.com">hello@brice-eliasse.com</a> en indiquant l’URL concernée, le résultat observé et, si possible, la réponse attendue.</p>
            <p>Pour les questions relatives aux données personnelles et aux services tiers présents sur le site, consultez la <a href="{{ route('content.privacy') }}">politique de confidentialité</a>.</p>
        </div>
    </div>
</section>
@endsection
