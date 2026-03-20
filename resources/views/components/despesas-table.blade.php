{{--
    Componente: Tabela de Despesas com Modal de Edição
    Caminho: resources/views/components/despesas-table.blade.php
    Uso: <x-despesas-table :despesas="$despesas" />
--}}

@props(['despesas'])

<div
    x-data="{
        allDespesas: {{ json_encode($despesas) }},
        search: '',
        sortValor: 'none',
        perPage: 10,
        currentPage: 1,
        dateFrom: '',
        dateTo: '',

        {{-- objeto que está sendo editado/deletado --}}
        editando: null,
        deletando: null,

        abrirModal(despesa) {
            this.editando = { ...despesa };
            this.editando._valorFormatado = (despesa.valor_da_despesas / 100)
                .toFixed(2)
                .replace('.', ',')
                .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            this.editando._dataFormatada = despesa.data
                ? despesa.data.substring(0, 10)
                : '';
            this.$dispatch('open-modal', 'editar-despesa');
        },

        abrirModalDelete(despesa) {
            this.deletando = { ...despesa };
            this.deletando._valorFormatado = (despesa.valor_da_despesas / 100)
                .toFixed(2)
                .replace('.', ',')
                .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            this.$dispatch('open-modal', 'excluir-despesa');
        },

        confirmarDelete() {
            if (this.deletando) {
                document.getElementById('form-delete-' + this.deletando.id).submit();
            }
        },

        get filtered() {
            let data = this.allDespesas;
            if (this.search.trim()) {
                const q = this.search.toLowerCase();
                data = data.filter(r =>
                    r.name.toLowerCase().includes(q) ||
                    (r.description && r.description.toLowerCase().includes(q))
                );
            }
            // filtrar por intervalo de datas (se especificado)
            if (this.dateFrom) {
                const from = new Date(this.dateFrom);
                data = data.filter(r => {
                    if (!r.data) return false;
                    const d = new Date(r.data.substring(0, 10));
                    return d >= from;
                });
            }
            if (this.dateTo) {
                const to = new Date(this.dateTo);
                data = data.filter(r => {
                    if (!r.data) return false;
                    const d = new Date(r.data.substring(0, 10));
                    return d <= to;
                });
            }
            if (this.sortValor === 'asc') data = [...data].sort((a, b) => a.valor_da_despesas - b.valor_da_despesas);
            if (this.sortValor === 'desc') data = [...data].sort((a, b) => b.valor_da_despesas - a.valor_da_despesas);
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
            return this.filtered.reduce((acc, r) => acc + r.valor_da_despesas, 0);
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
        $watch('sortValor', () => resetPage());
        $watch('perPage', () => resetPage());
        $watch('dateFrom', () => resetPage());
        $watch('dateTo', () => resetPage());
    "
    class="space-y-4"
>

    {{-- filtros simples --}}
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
            
            <!-- filtros de data -->
            <div class="flex items-center gap-2">
                <input type="date" x-model="dateFrom" class="bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg px-3 py-2.5" placeholder="De" />
                <input type="date" x-model="dateTo" class="bg-gray-800 border border-gray-700/60 text-gray-200 text-sm rounded-lg px-3 py-2.5" placeholder="Até" />
                <button @click="dateFrom=''; dateTo=''; resetPage()" class="text-xs bg-gray-800 border border-gray-700/60 text-gray-200 rounded-lg px-3 py-2.5">Limpar datas</button>
            </div>
        </div>

        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-800/60">
            <p class="text-xs text-gray-500">
                Exibindo <span class="text-gray-300 font-medium" x-text="paginated.length"></span>
                de <span class="text-gray-300 font-medium" x-text="filtered.length"></span> despesas
            </p>
            <p class="text-xs text-gray-500">
                Total filtrado: <span class="text-emerald-400 font-semibold" x-text="formatValor(totalValor)"></span>
            </p>
        </div>
    </div>

    {{-- tabela --}}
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
                        <th class="text-center px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500 hidden lg:table-cell">Data</th>
                        <th class="text-center px-6 py-4 text-xs font-semibold uppercase tracking-widest text-gray-500">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-800/40">

                    <template x-if="paginated.length === 0">
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-gray-800 flex items-center justify-center">
                                        <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">Nenhuma despesa encontrada</p>
                                    <button @click="search = ''; sortValor = 'none'"
                                            class="text-xs text-emerald-400 hover:text-emerald-300 transition-colors">
                                        Limpar filtros
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>

                    <template x-for="desp in paginated" :key="desp.id">
                        <tr class="hover:bg-gray-800/40 transition-colors group">

                            <td class="px-6 py-4 text-gray-600 text-xs" x-text="desp.id"></td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-600/20 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <span class="text-gray-200 font-medium truncate max-w-[180px]" x-text="desp.name"></span>
                                </div>
                            </td>

                            <td class="px-6 py-4 hidden md:table-cell">
                                <span class="text-gray-400 text-xs truncate max-w-[200px] block" x-text="desp.description || '—'"></span>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <span class="text-rose-400 font-semibold tabular-nums" x-text="formatValor(desp.valor_da_despesas)"></span>
                            </td>

                            <td class="px-6 py-4 text-center hidden lg:table-cell">
                                <span class="text-gray-400 text-xs" x-text="formatData(desp.data)"></span>
                            </td>

                            {{-- ações --}}
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity">

                                    <button
                                        @click="abrirModal(desp)"
                                        class="p-1.5 rounded-lg text-gray-400 hover:text-emerald-400 hover:bg-emerald-600/10 transition-colors"
                                        title="Editar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    <button
                                        @click="abrirModalDelete(desp)"
                                        class="p-1.5 rounded-lg text-gray-400 hover:text-rose-400 hover:bg-rose-600/10 transition-colors"
                                        title="Excluir">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>

                                    <form :id="'form-delete-' + desp.id"
                                          :action="`/dashboard/despesas/${desp.id}`"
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

        {{-- paginação --}}
        <div class="border-t border-gray-800/60 px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4"
             x-show="filtered.length > 0">

            <p class="text-xs text-gray-500 order-2 sm:order-1">
                Página <span class="text-gray-300 font-medium" x-text="currentPage"></span>
                de <span class="text-gray-300 font-medium" x-text="totalPages"></span>
            </p>

            <div class="flex items:center gap-1 order-1 sm:order-2">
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
                                ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/40'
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

    {{-- modal edição --}}
    <x-modal name="editar-despesa" maxWidth="2xl">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-100">Editar Despesa</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        ID: <span class="text-emerald-400 font-mono" x-text="editando ? '#' + editando.id : ''"></span>
                    </p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-600/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>

            <form method="POST"
                  x-bind:action="editando ? `/dashboard/despesas/${editando.id}` : '#'">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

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

                    <div>
                        <x-input-label for="edit_valor" value="Valor" />
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm pointer-events-none">R$</span>
                            <x-text-input
                                id="edit_valor"
                                name="valor_da_despesas"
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
                        <x-input-error :messages="$errors->get('valor_da_despesas')" class="mt-1" />
                    </div>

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

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close-modal', 'editar-despesa')">
                        Cancelar
                    </x-secondary-button>
                    <x-primary-button type="submit">
                        Salvar Alterações
                    </x-primary-button>
                </div>

            </form>
        </div>
    </x-modal>

    {{-- modal exclusão --}}
    <x-modal name="excluir-despesa" maxWidth="md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-100">Excluir Despesa</h3>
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
                <span class="font-mono text-rose-300 ml-1" x-text="deletando ? formatValor(deletando.valor_da_despesas) : ''"></span>
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close-modal', 'excluir-despesa')">
                    Cancelar
                </x-secondary-button>
                <x-danger-button type="button" @click="confirmarDelete(); $dispatch('close-modal', 'excluir-despesa')">
                    Excluir
                </x-danger-button>
            </div>
        </div>
    </x-modal>

</div>
