<x-app-layout>
    {{-- feedback toast shown after create --}}
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-4 right-4 z-50 bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg"
        >
            {{ session('success') }}
        </div>
    @endif

    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-100">
            {{ __('Despesas') }}
        </h2>
    </x-slot>

    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6">
       <div class="flex justify-between gap-2">
        <h4 class="text-[20px] font-bold">
            Despesas: R$ {{ $Total_de_despesas_no_Ano > 0 ? number_format($Total_de_despesas_no_Ano / 100, 2, ',', '.') : '0,00' }}
        </h4>
        <x-primary-button
            x-data=""
            x-on:click="$dispatch('open-modal', 'adicionar-despesa')"
        >Adicionar Despesa</x-primary-button>
       </div>

       {{-- orçamento e restante --}}
       <div class="mt-4 flex flex-col sm:flex-row gap-4">
           <div class="text-sm text-gray-300">
               Orçamento mensal: <span class="text-emerald-400 font-semibold">
                   R$ {{ isset($ValorDespesas) ? number_format($ValorDespesas / 100, 2, ',', '.') : '0,00' }}
               </span>
           </div>
           <div class="text-sm text-gray-300">
               Total gasto neste mês: <span class="text-rose-400 font-semibold">
                   R$ {{ isset($despesasMes) ? number_format($despesasMes / 100, 2, ',', '.') : '0,00' }}
               </span>
           </div>
           <div class="text-sm text-gray-300">
               Restante: <span class="text-emerald-200 font-semibold">
                   R$ {{ number_format($restante / 100, 2, ',', '.') }}
               </span>
           </div>
       </div>

       <x-despesas-table :despesas="$despesas" />
    </div>

    <!---Modal adiciona despesa -->
    <x-modal name="adicionar-despesa" :show="false" maxWidth="2xl">
    <div class="p-6">
        <h2 class="text-lg font-medium ">
            Adicionar Despesa
        </h2>

        <form method="POST" action="{{ route('despesas.store') }}">
            @csrf

           <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    
    <!-- Campo 1 -->
    <div>
        <x-input-label for="name" value="Nome" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" />
    </div>

    <!-- Campo 2 -->
    <div>
        <x-input-label for="description" value="Descrição Opcional" />
        <x-text-input id="description" name="description" type="text" class="mt-1 block w-full" />
    </div>

    <!-- Campo 3 -->
    <div>
        <x-input-label for="valor_da_despesas" value="Valor" />
        <x-text-input id="valor_da_despesas" name="valor_da_despesas" type="text" class="mt-1 block w-full" />
    </div>

    <!-- Campo 4 -->
    <div>
        <x-input-label for="data" value="Data" />
        <x-text-input id="data" name="data" type="date" class="mt-1 block w-full" />
    </div>

</div>
            
            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close-modal', 'adicionar-despesa')">
                    Cancelar
                </x-secondary-button>

                <x-primary-button class="ml-3">
                    Salvar
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>

<script>
    const inputValor = document.getElementById('valor_da_despesas');

    inputValor.addEventListener('input', function (e) {
        let value = e.target.value;
        value = value.replace(/\D/g, "");
        value = (value / 100).toFixed(2) + "";
        value = value.replace(".", ",");
        value = value.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
        value = value.replace(/(\d)(\d{3}),/g, "$1.$2,");
        e.target.value = value ? 'R$ ' + value : '';
    });
</script>
</x-app-layout>