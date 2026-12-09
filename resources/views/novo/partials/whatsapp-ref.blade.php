{{-- Origem de cada conversa no WhatsApp, no site todo (incluído no fim do layout).
     Modelo de acompanhamento no Google Ads: {lpurl}?grp={adgroupid}&kw={keyword}; o gclid
     vem da tag automática. O script guarda isso no navegador por 90 dias, acrescenta
     "[Ref: <letra>-<palavra> <código>]" à mensagem de todo link de WhatsApp da página
     (botões, flutuante, aviso de saída) e, no clique, grava código + gclid em
     cliques_whatsapp (LandingController::clique). Letra: a da página de destino
     (config/landing.php), H na home e S nas demais páginas.
     Na página de destino a mensagem é a dela; nas outras, a padrão do site. --}}
@php
    $lpAtual = $lpAtual ?? null;
    $letra = $lpAtual['letra'] ?? (request()->routeIs('inicio') ? 'H' : 'S');
    $mensagem = $lpAtual['mensagem']
        ?? "Olá, Cassia Souza Advocacia Tributária!\n\nTenho interesse em seus serviços advocatícios ⚖️";
    $adsId = config('site.google_ads_id');
    $adsLabel = config('site.google_ads_whatsapp_label');
    $ga4Id = config('site.ga4_id');
    $dados = ['letra' => $letra, 'mensagem' => $mensagem, 'fone' => '55'.preg_replace('/\D/', '', config('site.whatsapp'))];
    $adsConversao = $adsId && $adsLabel ? $adsId.'/'.$adsLabel : null;
@endphp
@if ($adsId || $ga4Id)
    {{-- Consent Mode: tudo negado até a escolha no aviso de cookies (cookies.js chama
         gtag('consent', 'update') ao escolher; o cookie cs_consentimento "1|1" já aceito
         vale desde o início da página). --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        window.gtag = window.gtag || function () { dataLayer.push(arguments); };
        gtag('consent', 'default', { analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', wait_for_update: 500 });
        if (/(?:^|; )cs_consentimento=1(?:%7C|\|)1/.test(document.cookie)) {
            gtag('consent', 'update', { analytics_storage: 'granted', ad_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted' });
        }
        gtag('js', new Date());
        @if ($ga4Id) gtag('config', @json($ga4Id)); @endif
        @if ($adsId) gtag('config', @json($adsId)); @endif
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id ?: $adsId }}"></script>
@endif
<script>
    (function () {
        var P = @json($dados);
        var ADS = @json($adsConversao);
        var CHAVE = 'cs-lp-anuncio', DIAS = 90 * 864e5;
        var q = new URLSearchParams(location.search);
        var s = null;
        try { s = JSON.parse(localStorage.getItem(CHAVE)); } catch (e) {}
        if (!s || Date.now() - (s.t || 0) > DIAS) s = null;

        var kw = q.get('kw') || q.get('utm_term') || '';
        var grp = q.get('grp') || '';
        var gclid = q.get('gclid') || q.get('gbraid') || q.get('wbraid') || '';
        if (kw || grp || gclid || !s) {
            var letras = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789', codigo = '';
            for (var i = 0; i < 4; i++) codigo += letras.charAt(Math.floor(Math.random() * letras.length));
            s = { kw: kw, grp: grp, gclid: gclid, codigo: codigo, t: Date.now() };
            try { localStorage.setItem(CHAVE, JSON.stringify(s)); } catch (e) {}
        }

        var slug = (s.kw || 'direto').normalize('NFD').replace(/[̀-ͯ]/g, '')
            .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 40);
        var ref = P.letra + '-' + slug + ' ' + s.codigo;
        var href = 'https://api.whatsapp.com/send?phone=' + P.fone + '&text=' +
            encodeURIComponent(P.mensagem + '\n\n[Ref: ' + ref + ']');

        function ehWhats(a) { return a && /api\.whatsapp\.com\/send|wa\.me\/|web\.whatsapp\.com\/send/.test(a.href); }
        function trocar() {
            document.querySelectorAll('a[href]').forEach(function (a) { if (ehWhats(a)) a.href = href; });
        }
        trocar();
        document.addEventListener('DOMContentLoaded', trocar);

        // Registro uma vez por página aberta (o evento do GA4 também)
        var enviado = false;
        document.addEventListener('click', function (ev) {
            var a = ev.target.closest && ev.target.closest('a[href]');
            if (!ehWhats(a)) return;
            a.href = href;
            if (enviado) return;
            enviado = true;
            var f = new FormData();
            f.append('codigo', s.codigo); f.append('pagina', P.letra);
            f.append('palavra', s.kw); f.append('grupo', s.grp); f.append('gclid', s.gclid);
            if (navigator.sendBeacon) navigator.sendBeacon(@json(route('lp.clique', [], false)), f);
            if (window.gtag) {
                // GA4: evento importado no Google Ads como conversão secundária "Clique no WhatsApp"
                gtag('event', 'clique_no_whatsapp', { pagina: P.letra, ref: ref });
                if (ADS) gtag('event', 'conversion', { send_to: ADS });
            }
        }, true);
    })();
</script>
