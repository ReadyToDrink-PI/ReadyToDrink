{{--
    Janela "Você tem 18 anos ou mais?" para visitantes.
    Sim -> guarda no navegador (localStorage) e não pergunta de novo.
    Não -> sai do site.
--}}
<div x-data="{ aberto: localStorage.getItem('maior18') !== 'sim' }" x-show="aberto" style="display:none"
     class="fixed inset-0 z-[60] flex items-center justify-center bg-preto/95 p-4">

    <div class="cartao w-full max-w-md text-center">
        <h2 class="titulo-cartao">Você tem 18 anos ou mais?</h2>

        <p class="mt-3 text-sm text-branco/70">
            Este site vende bebidas alcoólicas e é destinado apenas a maiores de idade.
        </p>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <button type="button" class="btn-vermelho"
                    @click="localStorage.setItem('maior18', 'sim'); aberto = false">Sim, tenho 18+</button>

            <button type="button" class="btn-contorno"
                    @click="window.location.href = 'https://www.google.com'">Não</button>
        </div>
    </div>
</div>