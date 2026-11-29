<section>
    <header>
        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider text-branco">
            {{ __('Informações do Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-[#8E8E8E]">
            {{ __('Atualize as informações da sua conta e o endereço de e-mail.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Foto do perfil (com pré-visualização) --}}
        <div id="foto" x-data="{ previa: @js($user->foto_url) }">
            <label for="foto-input" class="rotulo">{{ __('Foto do perfil') }}</label>

            <div class="flex flex-wrap items-center gap-4">
                <template x-if="previa">
                    <img :src="previa" alt="{{ __('Pré-visualização da foto') }}"
                         class="h-16 w-16 rounded-full object-cover">
                </template>

                <input id="foto-input" type="file" name="foto" accept="image/png,image/jpeg,image/webp"
                       @change="previa = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : previa"
                       class="block min-w-0 flex-1 text-sm text-[#B3B3B3] file:mr-4 file:rounded-md file:border-0 file:bg-[#A61C1C] file:px-4 file:py-2 file:font-cinzel file:text-xs file:uppercase file:text-white hover:file:bg-[#8A1717]">
            </div>
            <p class="mt-1 text-xs text-[#8E8E8E]">{{ __('JPG, PNG ou WEBP, até 2 MB.') }}</p>
            @error('foto') <p class="erro">{{ $message }}</p> @enderror

            @if ($user->foto)
                <label class="mt-2 flex items-center gap-2 text-xs text-[#E5E5E5]">
                    <input type="checkbox" name="remover_foto" value="1"
                           @change="if ($event.target.checked) { previa = null } else { previa = @js($user->foto_url) }"
                           class="h-4 w-4 rounded border-white/30 bg-[#2A2A2A] text-[#A61C1C] focus:ring-[#A61C1C]">
                    {{ __('Remover a foto atual') }}
                </label>
            @endif
        </div>

        <div>
            <label for="name" class="rotulo">{{ __('Nome') }}</label>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                   class="campo normal-case" />
            <x-input-error class="erro" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="rotulo">{{ __('E-mail') }}</label>
            <input id="email" name="email" type="email"
                   value="{{ old('email', $user->email) }}" required autocomplete="username"
                   class="campo normal-case" />
            <x-input-error class="erro" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-lg border border-white/10 bg-[#2A2A2A] p-3">
                    <p class="text-sm text-branco/80">
                        {{ __('Seu endereço de e-mail não foi verificado.') }}

                        <button form="send-verification" class="ml-1 text-sm font-semibold text-[#F5A8A8] underline hover:text-white">
                            {{ __('Clique aqui para reenviar o e-mail de verificação.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-[#84CC16]">
                            {{ __('Um novo link de verificação foi enviado para o seu e-mail.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-vermelho">{{ __('Salvar') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[#84CC16]"
                >{{ __('Salvo.') }}</p>
            @endif
        </div>
    </form>
</section>