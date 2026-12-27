<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    public function test_sitemap_always_contains_the_static_content_pages()
    {
        Cache::flush();
        Http::fake([
            'beatrice.brice-eliasse.com/*' => Http::response(['data' => []]),
        ]);

        $response = $this->get('/sitemap.xml');

        $response
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('/outils-et-guides', false)
            ->assertSee('/generateur-de-mots-aleatoires', false)
            ->assertSee('/mots-commencant-par-une-lettre', false)
            ->assertSee('/mots-par-longueur', false)
            ->assertSee('/idees-jeux-de-mots', false)
            ->assertSee('/guide-api-mots-aleatoires', false)
            ->assertSee('/a-propos', false)
            ->assertSee('/confidentialite', false);
    }
}
