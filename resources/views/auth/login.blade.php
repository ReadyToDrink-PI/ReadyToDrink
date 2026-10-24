<x-guest-layout imagem="whisky.png">
    <x-abas-perfil ativa="cliente" />

    <h1 class="titulo-pagina">Login</h1>

    {{-- Mensagem de status (ex.: "Senha redefinida com sucesso") --}}
    @if (session('status'))
        <p class="mb-4 text-sm text-branco">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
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

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <label class="flex items-center gap-2 text-xs font-semibold">
                <input type="checkbox" name="remember"
                       class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                Lembrar de mim
            </label>

            <button type="submit" class="btn-vermelho">Entrar</button>
        </div>

        <div class="space-y-2 pt-4 text-center text-xs">
            @if (Route::has('password.request'))
                <p>
                    <span class="text-xl font-semibold">Esqueceu a senha?</span>
                    <a href="{{ route('password.request') }}" class="link-claro text-xl">Recuperar</a>
                </p>
            @endif
            <p>
                <span class="text-xl font-semibold">Não possui conta?</span>
                <a href="{{ route('register') }}" class="link-claro text-xl">Cadastre-se</a>
            </p>
        </div>
    </form>
</x-guest-layout>