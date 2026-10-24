<x-guest-layout imagem="whisky.png">
    <x-abas-perfil ativa="cliente" />

    <h1 class="titulo-pagina">Cadastro</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nome + CPF --}}
        <div class="flex gap-3">
            <div class="flex-1">
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nome"
                       class="campo normal-case" required autofocus autocomplete="name">
                @error('name') <p class="erro">{{ $message }}</p> @enderror
            </div>

            <div class="w-2/5">
              
                <input type="text" name="cpf" value="{{ old('cpf') }}" placeholder="CPF" maxlength="14"
                       inputmode="numeric" class="campo normal-case" required
                       x-data
                       x-on:input="let v = $el.value.replace(/\D/g, '').slice(0, 11);
                                   v = v.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                                   $el.value = v;">
                @error('cpf') <p class="erro">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Nascimento --}}
        <div>
            <label class="mb-2 block text-sm uppercase">Nascimento</label>

            <div class="grid grid-cols-3 gap-3">
                <select name="dia" class="campo" required>
                    <option value="">Dia</option>
                    @for ($d = 1; $d <= 31; $d++)
                        <option value="{{ $d }}" @selected(old('dia') == $d)>{{ $d }}</option>
                    @endfor
                </select>

                <select name="mes" class="campo" required>
                    <option value="">Mês</option>
                    @foreach (['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'] as $i => $nome)
                        <option value="{{ $i + 1 }}" @selected(old('mes') == $i + 1)>{{ $nome }}</option>
                    @endforeach
                </select>

                <select name="ano" class="campo" required>
                    <option value="">Ano</option>
                    {{-- Só aparecem anos de quem já tem 18 anos --}}
                    @for ($a = now()->year - 18; $a >= now()->year - 100; $a--)
                        <option value="{{ $a }}" @selected(old('ano') == $a)>{{ $a }}</option>
                    @endfor
                </select>
            </div>

            @error('dia') <p class="erro">{{ $message }}</p> @enderror
            @error('mes') <p class="erro">{{ $message }}</p> @enderror
            @error('ano') <p class="erro">{{ $message }}</p> @enderror
        </div>

        {{-- E-mail --}}
        <div>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="E-mail"
                   class="campo normal-case" required autocomplete="username">
            @error('email') <p class="erro">{{ $message }}</p> @enderror
        </div>

        {{-- Senha --}}
        <div>
            <input type="password" name="password" placeholder="Senha"
                   class="campo normal-case" required autocomplete="new-password">
            @error('password') <p class="erro">{{ $message }}</p> @enderror
        </div>

        {{-- Confirma senha --}}
        <div>
            <input type="password" name="password_confirmation" placeholder="Confirma senha"
                   class="campo normal-case" required autocomplete="new-password">
        </div>

        {{-- Termos + botão --}}
        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="termos" value="1" @checked(old('termos'))
                       class="h-5 w-5 rounded border-branco bg-preto text-vermelho focus:ring-vermelho">
                Termos e Condições de Uso
            </label>

            <button type="submit" class="btn-vermelho">Cadastrar</button>
        </div>
        @error('termos') <p class="erro">{{ $message }}</p> @enderror

        <p class="pt-4 text-center text-xs">
            <span class="text-lg font-semibold">Já tem uma conta?</span>
            <a href="{{ route('login') }}" class=" text-lg link-claro">Logar</a>
        </p>
    </form>
</x-guest-layout>