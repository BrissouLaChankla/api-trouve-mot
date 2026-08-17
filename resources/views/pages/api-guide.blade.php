@extends('layouts.content')

@section('title', 'Guide API de mots aléatoires en JavaScript, PHP et Python')
@section('description', 'Intégrez l’API gratuite Trouve-mot : endpoints, format JSON, exemples JavaScript, PHP et Python, paramètres et gestion des erreurs.')
@section('canonical', route('content.api-guide'))
@section('og_type', 'article')

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'TechArticle',
    'headline' => 'Guide d’intégration de l’API Trouve-mot',
    'description' => 'Documentation pratique de l’API gratuite de mots français avec des exemples JavaScript, PHP et Python.',
    'url' => route('content.api-guide'),
    'inLanguage' => 'fr-FR',
    'dateModified' => '2026-08-17',
    'proficiencyLevel' => 'Beginner',
    'author' => ['@type' => 'Person', 'name' => 'Brice Eliasse', 'url' => 'https://brice-eliasse.com'],
    'publisher' => ['@type' => 'Person', 'name' => 'Brice Eliasse'],
    'mainEntityOfPage' => route('content.api-guide'),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<article>
    <header class="content-hero border-bottom">
        <div class="container-fluid">
            <nav aria-label="Fil d’Ariane" class="content-breadcrumb mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('content.index') }}">Outils &amp; guides</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Guide de l’API</li>
                </ol>
            </nav>
            <p class="text-muted fw-semibold mb-2">GUIDE TECHNIQUE · Mis à jour le 17 août 2026</p>
            <h1 class="display-5 mb-3">Intégrer l’API de mots aléatoires Trouve-mot</h1>
            <p class="lead text-muted mb-0">L’API renvoie des mots français et leur catégorie au format JSON. Ce guide explique les routes disponibles et montre une intégration robuste en JavaScript, PHP et Python.</p>
        </div>
    </header>

    <div class="py-5 bg-light">
        <div class="container-fluid">
            <div class="editorial-content">
                <div class="alert alert-primary" role="note">
                    <strong>En bref :</strong> l’URL de base est <code>{{ url('/api') }}</code>. Les endpoints publics présentés ici ne demandent ni compte ni clé d’API. Prévoyez toutefois un comportement de secours : ce service gratuit ne fournit pas de garantie de disponibilité.
                </div>

                <div class="content-toc p-4 my-5">
                    <strong>Sommaire</strong>
                    <ul class="mb-0 mt-2">
                        <li><a href="#format">Format d’une réponse</a></li>
                        <li><a href="#endpoints">Endpoints disponibles</a></li>
                        <li><a href="#javascript">Exemple JavaScript</a></li>
                        <li><a href="#php">Exemple PHP</a></li>
                        <li><a href="#python">Exemple Python</a></li>
                        <li><a href="#bonnes-pratiques">Bonnes pratiques</a></li>
                    </ul>
                </div>

                <h2 id="format">Format d’une réponse JSON</h2>
                <p>Une requête réussie retourne un tableau. Chaque élément possède deux propriétés : <code>name</code> contient le mot et <code>categorie</code> indique son thème. Même lorsqu’un seul mot est demandé, la réponse reste un tableau ; utilisez donc le premier élément pour obtenir cet unique résultat.</p>
                <pre class="dark"><code>[
  {
    "name": "Baleine",
    "categorie": "ANIMAUX"
  },
  {
    "name": "Boussole",
    "categorie": "OBJETS"
  }
]</code></pre>

                <h2 id="endpoints">Les principaux endpoints</h2>
                <div class="table-responsive">
                    <table class="table table-bordered bg-white align-middle">
                        <thead><tr><th scope="col">Besoin</th><th scope="col">Route</th><th scope="col">Exemple</th></tr></thead>
                        <tbody>
                            <tr><td>Mot(s) aléatoire(s)</td><td><code>/random/{nombre?}</code></td><td><a href="{{ url('/api/random/5') }}">/api/random/5</a></td></tr>
                            <tr><td>Première lettre</td><td><code>/startwith/{lettre}/{nombre?}</code></td><td><a href="{{ url('/api/startwith/B/5') }}">/api/startwith/B/5</a></td></tr>
                            <tr><td>Longueur exacte</td><td><code>/size/{longueur}/{nombre?}</code></td><td><a href="{{ url('/api/size/6/5') }}">/api/size/6/5</a></td></tr>
                            <tr><td>Longueur minimale</td><td><code>/sizemin/{longueur}/{nombre?}</code></td><td><a href="{{ url('/api/sizemin/8/5') }}">/api/sizemin/8/5</a></td></tr>
                            <tr><td>Longueur maximale</td><td><code>/sizemax/{longueur}/{nombre?}</code></td><td><a href="{{ url('/api/sizemax/4/5') }}">/api/sizemax/4/5</a></td></tr>
                            <tr><td>Catégorie</td><td><code>/categorie/{id}/{nombre?}</code></td><td><a href="{{ url('/api/categorie/19/5') }}">/api/categorie/19/5</a></td></tr>
                            <tr><td>Mot du jour</td><td><code>/daily</code></td><td><a href="{{ url('/api/daily') }}">/api/daily</a></td></tr>
                        </tbody>
                    </table>
                </div>
                <p>Le paramètre <code>nombre</code> est facultatif : sans lui, l’API retourne un résultat. Utilisez une quantité raisonnable dans une interface publique et évitez de relancer une requête à chaque frappe de clavier.</p>

                @include('partials.adsense')

                <h2 id="javascript">Récupérer des mots en JavaScript</h2>
                <p>Avec <code>fetch</code>, vérifiez le statut HTTP avant de lire le JSON. Le bloc <code>try/catch</code> permet d’afficher un état de secours si le réseau ou le service ne répond pas.</p>
                <pre class="dark"><code>async function getRandomWords(count = 5) {
  const url = `{{ url('/api/random') }}/${count}`;

  try {
    const response = await fetch(url, {
      headers: { Accept: "application/json" }
    });

    if (!response.ok) {
      throw new Error(`Erreur HTTP ${response.status}`);
    }

    const words = await response.json();
    return words;
  } catch (error) {
    console.error("Impossible de récupérer les mots", error);
    return [];
  }
}

