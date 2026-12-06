<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Sem efeito: as páginas de cidade continuam no ar como estão (decisão de 06/12/2026).
    // O que mudou foi só o sitemap, os links entre páginas e o fim do envio à Indexing API.
    public function up(): void {}

    public function down(): void {}
};
