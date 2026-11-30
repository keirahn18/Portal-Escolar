<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginVolverPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_el_login_tiene_enlace_para_volver_al_portal(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('href="' . route('portal.index') . '"', false);
        $response->assertSee('Volver al portal de la escuela');
    }
}
