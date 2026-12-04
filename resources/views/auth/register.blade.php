<x-guest-layout imagem="whisky.png">
    <h1 class="titulo-pagina">Cadastro</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Tipo de cadastro: os radios precisam estar DENTRO do form para serem enviados. --}}
        <x-abas-perfil ativa="cliente" />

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
            <label class="mb-2 block text-sm uppercase">Data de nascimento</label>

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

                <input type="number" name="ano" value="{{ old('ano') }}" placeholder="Ano"
                       class="campo" required inputmode="numeric" min="{{ now()->year - 100 }}"
                       max="{{ now()->year - 18 }}" maxlength="4" step="1" autocomplete="bday-year">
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

        {{-- Endereço (ViaCEP) --}}
        <div x-data="viaCepEndereco({
            cep: @js(old('cep', '')),
            rua: @js(old('rua', '')),
            bairro: @js(old('bairro', '')),
            cidade: @js(old('cidade', '')),
            estado: @js(old('estado', '')),
        })" class="space-y-3 border-t border-branco/20 pt-4">
            <p class="text-sm font-semibold uppercase tracking-wider text-branco/80">Endereço</p>

            <div class="flex gap-3">
                <div class="w-2/5">
                    <input type="text" name="cep" x-model="cep" @input.debounce.400ms="buscarCep()" placeholder="CEP"
                           maxlength="9" inputmode="numeric" class="campo normal-case" autocomplete="postal-code">
                    @error('cep') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div class="flex-1">
                    <input type="text" name="rua" x-model="rua" placeholder="Rua" class="campo normal-case" autocomplete="address-line1">
                    @error('rua') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3">
                <div class="w-1/3">
                    <input type="text" name="numero" value="{{ old('numero') }}" placeholder="Número" class="campo normal-case" autocomplete="address-line2">
                    @error('numero') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div class="flex-1">
                    <input type="text" name="complemento" value="{{ old('complemento') }}" placeholder="Complemento" class="campo normal-case">
                    @error('complemento') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3">
                <div class="flex-1">
                    <input type="text" name="bairro" x-model="bairro" placeholder="Bairro" class="campo normal-case">
                    @error('bairro') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div class="flex-1">
                    <input type="text" name="cidade" x-model="cidade" placeholder="Cidade" class="campo normal-case" autocomplete="address-level2">
                    @error('cidade') <p class="erro">{{ $message }}</p> @enderror
                </div>
                <div class="w-20">
                    <input type="text" name="estado" x-model="estado" placeholder="UF" maxlength="2" class="campo normal-case uppercase" autocomplete="address-level1">
                    @error('estado') <p class="erro">{{ $message }}</p> @enderror
                </div>
            </div>

            <p x-show="mensagem" x-text="mensagem" class="text-xs text-yellow-400"></p>
        </div>


        {{-- Senha --}}
        <div>
            <input type="password" name="password" placeholder="Senha"
                   class="campo normal-case" required autocomplete="new-password">
            @error('password') <p class="erro">{{ $message }}</p> @enderror
        </div>

        {{-- Confirma senha --}}
        <div>
            <input type="password" name="password_confirmation" placeholder="Confirme a senha"
                   class="campo normal-case" required autocomplete="new-password">
        </div>

        {{-- Termos + botão: clicar no check abre o pop-up; o check só é marcado em "Li e aceito" --}}
        <div x-data="{ aceito: @js((bool) old('termos')) }"
             @aceitar-termos.window="aceito = true"
             class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <div class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="termos" value="1" x-model="aceito"
                       @click.prevent="$dispatch('open-modal', 'termos-de-uso')"
                       aria-haspopup="dialog" title="Leia os termos para aceitar"
                       class="h-5 w-5 cursor-pointer rounded border-branco bg-preto text-vermelho focus:ring-vermelho">

                <button type="button" @click="$dispatch('open-modal', 'termos-de-uso')"
                        class="text-left underline decoration-dotted underline-offset-4 transition hover:text-vermelho">
                    Termos e Condições de Uso
                </button>
            </div>

            <button type="submit" class="btn-vermelho">Cadastrar</button>

            <x-modal name="termos-de-uso" maxWidth="2xl" focusable>
                <div class="flex max-h-[80vh] flex-col text-white">
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 px-6 py-4">
                        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider">Termos de Uso</h2>
                        <button type="button" @click="$dispatch('close-modal', 'termos-de-uso')"
                                aria-label="Fechar termos de uso"
                                class="text-2xl leading-none text-white/70 transition hover:text-white">&times;</button>
                    </div>

                    <div class="overflow-y-auto px-6 py-5">
                        <x-termos-de-uso />
                    </div>

                    <div class="border-t border-white/10 px-6 py-4">
                        <button type="button"
                                @click="$dispatch('close-modal', 'termos-de-uso'); $dispatch('aceitar-termos')"
                                class="btn-vermelho w-full">Li e aceito</button>
                    </div>
                </div>
            </x-modal>
        </div>
        @error('termos') <p class="erro">{{ $message }}</p> @enderror

        <p class="pt-4 text-center text-xs">
            <span class="text-lg font-semibold">Já tem uma conta?</span>
            <a href="{{ route('login') }}" class="text-lg link-claro">Entrar</a>
        </p>
    </form>
</x-guest-layout>
