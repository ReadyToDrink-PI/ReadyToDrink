<x-app-layout forcar-escuro>
    <div class="flex min-h-screen flex-col bg-[#121212] px-4 py-6 text-white sm:px-6 lg:h-screen lg:overflow-hidden lg:py-4">
        {{-- BARRA SUPERIOR --}}
        @include('admin.header')

        {{-- CABEÇALHO DA PÁGINA --}}
        <div class="mx-auto mt-8 mb-6 w-full max-w-[1600px] shrink-0 text-left">
            <h1 class="font-cinzel text-[34px] font-bold uppercase leading-none">Usuários</h1>
            <p class="mt-2 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">
                Consulte todos os usuários cadastrados.
            </p>
            <div class="mt-2 inline-block min-w-[260px] border-b-[1.5px] border-[#A61C1C]"></div>
        </div>

        {{-- LISTA DE CLIENTES --}}
        <section class="mx-auto flex min-h-[260px] w-full max-w-[1600px] flex-1 flex-col overflow-hidden rounded-xl bg-black p-6">
            <div class="flex shrink-0 flex-wrap items-center justify-between gap-4 pb-5">
                <h2 class="font-cinzel text-lg font-bold uppercase">Todos os usuários</h2>

                <form method="GET" action="{{ route('admin.clientes.index') }}" class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#737373]"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                        <input type="search" name="busca" value="{{ $busca }}" aria-label="Buscar usuários"
                               placeholder="Nome ou e-mail"
                               class="w-64 appearance-none rounded-lg border border-[#666666] bg-black py-2 pl-9 pr-4 font-cinzel text-[11px] tracking-wider text-white placeholder:text-[#737373] transition hover:border-white/40 focus:border-[#A61C1C] focus:outline-none">
                    </div>

                    <button type="submit"
                            class="rounded-lg border border-[#666666] px-4 py-2 font-cinzel text-[11px] uppercase tracking-wider text-white transition hover:bg-white/10">Buscar</button>

                    @if ($busca !== '')
                        <a href="{{ route('admin.clientes.index') }}"
                           class="rounded-lg border border-[#666666] px-4 py-2 font-cinzel text-[11px] uppercase tracking-wider text-[#B3B3B3] transition hover:bg-white/10 hover:text-white">Limpar</a>
                    @endif
                </form>
            </div>

            <div class="min-h-0 flex-1 overflow-auto">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead class="border-y border-[#262626] font-cinzel text-xs uppercase tracking-wider text-[#B3B3B3]">
                        <tr>
                            <th class="px-7 py-3.5 font-medium">Nome</th>
                            <th class="px-7 py-3.5 font-medium">E-mail</th>
                            <th class="px-7 py-3.5 text-right font-medium">Cadastro</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($clientes as $c)
                            <tr class="border-b border-[#1F1F1F]">
                                <td class="px-7 py-[18px] align-top">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#A61C1C] font-cinzel text-xs font-bold">
                                            {{ strtoupper(substr($c->name, 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="text-[13px] text-white">{{ $c->name }}</p>
                                            <p class="mt-0.5 text-[10px] text-[#737373] sm:hidden">{{ $c->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="hidden px-7 py-[18px] align-top text-[13px] text-[#E5E5E5] sm:table-cell">
                                    {{ $c->email }}
                                </td>

                                <td class="whitespace-nowrap px-7 py-[18px] align-top text-right text-[13px] text-[#E5E5E5]">
                                    {{ $c->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-7 py-10 text-center text-sm text-[#8E8E8E]">Nenhum usuário encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- PAGINAÇÃO --}}
        @if ($clientes->total() > 0)
            <div class="mx-auto mt-4 flex w-full max-w-[1600px] flex-wrap items-center justify-between gap-3 font-cinzel text-[11px] uppercase tracking-wider text-[#8E8E8E]">
                <p>Mostrando {{ $clientes->firstItem() }} a {{ $clientes->lastItem() }} de {{ $clientes->total() }}</p>

                <div class="flex gap-2">
                    @if ($clientes->previousPageUrl())
                        <a href="{{ $clientes->previousPageUrl() }}"
                           class="rounded-lg border border-[#666666] px-4 py-2 text-white transition hover:bg-white/10">Anterior</a>
                    @endif
                    @if ($clientes->nextPageUrl())
                        <a href="{{ $clientes->nextPageUrl() }}"
                           class="rounded-lg border border-[#666666] px-4 py-2 text-white transition hover:bg-white/10">Próxima</a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
