@extends('layouts.content')

@section('title', 'Générateur de mots par longueur et nombre de lettres | Trouve-mot')
@section('description', 'Trouvez gratuitement des mots français d’une longueur exacte, minimale ou maximale, de 2 à 15 lettres, avec leur catégorie.')
@section('canonical', route('content.length'))

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'Générateur de mots par longueur',
    'url' => route('content.length'),
    'applicationCategory' => 'EducationalApplication',
    'operatingSystem' => 'Tous',
    'inLanguage' => 'fr-FR',
    'isAccessibleForFree' => true,
    'description' => 'Outil gratuit pour générer des mots français selon un nombre de lettres exact, minimum ou maximum.',
    'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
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
                <li class="breadcrumb-item active" aria-current="page">Mots par longueur</li>
            </ol>
        </nav>
        <p class="content-eyebrow mb-3">Outil gratuit</p>
        <h1 class="display-5 mb-3">Générateur de mots par longueur</h1>
        <p class="lead text-muted">Recherchez des mots selon un nombre de lettres exact, minimum ou maximum. Le filtre aide à régler la difficulté d’un jeu, remplir une grille ou respecter une contrainte de création.</p>

        <div class="tool-panel bg-white p-4 p-lg-5 mt-4">
            <form data-word-tool="length" class="row g-3 align-items-end">
                <div class="col-sm-5 col-lg-3">
                    <label for="length-mode" class="form-label fw-semibold">Type de longueur</label>
                    <select id="length-mode" name="mode" class="form-select">
                        <option value="size">Exactement</option>
                        <option value="sizemin">Au minimum</option>
                        <option value="sizemax">Au maximum</option>
                    </select>
                </div>
                <div class="col-6 col-sm-3 col-lg-2">
                    <label for="word-length" class="form-label fw-semibold">Lettres</label>
                    <select id="word-length" name="length" class="form-select">
                        @foreach(range(2, 15) as $length)
                            <option value="{{ $length }}" @selected($length === 6)>{{ $length }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <label for="length-count" class="form-label fw-semibold">Résultats</label>
                    <select id="length-count" name="count" class="form-select">
                        <option value="1">1</option>
                        <option value="3">3</option>
                        <option value="5" selected>5</option>
                        <option value="10">10</option>
                    </select>
                </div>
                <div class="col-lg-4">
                    <button type="submit" class="btn btn-primary w-100">Trouver des mots</button>
                </div>
                <div class="col-12"><small class="text-muted" data-word-status aria-live="polite">Réglez la longueur souhaitée</small></div>
            </form>

            <div class="word-results p-3 mt-3 d-flex align-items-center" data-word-results aria-live="polite">
                <p class="text-muted mb-0">Les mots correspondant à votre longueur apparaîtront ici.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container-fluid">
        <div class="editorial-content">
            <h2>Comprendre les trois modes de recherche</h2>
            <p><strong>Exactement</strong> ne retourne que les mots possédant le nombre de caractères choisi. <strong>Au minimum</strong> accepte ce nombre et tous les mots plus longs. <strong>Au maximum</strong> accepte ce nombre et tous les mots plus courts. Le comptage porte sur les caractères du mot tel qu’il est enregistré dans la base.</p>
            <p>Pour une grille avec six cases, choisissez donc «&nbsp;Exactement 6 lettres&nbsp;». Pour écarter les réponses trop courtes d’un exercice, utilisez «&nbsp;Au minimum&nbsp;». Pour un bouton, une étiquette ou une interface compacte, «&nbsp;Au maximum&nbsp;» permet de contrôler l’espace occupé.</p>

            <h2>Adapter la longueur à votre activité</h2>
            <h3>Jeux de lettres et grilles</h3>
            <p>Le nombre de cases impose souvent la contrainte principale. Générez plusieurs propositions, puis vérifiez les règles propres au jeu : accents, traits d’union, pluriels et noms propres peuvent être traités différemment d’une grille à l’autre. L’outil fournit une base de départ, mais ne remplace pas le dictionnaire officiel d’une compétition.</p>

            <h3>Lecture et apprentissage</h3>
            <p>La longueur ne correspond pas toujours à la difficulté, mais elle donne un réglage simple. Commencez par des mots courts pour une lecture rapide, puis augmentez progressivement le nombre de lettres. La catégorie affichée permet d’apporter une explication contextuelle et d’éviter une série de termes trop proches.</p>

            <h3>Nommage et création d’interfaces</h3>
            <p>Dans un prototype, un jeu vidéo ou une maquette, les mots servent parfois de données de test. Un filtre maximum aide à tester des étiquettes courtes ; un filtre minimum révèle au contraire les problèmes de débordement avec des contenus longs. Pour un test réaliste, relancez plusieurs fois le tirage.</p>

            @include('partials.adsense')

            <h2>Conseils pour interpréter les résultats</h2>
            <ul>
                <li>Un mot long n’est pas nécessairement difficile, et un mot court peut être rare. Tenez compte du public et du contexte.</li>
                <li>Les caractères accentués comptent comme une lettre visible. Les formes composées peuvent demander une vérification selon les règles de votre activité.</li>
                <li>Si la sélection est trop restreinte, augmentez la quantité ou choisissez un intervalle minimum/maximum au lieu d’une longueur exacte.</li>
                <li>Pour ajouter une contrainte d’initiale, utilisez ensuite la page des <a href="{{ route('content.letter') }}">mots commençant par une lettre</a>.</li>
            </ul>

            <h2>Appeler le filtre de longueur avec l’API</h2>
            <p>Les trois routes suivent la même structure. Le premier nombre indique la longueur et le second la quantité de résultats&nbsp;:</p>
            <pre class="dark"><code>{{ url('/api/size/6/5') }}      // 5 mots de 6 lettres
{{ url('/api/sizemin/8/5') }}   // 5 mots de 8 lettres ou plus
{{ url('/api/sizemax/4/5') }}   // 5 mots de 4 lettres ou moins</code></pre>
            <p>Vous trouverez un exemple de récupération et d’affichage dans le <a href="{{ route('content.api-guide') }}">guide de l’API de mots aléatoires</a>.</p>

            <h2>Questions fréquentes</h2>
            <div class="accordion faq-list" id="length-faq">
                <div class="accordion-item">
                    <h3 class="accordion-header" id="length-faq-one"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#length-answer-one" aria-expanded="true" aria-controls="length-answer-one">Les accents comptent-ils dans la longueur&nbsp;?</button></h3>
                    <div id="length-answer-one" class="accordion-collapse collapse show" aria-labelledby="length-faq-one" data-bs-parent="#length-faq"><div class="accordion-body">Une lettre accentuée est comptée comme un caractère, comme la même lettre sans accent.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="length-faq-two"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#length-answer-two" aria-expanded="false" aria-controls="length-answer-two">Quelle longueur choisir pour des enfants&nbsp;?</button></h3>
                    <div id="length-answer-two" class="accordion-collapse collapse" aria-labelledby="length-faq-two" data-bs-parent="#length-faq"><div class="accordion-body">Il n’existe pas de règle universelle. Des mots de 3 à 6 lettres offrent un point de départ, puis le vocabulaire et la catégorie doivent être adaptés à l’âge et au niveau de lecture.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="length-faq-three"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#length-answer-three" aria-expanded="false" aria-controls="length-answer-three">Peut-on combiner lettre et longueur&nbsp;?</button></h3>
                    <div id="length-answer-three" class="accordion-collapse collapse" aria-labelledby="length-faq-three" data-bs-parent="#length-faq"><div class="accordion-body">Les générateurs publics appliquent un filtre à la fois. Vous pouvez toutefois tirer une liste par lettre, puis conserver manuellement les mots de la longueur voulue.</div></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
