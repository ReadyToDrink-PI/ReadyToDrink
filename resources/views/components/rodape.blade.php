<footer class="mt-16 bg-black text-white border-t border-white/10">

    {{-- Seção superior com colunas alinhadas topo (items-start) --}}
    <div class="mx-auto max-w-7xl px-6 py-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 items-start">

        {{-- Coluna 1: Marca, descrição e ícones com caminhos para imagens locais --}}
        <div class="space-y-4 lg:col-span-1">
            <img src="{{ asset('img/logo.png') }}" alt="Ready To Drink" class="h-14 w-auto object-contain">
            <p class="text-base leading-relaxed text-white/60">
                Sabores autênticos, momentos inesquecíveis. Bebidas artesanais e tradicionais para todas as ocasiões.
            </p>
            
            {{-- Ícones com caminhos configurados via asset() --}}
            <div class="space-y-2 text-base text-white/70 pt-2">
                <p class="flex items-center gap-2">
                    <img src="{{ asset('img/email.png') }}" alt="E-mail" class="h-4 w-4 object-contain">
                    <span>contato@readytodrink.com</span>
                </p>
                <p class="flex items-center gap-2">
                    <img src="{{ asset('img/telefone.png') }}" alt="Telefone" class="h-4 w-4 object-contain">
                    <span>(11) 08312-0932</span>
                </p>
                <p class="flex items-center gap-2">
                    <img src="{{ asset('img/localizacao.png') }}" alt="Localização" class="h-4 w-4 object-contain">
                    <span>Brasil</span>
                </p>
            </div>
        </div>

        {{-- Coluna 2: Navegação --}}
        <div>
            <h4 class="mb-4 font-cinzel text-base uppercase tracking-wider text-vermelho font-bold">Navegação</h4>
            <ul class="space-y-2.5 text-base text-white/70">
                <li><a href="{{ route('home') }}" class="transition hover:text-vermelho">Início</a></li>
                <li><a href="{{ route('ecommerce') }}" class="transition hover:text-vermelho">Bebidas</a></li>
                <li><a href="{{ route('ecommerce') }}" class="transition hover:text-vermelho">Drinks</a></li>
                <li><a href="{{ route('ecommerce') }}" class="transition hover:text-vermelho">Sem Álcool</a></li>
            </ul>
        </div>

        {{-- Coluna 3: Minha Conta --}}
        <div>
            <h4 class="mb-4 font-cinzel text-base uppercase tracking-wider text-vermelho font-bold">Minha Conta</h4>
            <ul class="space-y-2.5 text-base text-white/70">
                @auth
                    @if (auth()->user()->podeComprar())
                        <li><a href="{{ route('pedidos.index') }}" class="transition hover:text-vermelho">Meus pedidos</a></li>
                    @endif
                    <li><a href="{{ route('profile.edit') }}" class="transition hover:text-vermelho">Meu perfil</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="transition hover:text-vermelho">Entrar</a></li>
                    <li><a href="{{ route('register') }}" class="transition hover:text-vermelho">Cadastrar</a></li>
                @endauth
                <li><a href="{{ route('faq') }}" class="transition hover:text-vermelho">Perguntas Frequentes</a></li>
            </ul>
        </div>

        {{-- Coluna 4: Suporte --}}
        <div>
            <h4 class="mb-4 font-cinzel text-base uppercase tracking-wider text-vermelho font-bold">Suporte</h4>
            <ul class="space-y-2.5 text-base text-white/70">
                <li><a href="{{ route('faq') }}" class="transition hover:text-vermelho">Envio e Entrega</a></li>
                <li><a href="{{ route('faq') }}" class="transition hover:text-vermelho">Trocas e Devoluções</a></li>
                <li><a href="{{ route('home') }}#contatos" class="transition hover:text-vermelho">Fale Conosco</a></li>
            </ul>
        </div>

        {{-- Coluna 5: Newsletter --}}
        <div class="space-y-3 sm:col-span-2 lg:col-span-1">
            <h4 class="mb-4 font-cinzel text-base uppercase tracking-wider text-vermelho font-bold">Newsletter</h4>
            <p class="text-base text-white/60">Receba novidades, ofertas exclusivas e lançamentos.</p>
            <form onsubmit="return false;" class="space-y-2">
                <input type="email" placeholder="Digite seu e-mail" 
                       class="w-full rounded-md border border-white/20 bg-black px-3 py-2 text-base text-white placeholder:text-white/40 focus:border-vermelho focus:outline-none">
                <button type="submit" class="w-full rounded-md bg-vermelho py-2 text-base font-cinzel uppercase font-bold text-white transition hover:bg-vermelho-escuro">
                    Inscrever-se
                </button>
            </form>
        </div>

    </div>

    {{-- Banner de Ilustração Vermelha centralizado --}}
    <div class="relative w-full overflow-hidden my-4">
        <img src="{{ asset('img/rodape.png') }}" alt="Ilustração de bebidas" 
             class="w-full h-auto object-cover opacity-90 max-h-[300px]" onerror="this.style.display='none'">
    </div>

    {{-- Barra Inferior: Redes Sociais, Copyright e Links Legais --}}
    <div class="mx-auto max-w-7xl px-6 py-6 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4 text-base text-white/50">
        
        {{-- Ícones sociais à esquerda --}}
        <div class="flex items-center gap-4">
            <a href="#" aria-label="Facebook" class="text-white/70 hover:text-vermelho transition">
                <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="#" aria-label="Instagram" class="text-white/70 hover:text-vermelho transition">
                <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
        </div>

        {{-- Copyright no centro --}}
        <div class="text-center">
            &copy; {{ date('Y') }} Ready To Drink. Todos os direitos reservados.
        </div>

        {{-- Links Legais à direita --}}
        <div class="flex items-center gap-3">
            <a href="#" class="hover:text-vermelho transition">Política de Privacidade</a>
            <span>|</span>
            <a href="#" class="hover:text-vermelho transition">Termos de Serviço</a>
            <span>|</span>
            <a href="#" class="hover:text-vermelho transition">Cookies</a>
        </div>

    </div>
</footer>