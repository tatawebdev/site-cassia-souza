{{-- Bloco comum às páginas de destino: quem atende, inscrição e aviso contra golpe --}}
    <section aria-labelledby="cassia-titulo" class="bg-white py-[clamp(56px,7vw,96px)]">
        <div class="cs-wrap grid items-center gap-12 md:grid-cols-[320px_1fr] lg:gap-16">
            <picture class="contents">
                <source type="image/webp" srcset="/assets/img/cassia-640.webp 640w" sizes="320px">
                <img src="/assets/img/sobrenos.png" alt="Cassia Souza, advogada tributarista" width="1080" height="1080" loading="lazy"
                    class="mx-auto block aspect-square h-auto w-full max-w-[320px] rounded-2xl object-cover object-[55%_30%]">
            </picture>
            <div>
                <h2 id="cassia-titulo" class="font-display text-[clamp(30px,3.4vw,44px)] font-semibold leading-[1.08] tracking-[-0.015em] text-plum-night">
                    Quem atende
                </h2>
                <dl class="mt-7 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                    <div><dt class="text-sm text-ink-soft">Advogada responsável</dt><dd class="mt-1 font-semibold text-plum-night">{{ config('site.advogada_responsavel') }}</dd></div>
                    <div><dt class="text-sm text-ink-soft">Inscrição</dt><dd class="mt-1 font-semibold text-plum-night">{{ config('site.oab') }}</dd></div>
                    <div><dt class="text-sm text-ink-soft">Escritório</dt><dd class="mt-1 font-semibold text-plum-night">{{ config('site.razao_social') }}</dd></div>
                    <div><dt class="text-sm text-ink-soft">CNPJ</dt><dd class="mt-1 font-semibold text-plum-night">{{ config('site.cnpj') }}</dd></div>
                    <div><dt class="text-sm text-ink-soft">Sede</dt><dd class="mt-1 font-semibold text-plum-night">Suzano, SP</dd></div>
                    <div><dt class="text-sm text-ink-soft">Atendimento</dt><dd class="mt-1 font-semibold text-plum-night">Segunda a sexta, das 9h às 17h</dd></div>
                </dl>
                <p class="mt-7 text-[15px] leading-relaxed text-ink-soft">
                    A inscrição pode ser conferida no
                    <a href="https://cna.oab.org.br/" target="_blank" rel="noopener" class="font-semibold text-plum underline underline-offset-4">Cadastro Nacional dos Advogados</a>,
                    pelo nome da advogada. Não enviamos boletos nem links de cobrança por mensagem.
                    <a href="{{ route('privacy') }}" class="underline underline-offset-4">Política de privacidade</a>.
                </p>
            </div>
        </div>
    </section>

