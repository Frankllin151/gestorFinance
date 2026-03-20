{{--
    Sidebar Layout
    Inclua este arquivo em: resources/views/layouts/sidebar.blade.php
    
    Usa os componentes:
    - x-application-logo
    - x-nav-link
--}}

<aside
    class="fixed inset-y-0 left-0 z-30 flex flex-col w-64 bg-gray-900 border-r border-gray-800/60 transform transition-transform duration-200 ease-in-out
           lg:relative lg:translate-x-0 lg:flex lg:shrink-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    x-cloak
>
    {{-- Logo --}}
    <div class="flex items-center gap-3 h-16 px-6 border-b border-gray-800/60 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="block h-8 w-auto fill-current text-indigo-400" />
            <span class="text-sm font-semibold text-gray-100 truncate">
                {{ config('app.name', 'Laravel') }}
            </span>
        </a>

        {{-- Fechar sidebar no mobile --}}
        <button
            @click="sidebarOpen = false"
            class="ml-auto p-1 rounded text-gray-400 hover:text-gray-200 lg:hidden"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

        {{-- Seção Principal --}}
        <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-widest text-gray-500">
            Principal
        </p>

        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   text-gray-300 hover:bg-gray-800 hover:text-white
                   [&.active]:bg-indigo-600/20 [&.active]:text-indigo-400 [&.active]:border-l-2 [&.active]:border-indigo-500">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            {{ __('Dashboard') }}
        </x-nav-link>

        {{-- Seção Gestão (exemplo - customize conforme suas rotas) --}}
        <p class="px-3 pt-4 mb-2 text-xs font-semibold uppercase tracking-widest text-gray-500">
            Gestão
        </p>
              {{-- Receitas --}}
         <x-nav-link :href="route('receitas.index')" :active="request()->routeIs('receitas.index')"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   text-gray-300 hover:bg-gray-800 hover:text-white">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            {{ __('Receitas') }}
        </x-nav-link>
        {{--Distribuição--}}
          <x-nav-link :href="route('distribuicao.index')" :active="request()->routeIs('distribuicao.index')"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   text-gray-300 hover:bg-gray-800 hover:text-white">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            {{ __('Distribuição') }}
        </x-nav-link>

       
        {{-- Despesas --}}
        
         <x-nav-link :href="route('despesas.index')" :active="request()->routeIs('despesas.index')"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   text-gray-300 hover:bg-gray-800 hover:text-white">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            {{ __('Despesas') }}
        </x-nav-link>
         <x-nav-link :href="route('investimento.index')" :active="request()->routeIs('investimentos.index')"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   text-gray-300 hover:bg-gray-800 hover:text-white">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            {{ __('Investimentos') }}
        </x-nav-link>

        {{-- Configurações --}}
        <p class="px-3 pt-4 mb-2 text-xs font-semibold uppercase tracking-widest text-gray-500">
            Sistema
        </p>

        <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile*')"
            class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                   text-gray-300 hover:bg-gray-800 hover:text-white">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            {{ __('Perfil') }}
        </x-nav-link>

    </nav>

    {{-- Rodapé da Sidebar --}}
    <div class="shrink-0 border-t border-gray-800/60 p-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-xs font-bold text-white shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-gray-200 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>

</aside>