{{-- Transição entre páginas: a tela escurece e a taça vai enchendo antes de navegar --}}
<div id="transicao-pagina" class="transicao-pagina" aria-hidden="true">
    <div class="transicao-conteudo">
        <svg class="transicao-taca" viewBox="0 0 120 170" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <clipPath id="transicao-taca-boca">
                    <path d="M27 22C27 68 39 93 60 98C81 93 93 68 93 22Z" />
                </clipPath>
                <linearGradient id="transicao-liquido-cor" x1="60" y1="20" x2="60" y2="100" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#D4141F" />
                    <stop offset="1" stop-color="#69000B" />
                </linearGradient>
            </defs>

            <g clip-path="url(#transicao-taca-boca)">
                <rect class="transicao-liquido" x="24" y="20" width="72" height="82" fill="url(#transicao-liquido-cor)" />
            </g>

            {{-- Contorno e brilho da taça --}}
            <path d="M27 22C27 68 39 93 60 98C81 93 93 68 93 22" stroke="white" stroke-opacity=".8" stroke-width="2.4" stroke-linecap="round" />
            <path d="M36 31C34 56 41 77 52 87" stroke="white" stroke-opacity=".18" stroke-width="3" stroke-linecap="round" />
            <path d="M60 98V145" stroke="white" stroke-opacity=".8" stroke-width="2.4" stroke-linecap="round" />
            <path d="M35 150C45 155 75 155 85 150" stroke="white" stroke-opacity=".8" stroke-width="2.4" stroke-linecap="round" />
        </svg>

        <p class="transicao-legenda" data-transicao-legenda>Preparando o próximo gole</p>
    </div>
</div>
