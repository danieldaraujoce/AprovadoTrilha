<!DOCTYPE html>
<html lang="pt-br" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-900 text-gray-300 flex">

    <aside class="w-64 flex-shrink-0 bg-gray-800 p-4 flex flex-col">
        <div class="flex items-center justify-center h-16 mb-4">
            <h1 class="text-2xl font-extrabold text-white">Trilha<span class="text-green-400">Do</span>Aprovado</h1>
        </div>

        <nav class="mt-6 flex-1 flex flex-col justify-between">
            <div class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h7.5" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                
                <p class="px-4 pt-8 text-xs font-semibold uppercase text-gray-500">Conteúdo</p>

                <a href="{{ route('admin.enem.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.enem.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0l-.07.002z" />
                    </svg>
                    <span>ENEM</span>
                </a>

                <a href="{{ route('admin.obmep.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.obmep.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286zm0 13.036h.008v.008h-.008v-.008z" />
                    </svg>
                    <span>OBMEP</span>
                </a>

                <a href="{{ route('admin.saeb.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.saeb.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                   <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                       <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 100 15 7.5 7.5 0 000-15z" />
                       <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.2-5.2" />
                   </svg>
                   <span>SAEB</span>
                </a>

                <a href="{{ route('admin.spaece.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.spaece.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                   <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 2.25v8.25M21 12v8.25M3 12v8.25m18-13.5l-9 6-9-6" />
                   </svg>
                   <span>SPAECE</span>
                </a>
                
                <div x-data="{ open: {{ request()->routeIs('admin.concursos.*') || request()->routeIs('admin.bancas.*') || request()->routeIs('admin.orgaos.*') || request()->routeIs('admin.cargos.*') || request()->routeIs('admin.competencias.*') ? 'true' : 'false' }} }">
                    <a href="#" @click.prevent="open = !open" 
                       class="flex items-center justify-between px-4 py-2 rounded-md font-semibold {{ (request()->routeIs('admin.concursos.*') || request()->routeIs('admin.bancas.*') || request()->routeIs('admin.orgaos.*') || request()->routeIs('admin.cargos.*') || request()->routeIs('admin.competencias.*')) ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 2.25v8.25M21 12v8.25M3 12v8.25m18-13.5l-9 6-9-6" />
                            </svg>
                            <span>Concursos</span>
                        </div>
                        <svg class="h-4 w-4 transform transition-transform" :class="{'rotate-90': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                    <div x-show="open" x-transition class="mt-1 space-y-1 pl-8">
                        <a href="{{ route('admin.concursos.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.concursos.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Gerir Concursos</a>
                        <a href="{{ route('admin.cargos.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.cargos.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Gerir Cargos</a>
                        <a href="{{ route('admin.competencias.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.competencias.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Gerir Competências</a>
                        <a href="{{ route('admin.bancas.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.bancas.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Gerir Bancas</a>
                        <a href="{{ route('admin.orgaos.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.orgaos.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Gerir Órgãos</a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->routeIs('admin.cursos.*') || request()->routeIs('admin.categorias.*') ? 'true' : 'false' }} }">
                    <a href="#" @click.prevent="open = !open" class="flex items-center justify-between px-4 py-2 rounded-md font-semibold {{ (request()->routeIs('admin.cursos.*') || request()->routeIs('admin.categorias.*')) ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" />
                            </svg>
                            <span>Cursos</span>
                        </div>
                        <svg class="h-4 w-4 transform transition-transform" :class="{'rotate-90': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                    <div x-show="open" x-transition class="mt-1 space-y-1 pl-8">
                        <a href="{{ route('admin.cursos.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.cursos.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Todos os Cursos</a>
                        <a href="{{ route('admin.categorias.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.categorias.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Categorias</a>
                    </div>
                </div>

                <div x-data="{ open: {{ request()->routeIs('admin.redacao-temas.*') || request()->routeIs('admin.redacao-correcoes.*') ? 'true' : 'false' }} }">
                    <a href="#" @click.prevent="open = !open" 
                       class="flex items-center justify-between px-4 py-2 rounded-md font-semibold {{ (request()->routeIs('admin.redacao-temas.*') || request()->routeIs('admin.redacao-correcoes.*')) ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                            </svg>
                            <span>Redação</span>
                        </div>
                        <svg class="h-4 w-4 transform transition-transform" :class="{'rotate-90': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    </a>
                    <div x-show="open" x-transition class="mt-1 space-y-1 pl-8">
                        <a href="{{ route('admin.redacao-temas.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.redacao-temas.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Gerenciar Temas</a>
                        <a href="{{ route('admin.redacao-correcoes.index') }}" class="block px-4 py-2 text-sm rounded-md font-semibold {{ request()->routeIs('admin.redacao-correcoes.*') ? 'text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">Central de Correção</a>
                    </div>
                </div>

                <a href="{{ route('admin.areas-de-conhecimento.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.areas-de-conhecimento.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25A2.25 2.25 0 0113.5 8.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Área Conhecimento</span>
                </a>

                <a href="{{ route('admin.topicos.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.topicos.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                    </svg>
                    <span>Tópicos</span>
                </a>

                <a href="{{ route('admin.niveis.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.niveis.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9a9 9 0 119 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 18.75h.008v.008h-.008v-.008zM4.5 18.75h.008v.008h-.008v-.008zM12 15.75h.008v.008h-.008v-.008zM12 9.75h.008v.008h-.008V9.75z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12.75l-3 3-3-3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v12" />
                    </svg>
                    <span>Gerir Níveis</span>
                </a>
                
                <a href="{{ route('admin.planos.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.planos.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    <span>Planos e Promo</span>
                </a>

                <a href="{{ route('admin.solicitacoes.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.solicitacoes.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12.75h3.75a3.375 3.375 0 003.375-3.375V9.375" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 13.5l3 3m0 0l3-3m-3 3v-6m1.06-4.19l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                    </svg>
                    <span>Solicitações</span>
                </a>

                <a href="{{ route('admin.feedback.index') }}" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.feedback.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m2.25 2.25H15M3.75 21h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v13.5A1.5 1.5 0 003.75 21z" />
                    </svg>
                    <span>Feedbacks</span>
                </a>

                <p class="px-4 pt-8 text-xs font-semibold uppercase text-gray-500">Gestão</p>

                <a href="{{ route('admin.alunos.index') }}" 
                   class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold {{ request()->routeIs('admin.alunos.*') ? 'bg-green-500/10 text-green-300' : 'hover:bg-gray-700 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <span>Alunos</span>
                </a>
                
                <a href="#" class="flex items-center space-x-3 px-4 py-2 rounded-md font-semibold hover:bg-gray-700 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span>Configurações</span>
                </a>
            </div>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col">
        <header class="bg-gray-800/50 border-b border-gray-700/50 flex items-center justify-end h-20 px-6">
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center space-x-3">
                    <img src="https://i.pravatar.cc/150?u={{ auth()->id() }}" alt="Avatar do Admin" class="h-10 w-10 rounded-full">
                    <span class="hidden md:inline font-semibold">{{ auth()->user()->first_name }}</span>
                    <svg class="h-5 w-5 hidden md:inline text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                </button>
                
                <div x-show="open" @click.away="open = false" x-cloak
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-64 bg-gray-800 border border-gray-700 rounded-lg shadow-xl origin-top-right">
                    
                    <div class="px-4 py-3 border-b border-gray-700">
                        <p class="text-sm font-semibold text-white">{{ auth()->user()->first_name . ' ' . auth()->user()->last_name }}</p>
                        <p class="text-sm text-gray-400 truncate">{{ auth()->user()->email }}</p>
                    </div>

                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            <span>Editar Perfil</span>
                        </a>
                        <a href="#" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.79 4 4s-1.79 4-4 4-4-1.79-4-4a4.006 4.006 0 011.522-3.162z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v2m0 18v2M4.22 4.22l1.415 1.415m12.727 12.727l1.415 1.415M1 12h2m18 0h2M4.22 19.78l1.415-1.415M18.364 5.636l1.415-1.415" /></svg>
                            <span>Suporte</span>
                        </a>
                         <a href="#" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span>Configurações</span>
                        </a>
                    </div>
                    
                    <hr class="border-gray-700">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center space-x-3 px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            <span>Sair</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-10">
            @yield('content')
        </main>

        <footer class="text-center p-4 text-sm text-gray-500 border-t border-gray-700/50">
            Copyright &copy; {{ date('Y') }} - Trilha do Aprovado. Todos os direitos reservados.
        </footer>
    </div>

</body>
</html>