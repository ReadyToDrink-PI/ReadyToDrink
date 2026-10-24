<x-guest-layout imagem="drink-quebrado.png">
    <h1 class="titulo-pagina text-3xl">Esqueceu a senha?</h1>

    <p class="mb-6 text-sm text-branco/80">
        Sem problemas. Informe seu e-mail e enviaremos um link para você criar uma nova senha.
    </p>

    @if (session('status'))
        <p class="mb-4 text-sm text-branco">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="E-mail"
                   class="campo normal-case" required autofocus>
            @error('email') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-vermelho w-full">Enviar link</button>

        <p class="pt-4 text-center text-xs">
            <a href="{{ route('login') }}" class="text-lg link-claro">Voltar para o login</a>
        </p>
    </form>
</x-guest-layout>