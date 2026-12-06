<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Desativado em 12/2026. Liberava aos poucos milhares de páginas termo + cidade quase
 * iguais, que o Google tratou como páginas-porta (o site perdeu ~95% do tráfego).
 * Hoje só existem as páginas das cidades atendidas (ver App\Services\PaginaSeo::existe());
 * cidade nova entra escrevendo a página à mão em seo_paginas.
 */
class SeoLiberarCommand extends Command
{
    protected $signature = 'seo:liberar {--quantidade=} {--simular} {--enviar}';

    protected $description = 'Desativado: não libera mais páginas de cidade em massa';

    public function handle(): int
    {
        $this->error('seo:liberar foi desativado. Páginas de cidade em massa derrubaram o site no Google; escreva a página à mão em seo_paginas (skill paginas-seo).');

        return self::FAILURE;
    }
}
