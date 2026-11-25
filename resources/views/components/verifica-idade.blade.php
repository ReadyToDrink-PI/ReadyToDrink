{{--
    Aviso de idade para visitantes em páginas de bebida alcoólica.
    Sim/Não ficam salvos no cookie maior18 (lido pelo servidor).
--}}
<div x-data="{ aberto: true }" x-show="aberto" style="display:none"
     class="fixed inset-0 z-[60] flex items-center justify-center bg-preto/95 p-4">

    <div class="cartao w-full max-w-md text-center">
        <h2 class="titulo-cartao">Você tem 18 anos ou mais?</h2>

        <p class="mt-3 text-sm text-branco/70">
            Esta bebida é alcoólica e destinada apenas a maiores de idade.
        </p>

        <div class="mt-6 flex flex-wrap justify-center gap-3">
            <button type="button" class="btn-vermelho"
                    @click="document.cookie = 'maior18=sim; path=/; max-age=31536000; samesite=Lax'; aberto = false">Sim, tenho 18+</button>

            <button type="button" class="btn-contorno"
                    @click="document.cookie = 'maior18=nao; path=/; max-age=31536000; samesite=Lax'; window.history.length > 1 ? window.history.back() : window.location.href = '/'">Não</button>
        </div>
    </div>
</div>
