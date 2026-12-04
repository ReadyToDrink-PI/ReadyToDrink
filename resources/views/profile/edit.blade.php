<x-app-layout forcar-escuro>
    @include('partials.viacep-script')
    <div class="-mt-[13px] flex min-h-[calc(100vh-74px)] flex-col bg-[#121212] px-4 py-6 text-white sm:px-6">
        {{-- CABEÇALHO DA PÁGINA --}}
        <div class="mx-auto mt-8 mb-6 w-full max-w-3xl shrink-0 text-left">
            <h1 class="font-cinzel text-[34px] font-bold uppercase leading-none">Configurações da conta</h1>
            <p class="mt-2 font-cinzel text-[15px] uppercase tracking-wider text-[#8E8E8E]">Atualize seus dados, endereço e senha</p>
            <div class="mt-2 inline-block min-w-[260px] border-b-[1.5px] border-[#A61C1C]"></div>
        </div>

        {{-- FORMULÁRIOS DO PERFIL --}}
        <div class="mx-auto grid w-full max-w-3xl flex-1 gap-5">
            <section class="modal-produto p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="modal-produto p-6 sm:p-8">
                @include('profile.partials.update-address-form')
            </section>

            <section class="modal-produto p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </section>

            <section class="modal-produto p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>