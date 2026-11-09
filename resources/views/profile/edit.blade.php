<x-app-layout>
    <x-slot name="header">
        <h1 class="font-cinzel-deco text-3xl text-center uppercase">Meu perfil</h1>
    </x-slot>
 
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-10 sm:px-6">
        <div class="cartao">
            @include('profile.partials.update-profile-information-form')
        </div>
 
        <div class="cartao">
            @include('profile.partials.update-password-form')
        </div>
 
        <div class="cartao">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>