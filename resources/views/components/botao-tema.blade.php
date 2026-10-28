{{-- Botão que alterna entre tema escuro e claro e lembra a escolha --}}
<button type="button" title="Alternar tema claro/escuro" aria-label="Alternar tema"
        onclick="localStorage.setItem('tema', document.documentElement.classList.toggle('claro') ? 'claro' : 'escuro')"
        {{ $attributes->merge(['class' => 'rounded-md px-2 py-1 text-xl leading-none text-branco hover:bg-branco/10']) }}>
    ◐
</button>