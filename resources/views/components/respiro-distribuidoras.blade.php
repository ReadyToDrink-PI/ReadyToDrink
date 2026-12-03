{{-- Bloco "Por trás de cada drink..." + Distribuidoras. Estilos em resources/css/home.css. --}}
<section id="respiro">
    <h2>Por trás de cada drink, existe uma história.</h2>
    <p>Do clássico ao contemporâneo, o universo das bebidas está sempre se reinventando. Novos ingredientes, combinações e formas de preparo ampliam as possibilidades, incluindo alternativas sem álcool para diferentes preferências e ocasiões.</p>
</section>


{{-- ================= DISTRIBUIDORAS ================= --}}
@php
    // Logos em public/img/home/Distribuidoras.
    $distribuidoras = [
        ['arquivo' => 'aurora 1.svg', 'nome' => 'Aurora'],
        ['arquivo' => 'baden_baden 1.svg', 'nome' => 'Baden Baden'],
        ['arquivo' => 'cantu 1.svg', 'nome' => 'Cantu'],
        ['arquivo' => 'evino 1.svg', 'nome' => 'Evino'],
        ['arquivo' => 'grand_cru 1.svg', 'nome' => 'Grand Cru'],
        ['arquivo' => 'imigrantes 1.svg', 'nome' => 'Imigrantes'],
        ['arquivo' => 'salton 1.svg', 'nome' => 'Salton'],
        ['arquivo' => 'tenda 1.svg', 'nome' => 'Tenda'],
        ['arquivo' => 'wals 1.svg', 'nome' => 'Wals'],
        ['arquivo' => 'zahil 1.svg', 'nome' => 'Zahil'],
    ];
@endphp

<section class="distribuidoras">
    <h2>Distribuidoras</h2>

    <div class="distrIcons">
        @foreach ($distribuidoras as $distribuidora)
            <img src="{{ asset('img/home/Distribuidoras/' . rawurlencode($distribuidora['arquivo'])) }}"
                 alt="{{ $distribuidora['nome'] }}">
        @endforeach
    </div>
</section>
