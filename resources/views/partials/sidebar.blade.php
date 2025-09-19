@php
    $user = auth()->user();
    $aluno = $user->aluno;
    $assinaturaAtiva = $aluno ? $aluno->temAssinaturaAtiva() : false;
@endphp

<aside class="w-72 flex-shrink-0 bg-gray-900/70 border-r border-gray-700/50 flex flex-col">
    {{-- CABEÇALHO DA SIDEBAR --}}
    <div class="p-6 flex justify-between items-center border-b border-gray-700/50 h-20">
        <a href="{{ route('aluno.dashboard') }}" class="text-2xl font-extrabold text-white">
            Trilha<span class="text-green-400">Do</span>Aprovado
        </a>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-6">
        {{-- INFORMAÇÕES GERAIS DO USUÁRIO --}}
        <div>
            <div class="flex items-center space-x-4">
                <img class="h-16 w-16 rounded-full object-cover" 
                     src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->first_name . ' ' . $user->last_name) . '&color=7F9CF5&background=111827' }}" 
                     alt="Avatar de {{ $user->first_name }}">
                <div>
                    <p class="text-sm text-gray-400">Olá,</p>
                    <p class="font-bold text-lg text-white">{{ $user->first_name }}</p>
                </div>
            </div>
        </div>

        {{-- BLOCO CONDICIONAL: SÓ MOSTRA PARA ASSINANTES ATIVOS --}}
        @if ($assinaturaAtiva && $aluno)
            <div>
                {{-- BARRA DE PROGRESSO --}}
                @if (isset($progressData))
                    <div class="mt-4">
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $progressData['percentagem'] }}%"></div>
                        </div>
                        <p class="text-right text-xs text-gray-400 mt-1">{{ $progressData['texto_progresso'] }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-gray-800/50 rounded-lg p-4 text-center space-y-4">
                <div class="flex justify-center items-center space-x-2 text-white">
                    <svg class="h-6 w-6 text-orange-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    <span class="font-bold text-lg">Nível {{ $aluno->nivel->nome ?? 'Iniciante' }}</span>
                </div>
                 <div class="flex justify-center items-center space-x-2 text-white">
                    <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 01-2.25 2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 013 12m18 0v-1.28a2.25 2.25 0 00-2.148-2.245L18.5 8.25l-1.42-1.42a2.25 2.25 0 00-3.182 0l-1.42 1.42-1.152.215a2.25 2.25 0 00-2.148 2.245v1.28m18 0a2.25 2.25 0 01-2.25 2.25h-1.5a3 3 0 11-6 0h-1.5A2.25 2.25 0 013 12m18 0v-1.28" /></svg>
                    <span class="font-bold text-lg">{{ $aluno->tokens }} Tokens</span>
                </div>
            </div>
            
            <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Status da Conta</p>
                <p class="font-bold text-green-400">Acesso Ativo</p>
            </div>
        @else
            <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Status da Conta</p>
                <p class="font-bold text-white">Inativo</p>
            </div>
        @endif
        
        <nav class="flex-1 space-y-2">
            {{-- LINK DO DASHBOARD CONDICIONAL --}}
            
                <a href="{{ route('aluno.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-md text-gray-300 {{ request()->routeIs('aluno.dashboard') ? 'bg-gray-700 text-white' : 'hover:bg-gray-700/50 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Dashboard</span>
                </a>
           

            {{-- LINKS SEMPRE VISÍVEIS --}}
            <a href="{{ route('aluno.ranking.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-md text-gray-300 {{ request()->routeIs('aluno.ranking.index') ? 'bg-gray-700 text-white' : 'hover:bg-gray-700/50 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                <span>Ranking</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-3 rounded-md text-gray-300 {{ request()->routeIs('profile.edit') ? 'bg-gray-700 text-white' : 'hover:bg-gray-700/50 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <span>Minha Conta</span>
            </a>
            <a href="{{ route('aluno.planos.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-md text-gray-300 {{ request()->routeIs('aluno.planos.index') ? 'bg-gray-700 text-white' : 'hover:bg-gray-700/50 hover:text-white' }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
                <span>Planos e Promo</span>
            </a>
        </nav>
    </div>

    {{-- RODAPÉ DA SIDEBAR --}}
    <div class="p-6 border-t border-gray-700/50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}"
            onclick="event.preventDefault(); this.closest('form').submit();"
            class="w-full text-left flex items-center space-x-3 px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Sair</span>
            </a>
        </form>
    </div>
</aside>