<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Cliques no WhatsApp das páginas de destino dos anúncios. O código curto vai no fim da
// mensagem ([Ref: A-palavra K7Q2]); com ele, quem atende acha o gclid aqui e a conversa
// qualificada pode ser importada no Google Ads.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliques_whatsapp', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 8)->index();
            $table->string('pagina', 2);
            $table->string('palavra', 120)->nullable();
            $table->string('grupo', 30)->nullable();
            $table->string('gclid', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliques_whatsapp');
    }
};
