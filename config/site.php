<?php

return [
    'social_icons' => [
        [
            'name' => 'instagram',
            'url' => 'https://www.instagram.com/cassiasouza.tributarista/',
            'icon_class' => 'fa-brands fa-instagram social-networks',
        ],
        [
            'name' => 'tiktok',
            'url' => 'https://www.tiktok.com/@cassiasouza.tributarista',
            'icon_class' => 'fa-brands fa-tiktok social-networks',
        ],
        [
            'name' => 'linkedin',
            'url' => 'https://www.linkedin.com/in/cassiasouzaadv/',
            'icon_class' => 'fa-brands fa-linkedin social-networks',
        ],
        [
            'name' => 'facebook',
            'url' => 'https://www.facebook.com/cassiasouzaadvocaciatributaria',
            'icon_class' => 'fa-brands fa-facebook social-networks',
        ],
    ],
    // Página do escritório (as demais redes são perfis da Cassia); usada no schema do escritório
    'facebook' => 'https://www.facebook.com/cassiasouzaadvocaciatributaria',
    // Perfil da Empresa no Google: link de compartilhamento (para pessoas) e o endereço
    // pelo identificador fixo do Knowledge Graph (para o schema; não muda se o nome mudar)
    'google_perfil' => 'https://share.google/HL4Ed2SfsSwpYQNgN',
    'google_kgmid' => 'https://www.google.com/search?kgmid=/g/11vsywwnbf',
    // Abre direto a janela de avaliar o perfil
    'google_avaliar' => 'https://g.page/r/CdT_NGvxISczEBM/review',
    'whatsapp' => '(11) 99738-8186',
    'whatsapp_link' => 'https://api.whatsapp.com/send?phone=5511997388186&text=Olá,%20Cassia%20Souza%20Advocacia%20Tributária!%0A%0ATenho%20interesse%20em%20seus%20serviços%20advocatícios%20⚖️',
    'razao_social' => 'Cassia Souza Sociedade Individual de Advocacia',
    // Sem o número de inscrição: decisão do escritório de não publicá-lo
    'oab' => 'OAB/SP',
    'advogada_responsavel' => 'Cassia Souza',
    'cnpj' => '57.078.276/0001-00',
    // Tags do Google no site todo (novo/partials/whatsapp-ref). IDs públicos: GA4 "Cassia Souza
    // Advocacia" (fluxo do site, não o do blog) e a conta do Google Ads. Vazio no .env desliga.
    // GA4 recebe o evento clique_no_whatsapp; o rótulo do Ads é opcional (conversão direta).
    'ga4_id' => env('GA4_ID', 'G-D5YWLK5C8S'),
    'google_ads_id' => env('GOOGLE_ADS_ID', 'AW-16605623083'),
    'google_ads_whatsapp_label' => env('GOOGLE_ADS_WHATSAPP_LABEL'),
];

