<?php

namespace App\Services;

use App\Models\SeoPagina;
use Illuminate\Support\Collection;

/**
 * Endereços do sitemap: as páginas institucionais e as páginas de SEO principais.
 */
class Sitemap
{
    /** Home, sobre, serviços, contato, privacidade e uma página por serviço */
    public static function institucionais(): array
    {
        $urls = [route('inicio'), route('sobre'), route('servicos'), route('contato'), route('privacy')];

        foreach (config('servicos') as $servico) {
            $urls[] = route($servico['route']);
        }

        return $urls;
    }

    /**
     * Páginas de SEO no sitemap: a do termo principal, uma por cidade atendida
     * (Alto Tietê e capitais) e as escritas à mão com texto próprio. As outras páginas
     * de cidade continuam no ar, mas fora do sitemap (o Google já as conhece).
     *
     * @return Collection<int, array{url: string, lastmod: \Illuminate\Support\Carbon}>
     */
    public function paginasSeo(): Collection
    {
        $seo = app(PaginaSeo::class);
        $termo = $seo->termo(PaginaSeo::TERMO_CIDADE);
        if (! $termo) {
            return collect();
        }

        $editadas = SeoPagina::whereNotNull('indexar')->with('termo', 'localidade')->get();
        $bloqueadas = $editadas->where('indexar', false)
            ->map(fn ($p) => $p->seo_termo_id.'-'.$p->seo_localidade_id)->flip();

        $paginas = collect([['url' => $seo->url($termo->slug), 'lastmod' => $termo->updated_at]]);

        foreach ($seo->cidadesAtendidas() as $local) {
            if (! isset($bloqueadas[$termo->id.'-'.$local->id])) {
                $paginas->put($termo->id.'-'.$local->id, ['url' => $seo->url($termo->slug, $local->slug), 'lastmod' => max($termo->updated_at, $local->updated_at)]);
            }
        }

        foreach ($editadas as $pagina) {
            if ($pagina->indexar && $pagina->termo?->ativo && ! $pagina->termo->canonical && $pagina->localidade && $seo->temTextoProprio($pagina)) {
                $paginas->put($pagina->seo_termo_id.'-'.$pagina->seo_localidade_id, [
                    'url' => $seo->url($pagina->termo->slug, $pagina->localidade->slug),
                    'lastmod' => max($pagina->termo->updated_at, $pagina->localidade->updated_at, $pagina->updated_at),
                ]);
            }
        }

        return $paginas->values();
    }
}
