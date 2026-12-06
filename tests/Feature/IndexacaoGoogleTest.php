<?php

namespace Tests\Feature;

use App\Models\IndexedPage;
use App\Services\GoogleIndexingService;
use App\Services\IndexacaoGoogle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Tests\TestCase;

class IndexacaoGoogleTest extends TestCase
{
    use RefreshDatabase;

    /** Serviço falso: 'ok', 'erro' ou 'limite' (cota esgotada depois de $cota envios) */
    private function fake(string $modo = 'ok', int $cota = PHP_INT_MAX): object
    {
        $fake = new class($modo, $cota) extends GoogleIndexingService {
            public array $enviadas = [];

            public function __construct(private string $modo, private int $cota) {}

            public function notifyUrlUpdate(string $url): bool
            {
                $this->ultimoErro = null;
                if ($this->modo === 'limite' && count($this->enviadas) >= $this->cota) {
                    $this->ultimoErro = new RuntimeException('Quota exceeded for quota metric', 429);

                    return false;
                }
                if ($this->modo === 'erro') {
                    $this->ultimoErro = new RuntimeException('Permission denied');

                    return false;
                }
                $this->enviadas[] = $url;

                return true;
            }
        };

        $this->app->instance(GoogleIndexingService::class, $fake);

        return $fake;
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google_indexing.enabled' => true, 'services.google_indexing.base_url' => 'https://cassiasouzaadvocacia.com.br']);
        Cache::flush();
    }




    public function test_comando_para_no_limite_e_continua_de_onde_parou(): void
    {
        $fake = $this->fake('limite', 3);

        $this->artisan('google:indexing-sync')->expectsOutputToContain('Limite diário do Google atingido depois de 3 envios')->assertSuccessful();
        $this->assertSame(3, IndexedPage::whereNotNull('indexed_at')->count());

        // Próxima execução (cota renovada): envia só o que faltou
        $fake = $this->fake();
        $this->artisan('google:indexing-sync')->assertSuccessful();
        $this->assertCount(5 + count(config('servicos')) - 3, $fake->enviadas);
    }


    public function test_limite_por_rodada_e_erro_comum(): void
    {
        $fake = $this->fake();
        $this->artisan('google:indexing-sync --limite=2')->assertSuccessful();
        $this->assertCount(2, $fake->enviadas);

        $this->fake('erro');
        $this->artisan('google:indexing-sync')->assertFailed();
        $this->assertSame('Permission denied', IndexedPage::whereNull('indexed_at')->first()->last_error);
    }
}
