{{--
    Componente: Tabela de Receitas com Modal de Edição
    Caminho: resources/views/components/receitas-table.blade.php
    Uso: <x-receitas-table :receitas="$receitas" />
--}}

@props(['receitas'])

<div
    x-data="{
        allReceitas: {{ json_encode($receitas) }},
        search: '',
        filterFixed: 'all',
        sortValor: 'none',
        perPage: 10,
        currentPage: 1,

        {{-- Dados da receita sendo editada --}}
        editando: null,
        deletando: null,

        abrirModal(receita) {
            this.editando = { ...receita };

            {{-- Formata valor para exibição (ex: 350000 -> '3500,00') --}}
            this.editando._valorFormatado = (receita.valor_da_receita / 100)
                .toFixed(2)
                .replace('.', ',')
                .replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            {{-- Formata data para input date (YYYY-MM-DD) --}}
            this.editando._dataFormatada = receita.data
                ? receita.data.substring(0, 10)
                : '';

            this.$dispatch('open-modal', 'editar-receita');
        },

        abrirModalDelete(receita) {
            this.deletando = { ...receita };
            this.deletando._valorFormatado = (receita.valor_da_receita / 100)
                .toFixed(2)
                .replace('.', ',')
                .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            this.$dispatch('open-modal', 'excluir-receita');
        },

        confirmarDelete() {
            if (this.deletando) {
                document.getElementById('form-delete-' + this.deletando.id).submit();
            }
        },

        get filtered() {
            let data = this.allReceitas;
            if (this.search.trim()) {
                const q = this.search.toLowerCase();
                data = data.filter(r =>
                    r.name.toLowerCase().includes(q) ||
                    (r.description && r.description.toLowerCase().includes(q))
                );
            }
            if (this.filterFixed === 'fixed') data = data.filter(r => r.is_fixed);
            if (this.filterFixed === 'variable') data = data.filter(r => !r.is_fixed);
            if (this.sortValor === 'asc') data = [...data].sort((a, b) => a.valor_da_receita - b.valor_da_receita);
            if (this.sortValor === 'desc') data = [...data].sort((a, b) => b.valor_da_receita - a.valor_da_receita);
            return data;
        },

        get paginated() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filtered.slice(start, start + parseInt(this.perPage));
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },

        get totalValor() {
            return this.filtered.reduce((acc, r) => acc + r.valor_da_receita, 0);
        },

        formatValor(val) {
            return (val / 100).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        },

        formatData(d) {
            return new Date(d).toLocaleDateString('pt-BR');
        },

        resetPage() { this.currentPage = 1; },
        prevPage() { if (this.currentPage > 1) this.currentPage--; },
        nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },

        get pageNumbers() {
            const pages = [];
            const start = Math.max(1, this.currentPage - 2);
            const end = Math.min(this.totalPages, start + 4);
            for (let i = start; i <= end; i++) pages.push(i);
            return pages;
        }
    }"
    x-init="
        $watch('search', () => resetPage());
        $watch('filterFixed', () => resetPage());
        $watch('sortValor', () => resetPage());
        $watch('perPage', () => resetPage());
    "
    class="space-y-4"
