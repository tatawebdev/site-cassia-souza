{{-- Página B: execução fiscal e dívida ativa (o restante vem de novo/lp/pagina.blade.php) --}}

    {{-- 1. O que acontece --}}
    <section aria-labelledby="divida-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <h2 id="divida-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Quando o CNPJ vai para a dívida ativa
            </h2>
            <div class="space-y-5 text-[17px] leading-relaxed">
                <p>
                    O débito tributário que não é pago nem parcelado é inscrito em dívida ativa: da União (PGFN),
                    do Estado ou do Município. A partir daí a empresa pode ter o nome protestado, perder a certidão
                    negativa e ficar impedida de participar de licitações ou de obter crédito.
                </p>
                <p>
                    O passo seguinte costuma ser a execução fiscal: o órgão cobra a dívida na Justiça, e a empresa
                    é citada para pagar ou garantir o valor em prazo curto.
                </p>
                <x-link-whatsapp rel="nofollow"
                class="mt-10 inline-flex items-center gap-2.5 rounded-full bg-[#1f9d55] px-7 py-4 font-semibold text-white transition hover:bg-[#178246]">
                <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Falar pelo WhatsApp
            </x-link-whatsapp>
            </div>
        </div>
    </section>

    {{-- 2. Bloqueio e penhora --}}
    <section aria-labelledby="bloqueio-titulo" class="bg-paper py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <h2 id="bloqueio-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Bloqueio de contas e penhora
            </h2>
            <div class="mt-10 grid gap-x-10 gap-y-9 md:grid-cols-3">
                @foreach ([
                    ['Bloqueio de contas', 'Na execução, o juiz pode determinar o bloqueio de valores nas contas da empresa pelo sistema do Banco Central.'],
                    ['Penhora de bens', 'Bens da empresa, como veículos, máquinas e imóveis, podem ser penhorados para garantir a dívida.'],
                    ['Faturamento', 'Em alguns casos, a cobrança alcança uma parte do faturamento mensal da empresa.'],
                ] as [$titulo, $texto])
                    <div class="border-t-2 border-plum pt-5">
                        <h3 class="font-display text-2xl font-semibold leading-tight text-plum-night">{{ $titulo }}</h3>
                        <p class="mt-3 text-[17px] leading-relaxed text-ink-soft">{{ $texto }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Por que precisa de advogado --}}
    <section aria-labelledby="advogado-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <h2 id="advogado-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Por que, na execução, o caso precisa de advogado
            </h2>
            <div class="space-y-5 text-[17px] leading-relaxed">
                <p>
                    A execução fiscal é um processo judicial, com prazos e regras próprias. A defesa da empresa, os
                    pedidos sobre bloqueios e penhoras e a discussão da cobrança são feitos no processo, por advogado.
                </p>
                <p>
                    Cada caso é analisado a partir dos documentos: a origem do débito, os prazos e a situação da
                    empresa. Só depois disso dá para dizer quais caminhos existem.
                </p>
            </div>
        </div>
    </section>

    {{-- 4. Etapas --}}
    <section aria-labelledby="etapas-titulo" class="bg-paper py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <h2 id="etapas-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                As etapas do atendimento
            </h2>
            <ol class="m-0 mt-10 grid list-none gap-8 p-0 md:grid-cols-4">
                @foreach ([
                    ['Primeiro contato', 'Você conta pelo WhatsApp o que chegou para a empresa: notificação, citação ou bloqueio.'],
                    ['Análise', 'Pedimos os documentos e consultamos o processo e as inscrições em dívida ativa.'],
                    ['Proposta', 'Explicamos os caminhos possíveis e enviamos a proposta de honorários.'],
                    ['Acompanhamento', 'Com o contrato assinado, atuamos no processo e mantemos a empresa informada.'],
                ] as $i => [$titulo, $texto])
                    <li>
                        <span class="font-display text-4xl font-semibold text-gold-ink">{{ $i + 1 }}</span>
                        <h3 class="mt-2 font-display text-2xl font-semibold leading-tight text-plum-night">{{ $titulo }}</h3>
                        <p class="mt-3 text-[17px] leading-relaxed text-ink-soft">{{ $texto }}</p>
                    </li>
                @endforeach
            </ol>
            <x-link-whatsapp rel="nofollow"
                class="mt-10 inline-flex items-center gap-2.5 rounded-full bg-[#1f9d55] px-7 py-4 font-semibold text-white transition hover:bg-[#178246]">
                <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Falar pelo WhatsApp
            </x-link-whatsapp>
        </div>
    </section>

    {{-- 5. Identificação e aviso contra golpe --}}
    <section aria-label="Aviso contra golpe" class="bg-white pt-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <p class="rounded-xl border-l-4 border-plum bg-paper px-6 py-5 text-[17px] leading-relaxed">
                <strong class="text-plum-night">Atenção a golpes:</strong> não enviamos boletos nem links de cobrança
                por mensagem. Débitos com a PGFN são pagos por documentos emitidos no portal Regularize, do governo.
            </p>
        </div>
    </section>
    @include('novo.lp.identificacao')
