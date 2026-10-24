<x-guest-layout imagem="redefinir.jpg">
    <h1 class="titulo-pagina text-3xl">Redefinir senha</h1>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        {{-- Token que o Laravel manda no link do e-mail (não remover) --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" placeholder="E-mail"
                   class="campo normal-case" required autofocus autocomplete="username">
            @error('email') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="password" name="password" placeholder="Nova senha"
                   class="campo" required autocomplete="new-password">
            @error('password') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <div>
            <input type="password" name="password_confirmation" placeholder="Confirma nova senha"
                   class="campo normal-case" required autocomplete="new-password">
            @error('password_confirmation') <p class="erro">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-vermelho w-full">Redefinir</button>
    </form>
</x-guest-layout>