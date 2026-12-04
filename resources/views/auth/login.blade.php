<x-guest-layout imagem="whisky.png" logo-classe="h-[110px] sm:h-[120px]">
    <h1 class="titulo-pagina mb-5 text-3xl sm:text-4xl">Login</h1>

    {{-- Mensagem de status (ex.: "Senha redefinida com sucesso") --}}
    @if (session('status'))
        <p class="mb-3 text-xs text-branco">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-3">
        @csrf
        <div>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="E-mail"
                   class="campo normal-case" required autofocus autocomplete="username">
            @error('email') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="password" name="password" placeholder="Senha"
                   class="campo normal-case" required autocomplete="current-password">
            @error('password') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <label class="flex items-center gap-2 text-[15px] font-semibold">
                <input type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                Lembrar de mim
            </label>

            <button type="submit" class="btn-vermelho px-6 py-2 text-xs">Entrar</button>
        </div>

        <div class="space-y-1.5 pt-3 text-center text-[11px] sm:text-xs">
            @if (Route::has('password.request'))
                <p>
                    <span class="font-semibold text-base">Esqueceu a senha?</span>
                    <a href="{{ route('password.request') }}" class="link-claro text-base">Recuperar senha</a>
                </p>
            @endif
            <p>
                <span class="font-semibold text-base">Não possui conta?</span>
                <a href="{{ route('register') }}" class="link-claro text-base">Cadastre-se</a>
            </p>
        </div>
    </form>
</x-guest-layout>
