<section class="space-y-6">
    <header>
        <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider text-branco">
            {{ __('Excluir Conta') }}
        </h2>

        <p class="mt-1 text-sm text-branco/70">
            {{ __('Depois que sua conta for excluída, todos os recursos e dados dela serão apagados permanentemente. Antes de excluir sua conta, baixe quaisquer dados ou informações que deseje manter.') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="btn-vermelho"
    >{{ __('Excluir Conta') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="bg-preto p-6 text-branco">
            @csrf
            @method('delete')

            <h2 class="font-cinzel text-lg font-bold uppercase tracking-wider text-branco">
                {{ __('Tem certeza de que deseja excluir sua conta?') }}
            </h2>

            <p class="mt-1 text-sm text-branco/70">
                {{ __('Depois que sua conta for excluída, todos os recursos e dados dela serão apagados permanentemente. Digite sua senha para confirmar que deseja excluir sua conta de forma definitiva.') }}
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">{{ __('Senha') }}</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="campo normal-case sm:w-3/4"
                    placeholder="{{ __('Senha') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="erro" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="btn-contorno">
                    {{ __('Cancelar') }}
                </button>

                <button type="submit" class="btn-vermelho">
                    {{ __('Excluir Conta') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>