getRandomWords(5).then(words =&gt; {
  words.forEach(word =&gt; {
    console.log(`${word.name} — ${word.categorie}`);
  });
});</code></pre>
                <p>L’API autorise les appels depuis une autre origine. Dans une vraie interface, désactivez temporairement le bouton pendant la requête et indiquez clairement le chargement ou l’absence de résultat.</p>

                <h2 id="php">Appeler l’API en PHP</h2>
                <p>L’exemple suivant utilise le client HTTP de Laravel. <code>timeout</code> évite qu’une page reste bloquée trop longtemps et <code>successful</code> vérifie les réponses comprises entre 200 et 299.</p>
                <pre class="dark"><code>use Illuminate\Support\Facades\Http;

$response = Http::timeout(5)
    -&gt;acceptJson()
    -&gt;get('{{ url('/api/random/5') }}');

if ($response-&gt;successful()) {
    $words = $response-&gt;json();
} else {
    $words = [];
}</code></pre>
                <p>Dans une application consultée souvent, ajoutez un cache court afin de ne pas refaire la même requête à chaque affichage. Ne mettez pas en cache le résultat si votre objectif est précisément de produire un nouveau tirage à chaque action de l’utilisateur.</p>

                <h2 id="python">Appeler l’API en Python sans dépendance externe</h2>
                <p>La bibliothèque standard contient tout ce qu’il faut pour un script simple. Le délai d’attente est exprimé en secondes.</p>
                <pre class="dark"><code>import json
from urllib.request import Request, urlopen
from urllib.error import HTTPError, URLError

url = "{{ url('/api/startwith/M/5') }}"
request = Request(url, headers={"Accept": "application/json"})

try:
    with urlopen(request, timeout=5) as response:
        words = json.load(response)
except (HTTPError, URLError, TimeoutError) as error:
    print(f"API indisponible : {error}")
    words = []

for word in words:
    print(f"{word['name']} — {word['categorie']}")</code></pre>

                <h2 id="bonnes-pratiques">Bonnes pratiques d’intégration</h2>
                <h3>Valider les paramètres côté application</h3>
                <p>Ne construisez pas une URL directement à partir d’une valeur arbitraire. Limitez le nombre de résultats, contrôlez qu’une lettre appartient bien à A–Z et imposez une plage réaliste pour la longueur. Cela rend l’interface plus prévisible et évite des requêtes inutiles.</p>

                <h3>Prévoir les réponses vides</h3>
                <p>Une lettre rare, une longueur stricte ou une petite catégorie peut produire moins de résultats que demandé, voire aucun. Le code doit accepter un tableau vide et proposer une autre recherche plutôt que considérer automatiquement ce cas comme une panne.</p>

                <h3>Ne pas dépendre d’un tirage pour une fonction critique</h3>
                <p>Pour un jeu ou une activité créative, un bouton «&nbsp;Réessayer&nbsp;» suffit souvent. Pour une fonctionnalité essentielle, conservez une liste locale de secours et définissez un délai d’attente court. Le service est gratuit et aucune disponibilité contractuelle n’est annoncée.</p>

                <h3>Afficher la source de façon claire</h3>
                <p>Un lien vers Trouve-mot aide vos utilisateurs à comprendre d’où viennent les données et à consulter la documentation. Vous pouvez les orienter vers les <a href="{{ route('content.index') }}">outils visuels</a> pour tester un filtre avant de l’intégrer.</p>

                <div class="alert alert-secondary mt-5 mb-0" role="note">
                    Pour voir immédiatement le résultat sans écrire de code, utilisez le <a href="{{ route('content.random') }}">générateur de mots aléatoires</a>, le filtre <a href="{{ route('content.letter') }}">par lettre</a> ou le filtre <a href="{{ route('content.length') }}">par longueur</a>.
                </div>
            </div>
        </div>
    </div>
</article>
@endsection
