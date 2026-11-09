<x-app-layout>
    <x-slot name="header">
        <h1 class="font-cinzel-deco text-3xl uppercase text-center">Clientes</h1>
        <p class="mt-1 text-sm text-branco/60 text-center">Somente consulta. Cada cliente edita os próprios dados no perfil dele.</p>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">

        <form method="GET" action="{{ route('admin.clientes.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <input type="search" name="busca" value="{{ $busca }}" placeholder="Buscar por nome ou e-mail"
                   class="campo normal-case sm:flex-1">
            <button type="submit" class="btn-vermelho">Buscar</button>
            @if ($busca !== '')
                <a href="{{ route('admin.clientes.index') }}" class="btn-contorno text-center">Limpar</a>
            @endif
        </form>

        <div class="overflow-hidden rounded-2xl border border-branco/30">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b border-branco/30">
                        <tr>
                            <th class="col-titulo">Nome</th>
                            <th class="col-titulo hidden sm:table-cell">E-mail</th>
                            <th class="col-titulo text-right">Cadastro</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clientes as $c)
                            <tr class="border-t border-branco/10">
                                <td class="col-celula">
                                    <p class="font-semibold">{{ $c->name }}</p>
                                    <p class="text-xs text-branco/60 sm:hidden">{{ $c->email }}</p>
                                </td>
                                <td class="col-celula hidden sm:table-cell">{{ $c->email }}</td>
                                <td class="col-celula whitespace-nowrap text-right">{{ $c->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="col-celula py-10 text-center text-branco/60">Nenhum cliente encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-paginacao :dados="$clientes" />
    </div>
</x-app-layout>