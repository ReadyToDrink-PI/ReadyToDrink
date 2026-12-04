<section>
    <header>
        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider text-branco">Endereço</h2>
        <p class="mt-1 text-sm text-[#8E8E8E]">Mantenha seu endereço atualizado. O CEP será consultado automaticamente via ViaCEP.</p>
    </header>

    <form method="post" action="{{ route('profile.address.update') }}" class="mt-6 space-y-4"
          x-data="viaCepEndereco({
              cep: @js(old('cep', $user->cep)),
              rua: @js(old('rua', $user->rua)),
              bairro: @js(old('bairro', $user->bairro)),
              cidade: @js(old('cidade', $user->cidade)),
              estado: @js(old('estado', $user->estado)),
          })">
        @csrf
        @method('patch')

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="cep" class="rotulo">CEP</label>
                <input id="cep" name="cep" type="text" x-model="cep" @input.debounce.400ms="buscarCep()" maxlength="9"
                       inputmode="numeric" class="campo normal-case" autocomplete="postal-code">
                @error('cep') <p class="erro">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="rua" class="rotulo">Rua</label>
                <input id="rua" name="rua" type="text" x-model="rua" class="campo normal-case" autocomplete="address-line1">
                @error('rua') <p class="erro">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="numero" class="rotulo">Número</label>
                <input id="numero" name="numero" type="text" value="{{ old('numero', $user->numero) }}" class="campo normal-case" autocomplete="address-line2">
                @error('numero') <p class="erro">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="complemento" class="rotulo">Complemento</label>
                <input id="complemento" name="complemento" type="text" value="{{ old('complemento', $user->complemento) }}" class="campo normal-case">
                @error('complemento') <p class="erro">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="bairro" class="rotulo">Bairro</label>
                <input id="bairro" name="bairro" type="text" x-model="bairro" class="campo normal-case">
                @error('bairro') <p class="erro">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="cidade" class="rotulo">Cidade</label>
                <input id="cidade" name="cidade" type="text" x-model="cidade" class="campo normal-case" autocomplete="address-level2">
                @error('cidade') <p class="erro">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="estado" class="rotulo">UF</label>
                <input id="estado" name="estado" type="text" x-model="estado" maxlength="2" class="campo normal-case uppercase" autocomplete="address-level1">
                @error('estado') <p class="erro">{{ $message }}</p> @enderror
            </div>
        </div>

        <p x-show="mensagem" x-text="mensagem" class="text-xs text-yellow-400"></p>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-vermelho">Salvar endereço</button>
            @if (session('status') === 'address-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm font-medium text-[#84CC16]">Salvo.</p>
            @endif
        </div>
    </form>
</section>
