<section>
    <header>
        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider text-branco">
            {{ __('Informações do Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-branco/70">
            {{ __('Atualize as informações da sua conta e o endereço de e-mail.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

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
                <div class="mt-3 rounded-xl border border-branco/30 bg-branco/5 p-3">
                    <p class="text-sm text-branco/80">
                        {{ __('Seu endereço de e-mail não foi verificado.') }}

                        <button form="send-verification" class="ml-1 text-sm font-semibold text-vermelho underline hover:text-branco">
                            {{ __('Clique aqui para reenviar o e-mail de verificação.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-500">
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
                    class="text-sm font-medium text-green-500"
                >{{ __('Salvo.') }}</p>
            @endif
        </div>
    </form>
</section>