@extends('layouts.content')

@section('title', 'Politique de confidentialité | Trouve-mot')
@section('description', 'Politique de confidentialité de Trouve-mot : données techniques, mesure d’audience, publicité Google AdSense, cookies et moyens de contact.')
@section('canonical', route('content.privacy'))

@section('content')
<article>
    <header class="content-hero border-bottom">
        <div class="container-fluid">
            <nav aria-label="Fil d’Ariane" class="content-breadcrumb mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Confidentialité</li>
                </ol>
            </nav>
            <p class="content-eyebrow mb-3">Vie privée</p>
            <h1 class="display-5 mb-3">Politique de confidentialité</h1>
            <p class="lead text-muted mb-0">Cette page explique quelles données peuvent être traitées lors de la consultation de Trouve-mot et quels services tiers participent au fonctionnement du site.</p>
            <p class="small text-muted mt-3 mb-0">Dernière mise à jour : 17 août 2026</p>
        </div>
    </header>

    <div class="py-5 bg-light">
        <div class="container-fluid">
            <div class="editorial-content">
                <h2>Responsable du site</h2>
                <p>Trouve-mot est édité par Brice Eliasse. Pour toute question concernant cette politique ou l’exercice de vos droits, vous pouvez écrire à <a href="mailto:hello@brice-eliasse.com">hello@brice-eliasse.com</a>.</p>

                <h2>Données que vous fournissez</h2>
                <p>Le site ne propose pas de création de compte et les générateurs ne demandent pas de données personnelles. Si vous contactez l’éditeur par e-mail, les informations contenues dans votre message sont utilisées uniquement pour comprendre votre demande, vous répondre et assurer le suivi nécessaire.</p>

                <h2>Données techniques</h2>
                <p>Comme la plupart des services web, l’hébergement peut enregistrer des informations techniques nécessaires à la sécurité et au diagnostic : adresse IP, date et heure de la requête, page demandée, type de navigateur, système d’exploitation et éventuel code d’erreur. Ces journaux servent à maintenir le service, détecter les abus et résoudre les incidents.</p>

                <h2>Mesure d’audience avec Google Analytics</h2>
                <p>Trouve-mot utilise Google Analytics afin de comprendre, sous forme agrégée, quelles pages sont consultées et comment le site est utilisé. Selon votre zone géographique et vos choix de consentement, ce service peut déposer ou lire des cookies et traiter des données telles que des identifiants en ligne, des informations sur l’appareil, la page consultée et la durée de navigation.</p>
                <p>Ces informations servent à mesurer l’audience et à améliorer le contenu. Vous pouvez limiter les cookies depuis les réglages de votre navigateur et consulter les <a href="https://policies.google.com/privacy?hl=fr" target="_blank" rel="noopener nofollow">règles de confidentialité de Google</a>.</p>

                <h2>Publicité avec Google AdSense</h2>
                <p>Des emplacements publicitaires Google AdSense peuvent apparaître sur les pages contenant suffisamment de contenu. Google et ses partenaires peuvent utiliser des cookies ou des technologies similaires pour diffuser, mesurer et sécuriser les annonces. Lorsque la réglementation l’exige, un choix relatif au consentement peut être présenté par la solution de gestion des consentements configurée pour le site.</p>
                <p>La personnalisation des annonces dépend de votre région, de vos réglages et de votre consentement. Vous pouvez gérer certains paramètres depuis la page <a href="https://myadcenter.google.com/" target="_blank" rel="noopener nofollow">Mon centre d’annonces Google</a>. Trouve-mot ne vous demandera jamais de cliquer sur une publicité.</p>

                <h2>Autres services tiers</h2>
                <ul>
                    <li><strong>Google Fonts</strong> fournit la police de titres utilisée par le site.</li>
                    <li><strong>jsDelivr et cdnjs</strong> peuvent fournir des fichiers d’interface ou le bouton de soutien «&nbsp;Buy me a coffee&nbsp;».</li>
                    <li><strong>Buy Me a Coffee</strong> traite vos données selon ses propres conditions uniquement si vous choisissez de suivre ce lien ou d’utiliser son service.</li>
                    <li><strong>Le service éditorial du blog</strong> fournit au serveur les articles et leurs images. Le chargement d’une image distante peut transmettre des données techniques au serveur qui l’héberge.</li>
                </ul>

                <h2>Base juridique et durée de conservation</h2>
                <p>Les traitements strictement nécessaires au fonctionnement et à la sécurité reposent sur l’intérêt légitime à fournir un service fiable. Les traitements soumis au consentement reposent sur ce consentement lorsqu’il est requis. Les messages reçus sont conservés pendant le temps nécessaire à leur traitement et au suivi raisonnable de la demande. Les durées appliquées par les fournisseurs tiers sont définies dans leurs propres politiques.</p>

                <h2>Vos choix et vos droits</h2>
                <p>Selon la législation applicable, vous pouvez demander l’accès, la rectification ou l’effacement de données personnelles vous concernant, ainsi que la limitation ou l’opposition à certains traitements. Vous pouvez également retirer un consentement pour l’avenir lorsqu’un mécanisme de consentement est proposé.</p>
                <p>Pour exercer un droit concernant des données détenues directement par Trouve-mot, contactez <a href="mailto:hello@brice-eliasse.com">hello@brice-eliasse.com</a>. Une vérification d’identité proportionnée peut être demandée si elle est nécessaire pour éviter de communiquer des informations à la mauvaise personne. Vous disposez aussi du droit d’introduire une réclamation auprès de l’autorité de protection des données compétente, notamment la CNIL en France.</p>

                <h2>Liens externes</h2>
                <p>Les pages peuvent contenir des liens vers d’autres sites. Leur contenu, leur sécurité et leurs pratiques de confidentialité relèvent de leurs éditeurs respectifs. Vérifiez leur politique avant de leur transmettre des informations.</p>

                <h2>Évolution de cette politique</h2>
                <p>Cette politique peut être mise à jour si les fonctionnalités, les fournisseurs ou les obligations applicables évoluent. La date affichée en haut de page permet d’identifier la version actuelle.</p>
            </div>
        </div>
    </div>
</article>
@endsection
