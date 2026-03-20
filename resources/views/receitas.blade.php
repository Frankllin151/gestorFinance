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
            {{ __('Receitas') }}
        </h2>
    </x-slot>
   {{-- Você está logado --}}
    <div class="bg-gray-900 border border-gray-800/60 rounded-xl p-6">
       <div class="flex justify-between gap-2">
        <h4 class="text-[20px] font-bold">Receitas: R$ {{ $Total_de_receitas_no_Ano > 0 ? number_format($Total_de_receitas_no_Ano / 100, 2, ',', '.') : '0,00' }}</h4>
        <x-primary-button
        x-data=""
        x-on:click="$dispatch('open-modal', 'adicionar-receita')"
        >Adicionar Receita</x-primary-button>
       </div>

   <x-card/>
</div>


 <!---Modal-->
    <x-modal name="adicionar-receita" :show="false" maxWidth="2xl">
    <div class="p-6">
        <h2 class="text-lg font-medium ">
            Adicionar Receita
        </h2>

        <form method="POST" action="{{ route('receitas.store') }}">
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
        <x-input-label for="valor_da_receita" value="Valor" />
        <x-text-input id="valor_da_receita" name="valor_da_receita" type="text" class="mt-1 block w-full" />
    </div>

    <!-- Campo 4 -->
    <div>
        <x-input-label for="data" value="Data" />
        <x-text-input id="data" name="data" type="date" class="mt-1 block w-full" />
    </div>

</div>
<div class="mt-4 bg-gray-900 border border-gray-800/60 p-2 rounded-lg gap-2">
    <h4 class="text-lg font-bold">Fixo</h4>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <x-input-label for="is_fixed" value="Receita Fixa?" />
        <label class="relative inline-flex items-center cursor-pointer mt-2">
            <input type="checkbox" name="is_fixed" id="is_fixed" class="sr-only peer" value="1">
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 dark:peer-focus:ring-indigo-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-indigo-600"></div>
            <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">Ativar se for recorrente</span>
        </label>
    </div>

    <div>
        <x-input-label for="duracao_meses" value="Duração da Receita" />
        <select id="duracao_meses" name="duracao_meses" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            <option value="1">Mensal (1 mês)</option>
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
    </div>
</div>
</div>
            
            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close-modal', 'adicionar-receita')">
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
    const inputValor = document.getElementById('valor_da_receita');

    inputValor.addEventListener('input', function (e) {
        let value = e.target.value;

        // 1. Remove tudo o que não for dígito (letras, símbolos, etc)
        value = value.replace(/\D/g, "");

        // 2. Transforma em número e formata com centavos
        // Ex: "2000" vira "20,00"
        value = (value / 100).toFixed(2) + "";

        // 3. Troca o ponto pela vírgula
        value = value.replace(".", ",");

        // 4. Adiciona o ponto de milhar
        // Ex: "2000,00" vira "2.000,00"
        value = value.replace(/(\d)(\d{3})(\d{3}),/g, "$1.$2.$3,");
        value = value.replace(/(\d)(\d{3}),/g, "$1.$2,");

        // 5. Adiciona o prefixo (opcional)
        e.target.value = value ? 'R$ ' + value : '';
    });
</script>
</x-app-layout>