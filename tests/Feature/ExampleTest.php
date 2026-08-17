<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /** @dataProvider contentPages */
    public function test_content_pages_return_a_successful_response(string $path, string $heading)
    {
        $response = $this->get($path);

        $response
            ->assertOk()
            ->assertSee($heading)
            ->assertSee('<html lang="fr">', false)
            ->assertSee('rel="canonical"', false);
    }

    public function contentPages(): array
    {
        return [
            'hub' => ['/outils-et-guides', 'Outils et guides autour des mots français'],
            'random words' => ['/generateur-de-mots-aleatoires', 'Générateur de mots aléatoires français'],
            'words by letter' => ['/mots-commencant-par-une-lettre', 'Trouver des mots commençant par une lettre'],
            'words by length' => ['/mots-par-longueur', 'Générateur de mots par longueur'],
            'word games' => ['/idees-jeux-de-mots', '7 idées de jeux à faire avec des mots aléatoires'],
            'api guide' => ['/guide-api-mots-aleatoires', 'Intégrer l’API de mots aléatoires Trouve-mot'],
            'about' => ['/a-propos', 'À propos de Trouve-mot'],
            'privacy' => ['/confidentialite', 'Politique de confidentialité'],
        ];
    }

    public function test_old_privacy_url_redirects_to_the_french_url()
    {
        $this->get('/confidentials')
            ->assertRedirect('/confidentialite')
            ->assertStatus(301);
    }
}
