<x-guest-layout imagem="whisky.png" logo-classe="h-[110px] sm:h-[120px]">
    <h1 class="titulo-pagina mb-3 text-3xl sm:text-4xl">Verificação em duas etapas</h1>

    <p class="mb-5 text-center text-sm text-branco/80">
        Confirme o código de 6 dígitos para acessar sua conta.
        O código é válido por 3 minutos.
    </p>

    @if (session('two_factor_code_alert'))
        <script>
            alert(@json('Seu código de verificação é: '.session('two_factor_code_alert')));
        </script>
        <div class="mb-4 rounded-lg border border-yellow-500/50 bg-yellow-500/10 p-3 text-center text-sm text-yellow-300">
            Código temporário (modo desenvolvimento): <strong class="tracking-[0.2em]">{{ session('two_factor_code_alert') }}</strong>
        </div>
    @endif

    @if (session('status'))
        <p class="mb-3 text-center text-sm text-green-400">{{ session('status') }}</p>
    @endif
    @if (session('erro'))
        <p class="mb-3 text-center text-sm text-red-400">{{ session('erro') }}</p>
    @endif

    <form method="POST" action="{{ route('two-factor.challenge.store') }}" class="space-y-4">
        @csrf

        <div>
            <input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6"
                   value="{{ old('code') }}" placeholder="Código de 6 dígitos"
                   class="campo text-center text-xl tracking-[0.3em]" required autofocus>
            @error('code') <p class="erro text-center">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-vermelho w-full">Verificar código</button>
    </form>

    <div class="mt-4 flex flex-col gap-2 text-center text-sm">
        <form method="POST" action="{{ route('two-factor.challenge.resend') }}">
            @csrf
            <button type="submit" class="link-claro underline decoration-dotted underline-offset-4">Gerar novo código</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-branco/70 underline decoration-dotted underline-offset-4 hover:text-branco">Sair</button>
        </form>
    </div>
</x-guest-layout>