>

    {{-- ===== BARRA DE FILTROS ===== --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-4">
        <div class="flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Buscar por nome ou descrição..."
                    class="w-full bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg
                           pl-10 pr-4 py-2.5 placeholder-gray-500
                           focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition-colors"
                />
                <button x-show="search" @click="search = ''"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <select x-model="filterFixed"
                    class="bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-colors cursor-pointer">
                <option value="all">Todos os tipos</option>
                <option value="fixed">Somente Fixos</option>
                <option value="variable">Somente Variáveis</option>
            </select>

            <select x-model="sortValor"
                    class="bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-colors cursor-pointer">
                <option value="none">Valor: padrão</option>
                <option value="desc">Valor: maior primeiro</option>
                <option value="asc">Valor: menor primeiro</option>
            </select>

            <select x-model="perPage"
                    class="bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-colors cursor-pointer">
                <option value="10">10 por página</option>
                <option value="20">20 por página</option>
                <option value="30">30 por página</option>
                <option value="50">50 por página</option>
            </select>
        </div>

        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-800/60">
            <p class="text-xs text-gray-500">
                Exibindo <span class="text-gray-300 font-medium" x-text="paginated.length"></span>
                de <span class="text-gray-300 font-medium" x-text="filtered.length"></span> receitas
            </p>
            <p class="text-xs text-gray-500">
                Total filtrado: <span class="text-indigo-400 font-semibold" x-text="formatValor(totalValor)"></span>
            </p>
        </div>
    </div>

    {{-- ===== TABELA ===== --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-800/80">
                        <th class="text-left px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500 w-8">#</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500">Nome</th>
                        <th class="text-left px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500 hidden md:table-cell">Descrição</th>
                        <th class="text-right px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500">
                            <button @click="sortValor = sortValor === 'desc' ? 'asc' : 'desc'"
                                    class="flex items-center gap-1 ml-auto hover:text-gray-300 transition-colors">
                                Valor
                                <svg class="w-3 h-3 transition-transform" :class="sortValor === 'asc' ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                                </svg>
                            </button>
                        </th>
                        <th class="text-center px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500 hidden sm:table-cell">Tipo</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500 hidden lg:table-cell">Duração</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500 hidden lg:table-cell">Data</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-800/40">

                    <template x-if="paginated.length === 0">
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-800 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">Nenhuma receita encontrada</p>
                                    <button @click="search = ''; filterFixed = 'all'; sortValor = 'none'"
                                            class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">
                                        Limpar filtros
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>

                    <template x-for="receita in paginated" :key="receita.id">
                        <tr class="hover:bg-gray-800/40 transition-colors group">

                            <td class="px-6 py-4 text-gray-600 text-xs" x-text="receita.id"></td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-600/20 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <span class="text-gray-200 font-medium truncate max-w-[180px]" x-text="receita.name"></span>
                                </div>
                            </td>

                            <td class="px-6 py-4 hidden md:table-cell">
                                <span class="text-gray-400 text-xs truncate max-w-[200px] block" x-text="receita.description || '—'"></span>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <span class="text-emerald-400 font-semibold tabular-nums" x-text="formatValor(receita.valor_da_receita)"></span>
                            </td>

                            <td class="px-6 py-4 text-center hidden sm:table-cell">
                                <template x-if="receita.is_fixed">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-600/15 text-indigo-400 border border-indigo-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>Fixo
                                    </span>
                                </template>
                                <template x-if="!receita.is_fixed">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-600/15 text-amber-400 border border-amber-500/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>Variável
                                    </span>
                                </template>
                            </td>

                            <td class="px-6 py-4 text-center hidden lg:table-cell">
                                <span class="text-gray-400 text-xs">
                                    <span x-text="receita.duracao_meses"></span>
                                    <span x-text="receita.duracao_meses === 1 ? ' mês' : ' meses'"></span>
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center hidden lg:table-cell">
                                <span class="text-gray-400 text-xs" x-text="formatData(receita.data)"></span>
                            </td>

                            {{-- ===== AÇÕES ===== --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">

                                    {{-- Botão EDITAR → abre modal com dados preenchidos --}}
                                    <button
                                        @click="abrirModal(receita)"
                                        class="p-1.5 rounded-lg text-gray-400 hover:text-indigo-400 hover:bg-indigo-600/10 transition-colors"
                                        title="Editar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    {{-- Botão EXCLUIR --}}
                                    <button
                                        @click="abrirModalDelete(receita)"
                                        class="p-1.5 rounded-lg text-gray-400 hover:text-rose-400 hover:bg-rose-600/10 transition-colors"
                                        title="Excluir">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>

                                    {{-- Form hidden para DELETE --}}
                                    <form :id="'form-delete-' + receita.id"
                                          :action="`/dashboard/receitas/${receita.id}`"
                                          method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                </div>
                            </td>

                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- ===== PAGINAÇÃO ===== --}}
        <div class="border-t border-gray-800/60 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4"
             x-show="filtered.length > 0">

            <p class="text-xs text-gray-500 order-2 sm:order-1">
                Página <span class="text-gray-300 font-medium" x-text="currentPage"></span>
                de <span class="text-gray-300 font-medium" x-text="totalPages"></span>
            </p>

            <div class="flex items-center gap-1 order-1 sm:order-2">
                <button @click="currentPage = 1" :disabled="currentPage === 1"
                        class="p-2 rounded-lg text-gray-500 hover:text-gray-200 hover:bg-gray-800 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M15.707 15.707a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414l5-5a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 010 1.414zm-6 0a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414l5-5a1 1 0 011.414 1.414L5.414 10l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <button @click="prevPage()" :disabled="currentPage === 1"
                        class="p-2 rounded-lg text-gray-500 hover:text-gray-200 hover:bg-gray-800 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </button>

                <template x-for="page in pageNumbers" :key="page">
                    <button @click="currentPage = page"
                            :class="currentPage === page
                                ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/40'
                                : 'text-gray-400 hover:text-gray-200 hover:bg-gray-800'"
                            class="min-w-[32px] h-8 px-2 rounded-lg text-xs font-medium transition-all"
                            x-text="page">
                    </button>
                </template>

                <button @click="nextPage()" :disabled="currentPage === totalPages"
                        class="p-2 rounded-lg text-gray-500 hover:text-gray-200 hover:bg-gray-800 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </button>
                <button @click="currentPage = totalPages" :disabled="currentPage === totalPages"
                        class="p-2 rounded-lg text-gray-500 hover:text-gray-200 hover:bg-gray-800 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 15.707a1 1 0 010-1.414L8.586 10 4.293 6.707a1 1 0 011.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0zm6 0a1 1 0 010-1.414L14.586 10l-4.293-3.293a1 1 0 011.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>


    {{-- ===================================================
         MODAL DE EDIÇÃO — preenchido via Alpine (editando)
         =================================================== --}}
    <x-modal name="editar-receita" maxWidth="2xl">
        <div class="p-6">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-100">Editar Receita</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        ID: <span class="text-indigo-400 font-mono" x-text="editando ? '#' + editando.id : ''"></span>
                    </p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-indigo-600/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>

            {{-- O action muda dinamicamente com o ID da receita --}}
            <form method="POST"
                  x-bind:action="editando ? `/dashboard/receitas/${editando.id}` : '#'">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Nome --}}
                    <div>
                        <x-input-label for="edit_name" value="Nome" />
                        <x-text-input
                            id="edit_name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full"
                            x-bind:value="editando ? editando.name : ''"
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    {{-- Descrição --}}
                    <div>
                        <x-input-label for="edit_description" value="Descrição Opcional" />
                        <x-text-input
                            id="edit_description"
                            name="description"
                            type="text"
                            class="mt-1 block w-full"
                            x-bind:value="editando ? editando.description : ''"
                        />
                        <x-input-error :messages="$errors->get('description')" class="mt-1" />
                    </div>

                    {{-- Valor --}}
                    <div>
                        <x-input-label for="edit_valor" value="Valor" />
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm pointer-events-none">R$</span>
                            <x-text-input
                                id="edit_valor"
                                name="valor_da_receita"
                                type="text"
                                class="block w-full pl-9"
                                placeholder="0,00"
                                x-bind:value="editando ? editando._valorFormatado : ''"
                                x-on:input="
                                    let v = $event.target.value.replace(/\D/g, '');
                                    v = (parseInt(v || 0) / 100).toFixed(2);
                                    $event.target.value = v.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                                "
                            />
                        </div>
                        <x-input-error :messages="$errors->get('valor_da_receita')" class="mt-1" />
                    </div>

                    {{-- Data --}}
                    <div>
                        <x-input-label for="edit_data" value="Data" />
                        <x-text-input
                            id="edit_data"
                            name="data"
                            type="date"
                            class="mt-1 block w-full"
                            x-bind:value="editando ? editando._dataFormatada : ''"
                        />
                        <x-input-error :messages="$errors->get('data')" class="mt-1" />
                    </div>

                </div>

                {{-- Seção Fixo --}}
                <div class="mt-4 bg-gray-950/60 border border-gray-800/60 p-4 rounded-lg">
                    <h4 class="text-sm font-semibold text-gray-300 mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Recorrência
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- Toggle Fixo --}}
                        <div>
                            <x-input-label for="edit_is_fixed" value="Receita Fixa?" />
                            <label class="relative inline-flex items-center cursor-pointer mt-2">
                                <input
                                    type="checkbox"
                                    name="is_fixed"
                                    id="edit_is_fixed"
                                    class="sr-only peer"
                                    value="1"
                                    x-bind:checked="editando ? editando.is_fixed : false"
                                >
                                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-800
                                            rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white
                                            after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white
                                            after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5
                                            after:transition-all peer-checked:bg-indigo-600"></div>
                                <span class="ml-3 text-sm font-medium text-gray-300">Ativar se for recorrente</span>
                            </label>
                        </div>

                        {{-- Duração --}}
                        <div>
                            <x-input-label for="edit_duracao_meses" value="Duração da Receita" />
                            <select
                                id="edit_duracao_meses"
                                name="duracao_meses"
                                class="mt-1 block w-full border-gray-700 bg-gray-900 text-gray-300
                                       focus:border-indigo-500 focus:ring-indigo-600 rounded-md shadow-sm"
                                x-bind:value="editando ? editando.duracao_meses : 2"
                            >
                                <option value="1">1 mês</option>
                                <option value="2">Mensal (2 meses)</option>
                                <optgroup label="Períodos curtos">
                                    <option value="3">3 meses (Trimestral)</option>
                                    <option value="6">6 meses (Semestral)</option>
                                </optgroup>
                                <optgroup label="Anual (Até 4 anos)">
                                    <option value="12">12 meses (1 ano)</option>
                                    <option value="24">24 meses (2 anos)</option>
                                    <option value="36">36 meses (3 anos)</option>
                                    <option value="48">48 meses (4 anos)</option>
                                </optgroup>
                            </select>
                            <x-input-error :messages="$errors->get('duracao_meses')" class="mt-1" />
                        </div>

                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close-modal', 'editar-receita')">
                        Cancelar
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        Salvar Alterações
                    </x-primary-button>
                </div>

            </form>
        </div>
    </x-modal>

    {{-- ===================================================
         MODAL DE EXCLUSÃO — confirmar remoção (deletando)
         =================================================== --}}
    <x-modal name="excluir-receita" maxWidth="md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-100">Excluir Receita</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Confirmação necessária</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-rose-600/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3"/>
                    </svg>
                </div>
            </div>

            <p class="text-sm text-gray-300">
                Tem certeza que deseja excluir:
                <span class="font-medium text-gray-100" x-text="deletando ? deletando.name : ''"></span>
                ,
                <span class="font-mono text-amber-300 ml-1" x-text="deletando ? formatValor(deletando.valor_da_receita) : ''"></span>
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close-modal', 'excluir-receita')">
                    Cancelar
                </x-secondary-button>
                <x-danger-button type="button" @click="confirmarDelete(); $dispatch('close-modal', 'excluir-receita')">
                    Excluir
                </x-danger-button>
            </div>
        </div>
    </x-modal>

</div>