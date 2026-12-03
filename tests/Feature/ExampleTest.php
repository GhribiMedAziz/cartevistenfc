<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_to_login_and_legal_pages_are_accessible(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/mentions-legales')->assertOk()->assertSee('Mentions légales');
        $this->get('/confidentialite')->assertOk()->assertSee('2004-63');
    }
}
