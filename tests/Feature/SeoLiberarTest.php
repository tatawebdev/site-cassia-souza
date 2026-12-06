<?php

namespace Tests\Feature;

use App\Models\SeoPagina;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoLiberarTest extends TestCase
{
    use RefreshDatabase;

    public function test_comando_esta_desativado_e_nao_grava_nada(): void
    {
        $this->artisan('seo:importar')->assertSuccessful();

        $this->artisan('seo:liberar --quantidade=5')->assertFailed();

        $this->assertSame(0, SeoPagina::count());
    }
}
