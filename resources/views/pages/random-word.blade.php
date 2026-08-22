@extends('layouts.content')

@section('title', 'Générateur de mots aléatoires français gratuit | Trouve-mot')
@section('description', 'Générez instantanément de 1 à 10 mots français aléatoires avec leur catégorie pour vos jeux, ateliers d’écriture, cours ou prototypes.')
@section('canonical', route('content.random'))

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebApplication',
            'name' => 'Générateur de mots aléatoires Trouve-mot',
            'url' => route('content.random'),
            'applicationCategory' => 'UtilitiesApplication',
            'operatingSystem' => 'Tous',
            'inLanguage' => 'fr-FR',
            'isAccessibleForFree' => true,
            'description' => 'Générateur gratuit de mots français aléatoires avec leur catégorie.',
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => [
                ['@type' => 'Question', 'name' => 'Le générateur de mots est-il gratuit ?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Oui. Le générateur et l’API publique Trouve-mot sont utilisables gratuitement et sans création de compte.']],
                ['@type' => 'Question', 'name' => 'Peut-on générer plusieurs mots en une fois ?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Oui. Vous pouvez demander 1, 3, 5 ou 10 mots à chaque tirage.']],
                ['@type' => 'Question', 'name' => 'Les mots sont-ils en français ?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Oui. La base proposée par Trouve-mot est une sélection de mots français classés par catégories.']],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<section class="content-hero">
    <div class="container-fluid">
        <nav aria-label="Fil d’Ariane" class="content-breadcrumb mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('content.index') }}">Outils &amp; guides</a></li>
                <li class="breadcrumb-item active" aria-current="page">Générateur aléatoire</li>
            </ol>
        </nav>
        <p class="content-eyebrow mb-3">Outil gratuit</p>
        <h1 class="display-5 mb-3">Générateur de mots aléatoires français</h1>
        <p class="lead text-muted">Lancez un tirage immédiat pour un jeu, un exercice de vocabulaire, une histoire ou une idée créative. Chaque mot est accompagné de sa catégorie.</p>

        <div class="tool-panel bg-white p-4 p-lg-5 mt-4">
            <form data-word-tool="random" class="row g-3 align-items-end">
                <div class="col-sm-6 col-lg-4">
                    <label for="random-count" class="form-label fw-semibold">Nombre de mots</label>
                    <select id="random-count" name="count" class="form-select">
                        <option value="1">1 mot</option>
                        <option value="3">3 mots</option>
                        <option value="5" selected>5 mots</option>
                        <option value="10">10 mots</option>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <button type="submit" class="btn btn-primary w-100">Générer les mots</button>
                </div>
                <div class="col-12">
                    <small class="text-muted" data-word-status aria-live="polite">Prêt pour un nouveau tirage</small>
                </div>
            </form>

            <div class="word-results p-3 mt-3 d-flex align-items-center" data-word-results aria-live="polite">
                <p class="text-muted mb-0">Cliquez sur «&nbsp;Générer les mots&nbsp;» pour afficher le tirage.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container-fluid">
        <div class="editorial-content">
            <div class="content-toc p-4 mb-5">
                <strong>Dans ce guide</strong>
                <ul class="mb-0 mt-2">
                    <li><a href="#utilisations">À quoi sert un mot aléatoire&nbsp;?</a></li>
                    <li><a href="#methode">Comment préparer un bon tirage</a></li>
                    <li><a href="#api">Générateur visuel ou API</a></li>
                    <li><a href="#questions">Questions fréquentes</a></li>
                </ul>
            </div>

            <h2 id="utilisations">À quoi sert un générateur de mots aléatoires&nbsp;?</h2>
            <p>Un mot tiré au hasard crée une contrainte neutre : personne ne choisit le thème à l’avance. Cette petite part d’imprévu est utile lorsque l’on veut lancer une activité rapidement ou éviter que les mêmes idées reviennent à chaque partie.</p>

            <h3>Débloquer l’écriture et la créativité</h3>
            <p>Tirez trois mots, puis imposez qu’ils apparaissent dans une histoire courte. Avec cinq mots, vous pouvez attribuer un rôle à chacun : un personnage, un lieu, un objet, une action et un obstacle. Le résultat n’a pas besoin d’être réaliste ; l’intérêt consiste à trouver un lien cohérent entre des éléments qui n’étaient pas destinés à se rencontrer.</p>

            <h3>Créer une partie de mime ou de dessin</h3>
            <p>Un mot peut devenir la consigne d’un tour de mime, de dessin ou de devinette. Avant de commencer, choisissez le nombre de mots et la durée d’un tour. Pour un groupe d’âges variés, utilisez la catégorie affichée afin d’écarter immédiatement un résultat trop abstrait ou trop difficile.</p>

            <h3>Préparer un exercice de vocabulaire</h3>
            <p>En classe ou en soutien scolaire, demandez de donner une définition, un synonyme, un antonyme ou une phrase contenant le mot. Un second tirage permet de comparer deux termes : appartiennent-ils au même champ lexical&nbsp;? Peuvent-ils être utilisés dans une même phrase&nbsp;?</p>

            @include('partials.adsense')

            <h2 id="methode">Comment préparer un tirage vraiment utile</h2>
            <ol>
                <li><strong>Définissez la tâche avant le tirage.</strong> Écrire, dessiner, mimer ou définir ne demande pas le même type de mot.</li>
                <li><strong>Choisissez une quantité raisonnable.</strong> Un mot suffit pour un tour rapide ; trois à cinq mots donnent davantage de matière pour raconter une histoire.</li>
                <li><strong>Fixez une règle de remplacement.</strong> Par exemple, chaque joueur peut refuser un seul mot par partie. La règle évite les discussions sans supprimer toute difficulté.</li>
                <li><strong>Adaptez la contrainte.</strong> Si l’activité doit respecter une initiale ou une taille, passez au générateur de <a href="{{ route('content.letter') }}">mots par lettre</a> ou de <a href="{{ route('content.length') }}">mots par longueur</a>.</li>
            </ol>

            <h2 id="api">Quelle différence entre ce générateur et l’API&nbsp;?</h2>
            <p>Cette page est conçue pour une utilisation directe dans le navigateur. L’API renvoie les mêmes types de résultats sous forme de données JSON afin qu’un site, une application ou un script puisse effectuer le tirage automatiquement. Par exemple, l’adresse <a href="{{ url('/api/random/5') }}">/api/random/5</a> renvoie cinq mots.</p>
            <p>Si vous développez un projet, consultez le <a href="{{ route('content.api-guide') }}">guide complet de l’API Trouve-mot</a>. Il explique la structure d’une réponse, les principaux endpoints et la gestion des erreurs avec plusieurs langages.</p>

            <h2 id="questions">Questions fréquentes</h2>
            <div class="accordion faq-list" id="random-faq">
                <div class="accordion-item">
                    <h3 class="accordion-header" id="random-faq-one"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#random-answer-one" aria-expanded="true" aria-controls="random-answer-one">Le générateur de mots est-il gratuit&nbsp;?</button></h3>
                    <div id="random-answer-one" class="accordion-collapse collapse show" aria-labelledby="random-faq-one" data-bs-parent="#random-faq"><div class="accordion-body">Oui. Le générateur et l’API publique Trouve-mot sont utilisables gratuitement et sans création de compte.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="random-faq-two"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#random-answer-two" aria-expanded="false" aria-controls="random-answer-two">Peut-on générer plusieurs mots en une fois&nbsp;?</button></h3>
                    <div id="random-answer-two" class="accordion-collapse collapse" aria-labelledby="random-faq-two" data-bs-parent="#random-faq"><div class="accordion-body">Oui. Le formulaire propose des tirages de 1, 3, 5 ou 10 mots. Vous pouvez relancer autant de fois que nécessaire.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="random-faq-three"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#random-answer-three" aria-expanded="false" aria-controls="random-answer-three">Les mots sont-ils tous en français&nbsp;?</button></h3>
                    <div id="random-answer-three" class="accordion-collapse collapse" aria-labelledby="random-faq-three" data-bs-parent="#random-faq"><div class="accordion-body">Oui. Trouve-mot utilise une sélection de mots français classés par catégories. Comme toute base lexicale, elle peut évoluer et s’enrichir.</div></div>
                </div>
            </div>

            <p class="mt-5 mb-0">Besoin d’une règle prête à jouer&nbsp;? Parcourez nos <a href="{{ route('content.games') }}">idées de jeux à faire avec des mots aléatoires</a>.</p>
        </div>
    </div>
</section>
@endsection
