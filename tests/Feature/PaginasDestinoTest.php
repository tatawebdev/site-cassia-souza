<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PaginasDestinoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_a_abre_com_os_blocos_e_fica_fora_da_busca(): void
    {
        $this->get('/empresas/advocacia-tributaria')
            ->assertOk()
            ->assertSee('<title>Advogado tributário para empresas (CNPJ) | Cassia Souza Advocacia Tributária</title>', false)
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('Só atendemos empresas')
            ->assertSee('Em que podemos ajudar a sua empresa')
            ->assertSee('Advogado e contador: o que cada um faz')
            ->assertSee('Como é o primeiro contato')
            ->assertSee('Quem atende')
            ->assertSee('Falar pelo WhatsApp')
            ->assertSee('https://cna.oab.org.br/', false)
            ->assertSee('Tenho uma empresa (CNPJ) e gostaria de falar sobre uma quest', false);

        $this->get('/empresas/nao-existe')->assertNotFound();
    }

    public function test_pagina_nao_entra_no_sitemap(): void
    {
        $this->assertStringNotContainsString('/empresas/', $this->get('/sitemap.xml')->getContent());
    }

    public function test_textos_sem_travessao_e_sem_acento_no_nome(): void
    {
        $html = $this->get('/empresas/advocacia-tributaria')->getContent();
        $texto = json_encode(config('landing'), JSON_UNESCAPED_UNICODE);

        $this->assertStringNotContainsString('—', $texto);
        $this->assertStringNotContainsString('Cássia', $html);
    }

    public function test_clique_no_whatsapp_fica_registrado_sem_token(): void
    {
        $this->post('/lp/clique', [
            'codigo' => 'K7Q2', 'pagina' => 'A', 'palavra' => 'advogado area tributaria',
            'grupo' => '123456', 'gclid' => 'Cj0KCQabc',
        ])->assertNoContent();

        $this->assertSame('Cj0KCQabc', DB::table('cliques_whatsapp')->where('codigo', 'K7Q2')->value('gclid'));

        $this->post('/lp/clique', ['codigo' => 'x<y', 'pagina' => 'A'])->assertSessionHasErrors('codigo');
    }

    public function test_paginas_b_e_c_abrem_com_os_blocos(): void
    {
        $this->get('/empresas/execucao-fiscal')->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('Quando o CNPJ vai para a dívida ativa')
            ->assertSee('Bloqueio de contas e penhora')
            ->assertSee('Por que, na execução, o caso precisa de advogado')
            ->assertSee('As etapas do atendimento')
            ->assertSee('não enviamos boletos nem links de cobrança', false)
            ->assertSee('"letra":"B"', false);

        $this->get('/empresas/transacao-pgfn')->assertOk()
            ->assertSee('O que é transação tributária')
            ->assertSee('Transação e parcelamento comum: a diferença')
            ->assertSee('As condições dependem de cada empresa')
            ->assertSee('Trabalho junto com o contador')
            ->assertSee('"letra":"C"', false);
    }

    public function test_ref_do_whatsapp_vale_no_site_todo(): void
    {
        $this->get('/')->assertOk()->assertSee('"letra":"H"', false)->assertSee('[Ref: ', false);
        $this->get('/contato')->assertOk()->assertSee('"letra":"S"', false);
        $this->get('/empresas/advocacia-tributaria')->assertSee('"letra":"A"', false);
    }

    public function test_tags_do_google_so_com_os_ids_e_com_consentimento_negado_antes(): void
    {
        config(['site.ga4_id' => null, 'site.google_ads_id' => null]);
        $this->get('/')->assertDontSee('googletagmanager.com/gtag/js', false);

        config(['site.ga4_id' => 'G-TESTE123', 'site.google_ads_id' => 'AW-999']);
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('googletagmanager.com/gtag/js?id=G-TESTE123', $html);
        $this->assertStringContainsString("'clique_no_whatsapp'", $html);
        $this->assertLessThan(strpos($html, 'gtag(\'config\''), strpos($html, "gtag('consent', 'default'"));
    }

    public function test_painel_exige_login_e_exporta_csv_do_google_ads(): void
    {
        $this->get('/painel/cliques-whatsapp')->assertRedirect('/login');

        DB::table('cliques_whatsapp')->insert([
            ['codigo' => 'K7Q2', 'pagina' => 'A', 'palavra' => 'x', 'grupo' => '1', 'gclid' => 'Cj0abc', 'created_at' => '2026-12-10 13:00:00'],
            ['codigo' => 'ZZZZ', 'pagina' => 'A', 'palavra' => 'x', 'grupo' => '1', 'gclid' => null, 'created_at' => '2026-12-10 13:00:00'],
        ]);
        $user = \App\Models\User::factory()->create();

        $this->actingAs($user)->get('/painel/cliques-whatsapp?codigos=k7q2')->assertOk()->assertSee('Cj0abc');

        $csv = $this->actingAs($user)->get('/painel/cliques-whatsapp/exportar?codigos=K7Q2,ZZZZ')->assertOk()->getContent();
        $this->assertStringContainsString("Google Click ID,Conversion Name,Conversion Time", $csv);
        $this->assertStringContainsString('Cj0abc,Conversa qualificada,2026-12-10 10:01:00,,BRL', $csv);
        $this->assertStringNotContainsString('ZZZZ', $csv);
    }
}
