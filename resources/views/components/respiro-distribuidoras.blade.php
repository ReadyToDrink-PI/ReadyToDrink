{{-- Bloco "Por trás de cada drink..." + Distribuidoras. Estilos em resources/css/home.css. --}}
<section id="respiro">
    <h2>Por trás de cada drink, existe uma história.</h2>
    <p>Do clássico ao contemporâneo, o universo das bebidas está sempre se reinventando. Novos ingredientes, combinações e formas de preparo ampliam as possibilidades, incluindo alternativas sem álcool para diferentes preferências e ocasiões.</p>
</section>


{{-- ================= DISTRIBUIDORAS ================= --}}
<section class="distribuidoras">
    <h2>Distribuidoras</h2>

    <div class="distrIcons">
        @foreach (range(1, 10) as $numero)
            <img src="{{ asset('img/placeholder.svg') }}" alt="Distribuidora {{ $numero }}">
        @endforeach
    </div>
</section>
