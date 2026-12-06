<?php

namespace App\Console\Commands;

use App\Models\IndexedPage;
use App\Services\IndexacaoGoogle;
use App\Services\Sitemap;
use Illuminate\Console\Command;

/**
 * Envia ao Google (Indexing API) as páginas do sitemap que ainda não foram enviadas,
 * até acabar a cota diária. Quando a cota acaba, para; sem pausa:
 * rodando de novo (ou no próximo deploy), tenta e continua de onde parou.
 *
 * Uso manual e raro: a Indexing API é oficialmente só para vagas de emprego e lives,
 * e todo envio passa pela detecção de spam do Google. Não roda mais no deploy.
 */
class GoogleIndexingSync extends Command
{
    protected $signature = 'google:indexing-sync
        {--force : Reenvia mesmo as URLs já marcadas como indexadas}
        {--limite= : Envia no máximo esta quantidade nesta rodada}';

    protected $description = 'Envia para a Google Indexing API as páginas do sitemap ainda não indexadas (até a cota diária), registrando o resultado em indexed_pages';

    public function handle(IndexacaoGoogle $indexacao, Sitemap $sitemap): int
    {
        if (! config('services.google_indexing.enabled')) {
            $this->warn('Google Indexing desativado (GOOGLE_INDEXING_ENABLED=false). Nada enviado.');

            return Command::SUCCESS;
        }

        $r = $this->enviarPendentes($indexacao, $sitemap, (bool) $this->option('force'), (int) $this->option('limite'));

        return $r['falhas'] > 0 ? Command::FAILURE : Command::SUCCESS;
    }

    /**
     * Envia as páginas do sitemap ainda não enviadas.
     *
     * @return array{ok: int, falhas: int, limite: bool}
     */
    private function enviarPendentes(IndexacaoGoogle $indexacao, Sitemap $sitemap, bool $force, int $limite): array
    {
        // Mesma lista do sitemap: institucionais + páginas de SEO liberadas, no domínio de produção
        $urls = collect(Sitemap::institucionais())
            ->concat($sitemap->paginasSeo()->pluck('url'))
            ->map(fn ($url) => $indexacao->url($url))
            ->unique()->values();

        $feitas = $force ? collect() : IndexedPage::whereIn('url', $urls)->whereNotNull('indexed_at')->pluck('url');
        $pendentes = $urls->diff($feitas)->values();
        if ($limite) {
            $pendentes = $pendentes->take($limite);
        }

        $this->info(sprintf('%d páginas no sitemap, %d já enviadas, %d para enviar agora.', $urls->count(), $feitas->count(), $pendentes->count()));

        $ok = 0;
        $falhas = 0;
        foreach ($pendentes as $url) {
            $resultado = $indexacao->enviar($url);

            if ($resultado === IndexacaoGoogle::OK) {
                $ok++;
                $this->line("  OK   {$url}");

                continue;
            }

            if ($resultado === IndexacaoGoogle::LIMITE) {
                $restantes = $urls->count() - $feitas->count() - $ok;
                $this->newLine();
                $this->warn("Limite diário do Google atingido depois de {$ok} envios. Faltam {$restantes} páginas; a próxima execução tenta de novo.");

                return ['ok' => $ok, 'falhas' => $falhas, 'limite' => true];
            }

            $falhas++;
            $this->error(" FALHA {$url}");
        }

        $this->newLine();
        $this->info("Concluído: {$ok} enviadas, {$falhas} falharam, {$feitas->count()} já tinham sido enviadas.");

        return ['ok' => $ok, 'falhas' => $falhas, 'limite' => false];
    }
}
