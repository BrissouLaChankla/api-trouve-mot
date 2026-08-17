<footer class="bg-white border-top py-4 text-muted content-footer">
    <div class="container-fluid d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <small>© {{ date('Y') }} Trouve-mot · Un service gratuit créé par <a href="https://brice-eliasse.com" target="_blank" rel="noopener">Brice Eliasse</a>.</small>
        <nav aria-label="Liens de pied de page" class="d-flex flex-wrap gap-3 small">
            <a href="{{ route('content.index') }}">Outils &amp; guides</a>
            <a href="{{ route('blog.index') }}">Blog</a>
            <a href="{{ route('content.about') }}">À propos</a>
            <a href="{{ route('content.privacy') }}">Confidentialité</a>
        </nav>
    </div>
</footer>
