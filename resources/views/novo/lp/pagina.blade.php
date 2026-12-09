{{-- Página de destino de anúncio (config/landing.php). Fora do sitemap e com noindex:
     serve a quem chega pelo anúncio, sem disputar com /advocacia-tributaria na busca.
     Os blocos de cada página ficam em novo/lp/{slug}.blade.php. A mensagem do WhatsApp
     com [Ref: ...] e o registro do clique valem para o site todo
     (novo/partials/whatsapp-ref.blade.php, incluído no layout). --}}
<x-novo.pagina :titulo="$lp['titulo']" :descricao="$lp['descricao']" :titulo-aba="$lp['titulo_aba']"
    robots="noindex, follow" :canonical="route('lp', $lp['slug'])"
    imagem="assets/images/banner-sobre-nos.jpg">

    @include('novo.lp.'.$lp['slug'])

    {{-- Botão fixo no celular: sempre visível --}}
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white/95 p-3 backdrop-blur md:hidden">
        <x-link-whatsapp rel="nofollow"
            class="flex w-full items-center justify-center gap-2.5 rounded-full bg-[#1f9d55] px-6 py-3.5 font-semibold text-white">
            <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Falar pelo WhatsApp
        </x-link-whatsapp>
    </div>
    <div class="h-20 md:hidden" aria-hidden="true"></div>

</x-novo.pagina>
