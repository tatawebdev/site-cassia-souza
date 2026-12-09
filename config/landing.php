<?php

// Páginas de destino dos anúncios do Google Ads (uma por grupo de anúncios).
// A rota é /empresas/{slug}; a mensagem vai pré-preenchida no WhatsApp e recebe no
// fim o código [Ref: ...] montado pelo script da página (ver novo/lp/pagina.blade.php).
// Regras da OAB (Provimento 205/2021): sem depoimentos, resultados, promessas ou selos.
// Textos sem travessão e com "Cassia" sem acento, como no resto do site.

return [
    'advocacia-tributaria' => [
        'letra' => 'A',
        'titulo' => 'Advocacia tributária para empresas (CNPJ)',
        'titulo_aba' => 'Advogado tributário para empresas (CNPJ) | Cassia Souza Advocacia Tributária',
        'descricao' => 'Atendemos somente empresas. Sede em Suzano (SP) e atendimento online para todo o Brasil, com o primeiro contato pelo WhatsApp.',
        'mensagem' => 'Olá! Tenho uma empresa (CNPJ) e gostaria de falar sobre uma questão tributária.',
    ],
    'execucao-fiscal' => [
        'letra' => 'B',
        'titulo' => 'Execução fiscal e dívida ativa de empresas',
        'titulo_aba' => 'Advogado para execução fiscal de empresas | Cassia Souza Advocacia Tributária',
        'descricao' => 'Defesa jurídica para empresas (CNPJ) com débitos em dívida ativa ou cobrados em execução fiscal. Sede em Suzano (SP) e atendimento online.',
        'mensagem' => 'Olá! Minha empresa (CNPJ) tem uma questão de dívida ativa ou execução fiscal.',
    ],
    'transacao-pgfn' => [
        'letra' => 'C',
        'titulo' => 'Transação e parcelamento na PGFN para empresas',
        'titulo_aba' => 'Advogado para transação tributária na PGFN | Cassia Souza Advocacia Tributária',
        'descricao' => 'Análise jurídica dos editais de transação e das modalidades de parcelamento da PGFN para os débitos federais da sua empresa (CNPJ).',
        'mensagem' => 'Olá! Gostaria de saber sobre transação ou parcelamento na PGFN para minha empresa.',
    ],
];
