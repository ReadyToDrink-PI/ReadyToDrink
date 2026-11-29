<section>
    <header>
        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider text-branco">
            {{ __('Atualizar Senha') }}
        </h2>

        <p class="mt-1 text-sm text-[#8E8E8E]">
            {{ __('Certifique-se de que sua conta esteja usando uma senha longa e aleatória para permanecer segura.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="rotulo">{{ __('Senha Atual') }}</label>
            <input id="update_password_current_password" name="current_password" type="password"
                   autocomplete="current-password" class="campo normal-case" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="erro" />
        </div>

        <div>
            <label for="update_password_password" class="rotulo">{{ __('Nova Senha') }}</label>
            <input id="update_password_password" name="password" type="password"
                   autocomplete="new-password" class="campo normal-case" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="erro" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="rotulo">{{ __('Confirmar Senha') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                   autocomplete="new-password" class="campo normal-case" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="erro" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-vermelho">{{ __('Salvar') }}</button>

            @if (session('status') === 'password-updated')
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