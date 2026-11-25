<x-app-layout>
    <main class="min-h-screen bg-preto text-branco overflow-x-hidden">

        <!-- Hero / Cabeçalho com o estilo original do FAQ -->
        <section id="hero" class="relative flex flex-col items-center justify-center py-20 px-4 text-center overflow-hidden border-b border-branco/10">
            <!-- Círculos decorativos de fundo estilo wireframe -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden opacity-20">
                <div class="absolute top-10 left-12 w-16 h-16 rounded-full border border-branco"></div>
                <div class="absolute top-24 right-20 w-12 h-12 rounded-full border border-branco"></div>
                <div class="absolute bottom-6 left-1/4 w-20 h-20 rounded-full border border-branco"></div>
                <div class="absolute top-8 left-1/3 w-10 h-10 rounded-full border border-branco"></div>
                <div class="absolute bottom-10 right-1/3 w-14 h-14 rounded-full border border-branco"></div>
            </div>

            <!-- Ícones decorativos laterais -->
            <div class="absolute left-10 top-1/2 -translate-y-1/2 hidden md:flex flex-col items-center justify-center p-3 border border-branco/30 rounded-2xl">
                <svg class="w-8 h-8 text-branco" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 3H5a2 2 0 00-2 2v4a6 6 0 005 5.917V20H7v2h10v-2h-1v-5.083A6 6 0 0021 9V5a2 2 0 00-2-2zM5 9V5h14v4a4 4 0 01-4 4H9a4 4 0 01-4-4z"/></svg>
            </div>
            <div class="absolute right-10 top-1/2 -translate-y-1/2 hidden md:flex flex-col items-center justify-center p-3 border border-branco/30 rounded-2xl">
                <svg class="w-8 h-8 text-branco" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 3H5a2 2 0 00-2 2v4a6 6 0 005 5.917V20H7v2h10v-2h-1v-5.083A6 6 0 0021 9V5a2 2 0 00-2-2zM5 9V5h14v4a4 4 0 01-4 4H9a4 4 0 01-4-4z"/></svg>
            </div>

            <div class="relative z-10">
                <h1 class="font-cinzel-deco text-7xl sm:text-9xl font-bold tracking-widest text-branco drop-shadow-lg flex items-center justify-center gap-4 sm:gap-8">
                    <span>F</span><span>A</span><span>Q</span>
                </h1>
                <p class="mt-4 font-cinzel text-sm sm:text-base uppercase tracking-widest text-branco/80">Como podemos ajudar?</p>
            </div>
        </section>

        <!-- Perguntas frequentes -->
        <section class="max-w-4xl mx-auto px-4 py-16 space-y-12">

            <!-- Categoria: Compras e Pedidos -->
            <div class="space-y-4">
                <h2 class="font-cinzel text-xl sm:text-2xl uppercase tracking-wider mb-6 text-branco font-bold">Compras e Pedidos</h2>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Como faço um pedido no Ready to Drink?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Acesse nossa plataforma, escolha as bebidas desejadas, adicione os produtos ao carrinho e finalize seu pedido.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Posso comprar bebidas alcoólicas e não alcoólicas no mesmo pedido?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Sim! Você pode adicionar bebidas alcoólicas e não alcoólicas ao mesmo carrinho, respeitando as condições de venda de cada produto.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Como acompanho o status do meu pedido?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Acesse sua conta e entre na seção "Meus pedidos" para consultar o status da sua compra.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Quais formas de pagamento são aceitas?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>As formas de pagamento disponíveis serão apresentadas durante a finalização da compra.</p>
                    </div>
                </details>
            </div>

            <!-- Categoria: Cadastro de Lojas -->
            <div class="space-y-4 pt-4">
                <h2 class="font-cinzel text-xl sm:text-2xl uppercase tracking-wider mb-6 text-branco font-bold">Cadastro de Lojas</h2>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Quem pode cadastrar uma loja no Ready to Drink?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Estabelecimentos que comercializam bebidas, como bares, vendedores e distribuidoras, podem solicitar o cadastro, conforme os critérios da plataforma.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Como cadastrar meu bar, vendedor ou distribuidora?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Acesse a área de cadastro de lojas, preencha as informações solicitadas e envie os dados para análise.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>O cadastro da loja é gratuito?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Consulte as condições de cadastro e comercialização apresentadas pela plataforma.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Quanto tempo leva para minha loja ser aprovada?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>O prazo de aprovação dependerá da análise das informações fornecidas no cadastro.</p>
                    </div>
                </details>
            </div>

            <!-- Categoria: Entregas e Atendimento -->
            <div class="space-y-4 pt-4">
                <h2 class="font-cinzel text-xl sm:text-2xl uppercase tracking-wider mb-6 text-branco font-bold">Entregas e Atendimento</h2>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Quais regiões possuem entrega disponível?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>A disponibilidade depende das regiões atendidas pelos estabelecimentos cadastrados. Consulte as opções disponíveis para seu endereço.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Qual é o prazo de entrega dos pedidos?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>O prazo pode variar conforme a localização, o estabelecimento e as condições da entrega.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>O que fazer se meu pedido chegar com algum problema?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Entre em contato com o suporte, informe o número do pedido e descreva o ocorrido para receber orientações.</p>
                    </div>
                </details>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Como entro em contato com o suporte?</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">+</span>
                    </summary>
                    <div class="border-t border-branco/20 p-5 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5">
                        <p>Utilize os canais de atendimento disponibilizados na plataforma para enviar sua dúvida ou solicitação.</p>
                    </div>
                </details>
            </div>

            <!-- Categoria: Termos de Uso -->
            <div class="space-y-4 pt-4">
                <h2 class="font-cinzel text-xl sm:text-2xl uppercase tracking-wider mb-6 text-branco font-bold">Termos de uso</h2>

                <details class="group rounded-xs border border-branco/30 bg-preto transition overflow-hidden open">
                    <summary class="flex cursor-pointer items-center justify-between p-5 font-cinzel text-sm sm:text-base uppercase text-branco select-none hover:bg-branco/5">
                        <span>Termos de Uso</span>
                        <span class="text-xl font-bold transition group-open:rotate-45">-</span>
                    </summary>
                    <div class="border-t border-branco/20 p-6 text-xs sm:text-sm text-branco/70 leading-relaxed bg-branco/5 min-h-[140px]">
                        <p>Consulte os Termos de Uso da plataforma para conhecer as regras de utilização, as responsabilidades dos usuários e as condições dos serviços oferecidos.</p>
                    </div>
                </details>
            </div>

        </section>

        <!-- Seção de Contato / Dúvidas -->
        <section id="duvidas" class="max-w-4xl mx-auto px-4 pb-20">
            <div class=" bg-preto p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="space-y-4 flex-1 text-center md:text-left">
                    <h2 class="font-cinzel text-3xl sm:text-4xl uppercase tracking-wide leading-tight font-bold">
                        Dúvidas?<br>Entre em contato
                    </h2>
                    <p class="text-xs sm:text-sm text-branco/70 leading-relaxed max-w-md">
                        Ficaremos felizes em ajudar! Entre em contato com nossa equipe para esclarecer suas dúvidas.
                    </p>
                </div>

                <div class="flex-shrink-0 w-full md:w-auto flex justify-center">
                    <img src="{{ asset('img/placeholder.svg') }}" alt="Entre em contato com a equipe Ready To Drink" class="h-40 w-64 object-cover rounded-xs border border-branco/20 bg-neutral-300">
                </div>
            </div>
        </section>

    </main>
</x-app-layout>