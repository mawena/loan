<?php

namespace Tests\Feature;

use Tests\TestCase;

class MiseEnLigneTest extends TestCase
{
    public function test_pages_connues_repondent_200(): void
    {
        foreach (['/', '/simulateur', '/login', '/register', '/mes-simulations', '/mes-simulations/12', '/s/abc'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_adresse_inconnue_donne_une_vraie_404(): void
    {
        foreach (['/xyz', '/.env', '/.git/config', '/storage/logs/laravel.log', '/api/nope', '/sitemap.php'] as $url) {
            $this->get($url)->assertNotFound();
        }
        $this->get('/xyz')->assertSee('Page introuvable');
    }

    public function test_pages_publiques_indexables_et_privees_noindex(): void
    {
        $this->get('/simulateur')->assertSee('index, follow', false)->assertSee('og:image', false);
        $this->get('/login')->assertSee('noindex, nofollow', false);
    }

    public function test_pages_legales(): void
    {
        $this->get('/mentions-legales')->assertOk()->assertSee('Contabo');
        $this->get('/confidentialite')->assertOk()->assertSee('Umami');
        $this->get('/cgu')->assertOk();
    }
}
