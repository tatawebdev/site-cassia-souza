{{-- Página A: blocos (o restante vem de novo/lp/pagina.blade.php) --}}
    {{-- 1. Para quem é --}}
    <section aria-labelledby="quem-atendemos-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <h2 id="quem-atendemos-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Só atendemos empresas
            </h2>
            <p class="mt-5 max-w-[40em] text-[17px] leading-relaxed">
                O escritório cuida de questões tributárias de pessoas jurídicas (CNPJ): do pequeno negócio no
                Simples Nacional à empresa com contabilidade estruturada. Não atendemos questões de pessoa física.
            </p>
            <ul class="m-0 mt-8 grid list-none gap-4 p-0 sm:grid-cols-3">
                @foreach ([
                    ['fa-building', 'Somente CNPJ'],
                    ['fa-location-dot', 'Sede em Suzano (SP)'],
                    ['fa-laptop', 'Atendimento online em todo o Brasil'],
                ] as [$icone, $texto])
                    <li class="flex items-center gap-3 rounded-xl border border-line px-5 py-4 font-semibold text-plum-night">
                        <i class="fa-solid {{ $icone }} text-gold-ink" aria-hidden="true"></i>{{ $texto }}
                    </li>
                @endforeach
            </ul>
            <x-link-whatsapp rel="nofollow"
                class="mt-10 inline-flex items-center gap-2.5 rounded-full bg-[#1f9d55] px-7 py-4 font-semibold text-white transition hover:bg-[#178246]">
                <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Falar pelo WhatsApp
            </x-link-whatsapp>
        </div>
    </section>

    {{-- 2. Áreas --}}
    <section aria-labelledby="areas-titulo" class="bg-paper py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <h2 id="areas-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Em que podemos ajudar a sua empresa
            </h2>
            <div class="mt-10 grid gap-x-10 gap-y-9 md:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Execução fiscal', 'Defesa da empresa cobrada judicialmente por débitos tributários, inclusive quando há bloqueio de contas ou penhora.'],
                    ['Dívida ativa', 'Análise dos débitos inscritos em dívida ativa da União, do Estado ou do Município e dos caminhos possíveis para cada um.'],
                    ['PGFN: transação e parcelamento', 'Verificação dos editais de transação e das modalidades de parcelamento disponíveis para os débitos federais do CNPJ.'],
                    ['Recuperação de créditos', 'Revisão de tributos pagos a mais, como PIS e COFINS de produtos monofásicos, e pedido de restituição ou compensação.'],
                    ['Planejamento tributário', 'Estudo do regime e da operação da empresa para pagar os tributos devidos dentro da lei, com previsibilidade.'],
                ] as [$titulo, $texto])
                    <div class="border-t-2 border-plum pt-5">
                        <h3 class="font-display text-2xl font-semibold leading-tight text-plum-night">{{ $titulo }}</h3>
                        <p class="mt-3 text-[17px] leading-relaxed text-ink-soft">{{ $texto }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Advogado e contador --}}
    <section aria-labelledby="contador-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
            <h2 id="contador-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Advogado e contador: o que cada um faz
            </h2>
            <div class="space-y-5 text-[17px] leading-relaxed">
                <p>
                    O contador cuida da escrituração, das declarações e do cálculo dos tributos do dia a dia.
                    O advogado tributarista entra quando a questão é jurídica: defesa em execução fiscal,
                    discussão de uma cobrança, adesão a transação com a PGFN, pedido de restituição ou a
                    segurança legal de um planejamento.
                </p>
                <p>
                    Os dois trabalhos se completam. Por isso a análise é feita junto com a contabilidade da empresa,
                    usando as informações que ela já tem, sem substituir o contador.
                </p>
            </div>
        </div>
    </section>

    {{-- 4. Primeiro contato --}}
    <section aria-labelledby="primeiro-contato-titulo" class="bg-paper py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap">
            <h2 id="primeiro-contato-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                Como é o primeiro contato
            </h2>
            <ol class="m-0 mt-10 grid list-none gap-8 p-0 md:grid-cols-3">
                @foreach ([
                    ['Você manda uma mensagem', 'Pelo WhatsApp, conte em poucas linhas o que está acontecendo com a empresa.'],
                    ['Entendemos o caso', 'Fazemos as perguntas necessárias e, se for preciso, pedimos documentos, antes de qualquer proposta.'],
                    ['Você recebe a proposta', 'Com o caso entendido, explicamos o caminho possível e enviamos a proposta de honorários.'],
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

    {{-- 5. Quem é a Cassia --}}
    @include('novo.lp.identificacao')
