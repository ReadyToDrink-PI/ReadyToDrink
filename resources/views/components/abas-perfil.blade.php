{{-- Abas do cadastro: Cliente | Distribuidora | Vendedor. A seleção define o tipo gravado no cadastro. --}}
@props(['ativa' => 'cliente', 'name' => 'tipo'])

@php
    $abas = App\Models\User::TIPOS;
    $selecionada = old($name, $ativa);
@endphp

<fieldset class="mb-8">
    <legend class="sr-only">Tipo de cadastro</legend>

    <div class="flex flex-wrap justify-center gap-3 font-cinzel text-sm uppercase">
        @foreach ($abas as $chave => $texto)
            <label class="cursor-pointer">
                <input type="radio" name="{{ $name }}" value="{{ $chave }}"
                       @checked($selecionada === $chave)
                       class="peer sr-only">
                <span class="block border-b-2 border-transparent px-2 pb-1 text-branco/50 transition peer-checked:border-vermelho peer-checked:text-branco peer-focus-visible:ring-2 peer-focus-visible:ring-vermelho">{{ $texto }}</span>
            </label>
        @endforeach
    </div>

    @error($name) <p class="erro mt-2 text-center">{{ $message }}</p> @enderror
</fieldset>
