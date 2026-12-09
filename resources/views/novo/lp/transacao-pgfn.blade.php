{{-- Página C: transação e parcelamento na PGFN (o restante vem de novo/lp/pagina.blade.php) --}}

    {{-- 1. O que é transação --}}
    <section aria-labelledby="transacao-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <h2 id="transacao-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                O que é transação tributária
            </h2>
            <div class="space-y-5 text-[17px] leading-relaxed">
                <p>
                    A transação é um acordo entre a empresa e a União para regularizar débitos inscritos em dívida
                    ativa. A Procuradoria-Geral da Fazenda Nacional (PGFN) publica editais com as modalidades
                    disponíveis, os prazos de adesão e os critérios de cada uma.
                </p>
                <p>
                    Os editais mudam ao longo do ano. Por isso, a primeira etapa é verificar quais estão abertos e em
                    quais a empresa se enquadra.
                </p>
                <x-link-whatsapp rel="nofollow"
                class="mt-10 inline-flex items-center gap-2.5 rounded-full bg-[#1f9d55] px-7 py-4 font-semibold text-white transition hover:bg-[#178246]">
                <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Falar pelo WhatsApp
            </x-link-whatsapp>
            </div>
        </div>
    </section>

    {{-- 2. Transação x parcelamento --}}
    <section aria-labelledby="diferenca-titulo" class="bg-paper py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <h2 id="diferenca-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Transação e parcelamento comum: a diferença
            </h2>
            <div class="mt-10 grid gap-x-10 gap-y-9 md:grid-cols-2">
                <div class="border-t-2 border-plum pt-5">
                    <h3 class="font-display text-2xl font-semibold leading-tight text-plum-night">Parcelamento comum</h3>
                    <p class="mt-3 text-[17px] leading-relaxed text-ink-soft">Divide o débito em parcelas, nas regras gerais da lei, sem análise da situação da empresa.</p>
                </div>
                <div class="border-t-2 border-plum pt-5">
                    <h3 class="font-display text-2xl font-semibold leading-tight text-plum-night">Transação</h3>
                    <p class="mt-3 text-[17px] leading-relaxed text-ink-soft">Segue as condições de um edital ou de uma proposta individual, que levam em conta a capacidade de pagamento da empresa e o tipo de débito.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Condições --}}
    <section aria-labelledby="condicoes-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <h2 id="condicoes-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                As condições dependem de cada empresa
            </h2>
            <div class="space-y-5 text-[17px] leading-relaxed">
                <p>
                    Prazos, entrada e eventuais descontos variam conforme o edital, o valor e a natureza dos débitos e
                    a capacidade de pagamento que a PGFN atribui à empresa. Não é possível dizer de antemão quais
                    condições se aplicam sem analisar o caso.
                </p>
                <p>
                    A análise mostra se vale aderir a um edital, pedir uma transação individual ou seguir com o
                    parcelamento comum.
                </p>
            </div>
        </div>
    </section>

    {{-- 4. Junto com o contador --}}
    <section aria-labelledby="contador-titulo" class="bg-paper py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <h2 id="contador-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Trabalho junto com o contador
            </h2>
            <div class="space-y-5 text-[17px] leading-relaxed">
                <p>
                    O contador conhece os números da empresa; a advogada cuida da análise jurídica dos editais, da
                    adesão e das obrigações que a transação cria. Os dados que a contabilidade já tem são a base do
                    trabalho, sem substituir o contador.
                </p>
                <x-link-whatsapp rel="nofollow"
                class="mt-10 inline-flex items-center gap-2.5 rounded-full bg-[#1f9d55] px-7 py-4 font-semibold text-white transition hover:bg-[#178246]">
                <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Falar pelo WhatsApp
            </x-link-whatsapp>
            </div>
        </div>
    </section>

    {{-- 5. Identificação --}}
    @include('novo.lp.identificacao')
