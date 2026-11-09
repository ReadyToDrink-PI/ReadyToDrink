{{-- Bloco "Por trás de cada drink..." + Distribuidoras. Uso: <x-respiro-distribuidoras /> --}}
<section class="relative mx-auto my-8 flex w-[95%] max-w-5xl flex-col items-start gap-4 border border-branco/40 bg-[url('/img/placeholder.svg')] bg-cover bg-center p-6 before:absolute before:inset-0 before:bg-preto/60 sm:flex-row sm:items-center sm:gap-8">
    <h2 class="relative flex-1 font-cinzel text-xl">Por trás de cada drink, existe uma história.</h2>
    <p class="relative flex-1 text-sm leading-7">Do clássico ao contemporâneo, o universo das bebidas está sempre se reinventando. Novos ingredientes, combinações e formas de preparo ampliam as possibilidades, incluindo alternativas sem álcool para diferentes preferências e ocasiões.</p>
</section>


{{-- ================= DISTRIBUIDORAS ================= --}}
<section class="mx-auto mb-10 mt-12 w-[95%] max-w-5xl border border-branco/40 p-5">
    <h2 class="-mt-10 mb-4 ml-auto w-fit bg-preto pl-3 font-cinzel text-2xl">Distribuidoras</h2>

    <div class="grid grid-cols-3 gap-4 sm:grid-cols-5">
        @foreach (range(1, 10) as $numero)
            <img src="{{ asset('img/placeholder.svg') }}" alt="Distribuidora {{ $numero }}"
                 class="aspect-square w-full bg-neutral-300 object-contain p-2">
        @endforeach
    </div>
</section>