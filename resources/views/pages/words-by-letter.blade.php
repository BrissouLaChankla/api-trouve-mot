@extends('layouts.content')

@section('title', 'Mots commençant par une lettre : générateur A à Z | Trouve-mot')
@section('description', 'Choisissez une lettre de A à Z et générez gratuitement des mots français commençant par cette initiale, avec leur catégorie.')
@section('canonical', route('content.letter'))

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'Générateur de mots par lettre',
    'url' => route('content.letter'),
    'applicationCategory' => 'EducationalApplication',
    'operatingSystem' => 'Tous',
    'inLanguage' => 'fr-FR',
    'isAccessibleForFree' => true,
    'description' => 'Outil gratuit pour générer des mots français commençant par une lettre choisie de A à Z.',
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
                <li class="breadcrumb-item active" aria-current="page">Mots par lettre</li>
            </ol>
        </nav>
        <p class="content-eyebrow mb-3">Outil gratuit</p>
        <h1 class="display-5 mb-3">Trouver des mots commençant par une lettre</h1>
        <p class="lead text-muted">Sélectionnez une initiale de A à Z pour obtenir des mots français variés. Le filtre convient aux jeux de lettres, aux listes de vocabulaire et aux contraintes d’écriture.</p>

        <div class="tool-panel bg-white p-4 p-lg-5 mt-4">
            <form data-word-tool="letter" class="row g-3 align-items-end">
                <div class="col-6 col-lg-3">
                    <label for="letter" class="form-label fw-semibold">Première lettre</label>
                    <select id="letter" name="letter" class="form-select">
                        @foreach(range('A', 'Z') as $letter)
                            <option value="{{ $letter }}" @selected($letter === 'B')>{{ $letter }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <label for="letter-count" class="form-label fw-semibold">Nombre de mots</label>
                    <select id="letter-count" name="count" class="form-select">
                        <option value="1">1 mot</option>
                        <option value="3">3 mots</option>
                        <option value="5" selected>5 mots</option>
                        <option value="10">10 mots</option>
                    </select>
                </div>
                <div class="col-lg-4">
                    <button type="submit" class="btn btn-primary w-100">Chercher des mots</button>
                </div>
                <div class="col-12"><small class="text-muted" data-word-status aria-live="polite">Choisissez une lettre pour commencer</small></div>
            </form>

            <div class="word-results p-3 mt-3 d-flex align-items-center" data-word-results aria-live="polite">
                <p class="text-muted mb-0">Les mots correspondant à votre lettre apparaîtront ici.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container-fluid">
        <div class="editorial-content">
            <h2>Pourquoi chercher des mots par initiale&nbsp;?</h2>
            <p>Une première lettre est une contrainte facile à comprendre, mais assez forte pour obliger à explorer son vocabulaire. Elle fonctionne avec des enfants comme avec des adultes et peut s’adapter à une activité de quelques minutes ou à une partie complète.</p>

            <h3>Le Petit Bac et les jeux de catégories</h3>
            <p>Au Petit Bac, tous les joueurs cherchent un mot de chaque catégorie commençant par la même lettre. Le générateur peut servir à préparer des exemples, départager une réponse ou créer une liste d’entraînement. Pour garder la partie équitable, fixez avant de jouer les variantes orthographiques acceptées, les noms propres autorisés et le temps disponible.</p>

            <h3>Les ateliers de vocabulaire</h3>
            <p>Générez cinq mots avec une même initiale, puis classez-les par nature grammaticale, par catégorie ou par niveau de familiarité. Une variante consiste à écrire une phrase où chaque mot important commence par la lettre choisie. L’objectif n’est pas seulement d’accumuler des réponses : il s’agit aussi d’expliquer le sens des mots retenus.</p>

            <h3>Les contraintes d’écriture</h3>
            <p>Une allitération répète un même son consonantique. Une liste de mots partageant leur première lettre offre une matière de départ, même si la lettre ne produit pas toujours exactement le même son. Sélectionnez deux ou trois résultats, puis écrivez une phrase courte et lisez-la à voix haute pour juger son rythme.</p>

            @include('partials.adsense')

            <h2>Comment obtenir une liste plus pertinente</h2>
            <ol>
                <li><strong>Commencez par cinq mots.</strong> C’est assez pour comparer des options sans rendre la liste difficile à parcourir.</li>
                <li><strong>Observez les catégories.</strong> Elles permettent de varier les thèmes ou, au contraire, de rester dans un même univers.</li>
                <li><strong>Relancez plutôt que de forcer un résultat.</strong> Une nouvelle sélection est utile si plusieurs mots sont trop difficiles pour le public.</li>
                <li><strong>Ajoutez une seconde contrainte.</strong> Pour une activité plus précise, notez les résultats et vérifiez ensuite leur nombre de lettres avec le <a href="{{ route('content.length') }}">générateur par longueur</a>.</li>
            </ol>

            <h2>Utiliser le filtre par lettre dans un projet</h2>
            <p>L’endpoint <code>{{ url('/api/startwith/B/5') }}</code> renvoie cinq mots commençant par B. Remplacez la lettre et la quantité dans l’URL selon votre besoin. La réponse contient le nom de chaque mot et sa catégorie au format JSON.</p>
            <pre class="dark"><code>fetch("{{ url('/api/startwith/M/5') }}")
  .then(response =&gt; response.json())
  .then(words =&gt; console.log(words));</code></pre>
            <p>Pour gérer les états de chargement et les erreurs correctement, suivez le <a href="{{ route('content.api-guide') }}">guide d’intégration de l’API</a>.</p>

            <h2>Questions fréquentes</h2>
            <div class="accordion faq-list" id="letter-faq">
                <div class="accordion-item">
                    <h3 class="accordion-header" id="letter-faq-one"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#letter-answer-one" aria-expanded="true" aria-controls="letter-answer-one">Quelles lettres peut-on choisir&nbsp;?</button></h3>
                    <div id="letter-answer-one" class="accordion-collapse collapse show" aria-labelledby="letter-faq-one" data-bs-parent="#letter-faq"><div class="accordion-body">Le formulaire propose les 26 lettres de A à Z. Les lettres rares peuvent naturellement produire une sélection plus courte.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="letter-faq-two"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#letter-answer-two" aria-expanded="false" aria-controls="letter-answer-two">La recherche tient-elle compte des majuscules&nbsp;?</button></h3>
                    <div id="letter-answer-two" class="accordion-collapse collapse" aria-labelledby="letter-faq-two" data-bs-parent="#letter-faq"><div class="accordion-body">Vous choisissez une lettre majuscule dans le formulaire, mais les mots sont recherchés selon leur initiale sans vous demander de gérer la casse.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="letter-faq-three"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#letter-answer-three" aria-expanded="false" aria-controls="letter-answer-three">Puis-je réutiliser les résultats dans un jeu&nbsp;?</button></h3>
                    <div id="letter-answer-three" class="accordion-collapse collapse" aria-labelledby="letter-faq-three" data-bs-parent="#letter-faq"><div class="accordion-body">Oui. Vous pouvez utiliser les mots comme consignes de jeu ou appeler l’API depuis votre propre projet. Consultez les conditions et les informations du site sur la page <a href="{{ route('content.about') }}">À propos</a>.</div></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
