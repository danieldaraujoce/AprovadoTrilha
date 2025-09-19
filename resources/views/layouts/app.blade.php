<!DOCTYPE html>
<html lang="pt-br" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trilha do Aprovado')</title>

    {{-- Scripts e Estilos --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Alpine.js adicionado para interatividade --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #030712; color: #f9fafb; }
        [x-cloak] { display: none !important; }
        .swal2-popup { background: #1f2937 !important; color: #f9fafb !important; }
        .swal2-title { color: #f9fafb !important; }
        .swal2-html-container { color: #d1d5db !important; text-align: left !important; }
        .changelog-list { list-style-position: inside; padding-left: 1.5rem; }
        .changelog-list li { margin-bottom: 0.5rem; }
    </style>

</head>

<body class="min-h-screen bg-gray-900">

<div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-900">
    
    {{-- Sidebar para Desktop (escondida em mobile, visível a partir de lg) --}}
    <div class="hidden lg:flex lg:flex-shrink-0">
        @include('partials.sidebar')
    </div>

    {{-- Sidebar para Mobile (overlay) --}}
    <div x-show="sidebarOpen" @click.away="sidebarOpen = false" x-cloak class="fixed inset-0 z-40 flex">
        <aside class="relative flex w-72 max-w-xs flex-1 flex-col"
               x-transition:enter="transition ease-in-out duration-300 transform"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in-out duration-300 transform"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full">
            
            <div class="absolute top-0 right-0 -mr-14 p-1">
                <button type="button" @click="sidebarOpen = false" class="flex h-12 w-12 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            @include('partials.sidebar')
        </aside>
    </div>

    <div class="flex-1 flex flex-col overflow-hidden">
        {{-- Header para Mobile com botão Hamburger --}}
        <header class="lg:hidden bg-gray-900/70 border-b border-gray-700/50 p-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('aluno.dashboard') }}" class="text-2xl font-extrabold text-green-400">
                    MASTER<span class="text-white">LEGACY</span>
                </a>
                <button @click.stop="sidebarOpen = !sidebarOpen" class="p-2 text-gray-400 hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 sm:p-8 md:p-10">
            @yield('content')
        </main>

        <footer class="text-center p-8 text-sm text-gray-500 border-t border-gray-700/50">
            Copyright &copy; {{ date('Y') }} - Trilha do Aprovado. Todos os direitos reservados.
        </footer>

    </div>
</div>

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
{{-- SweetAlert2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- SCRIPT DO CHANGELOG --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @auth
            const latestVersion = '{{ config('changelog.latest_version') }}';
            const userSeenVersion = '{{ auth()->user()->last_seen_changelog }}';

            if (latestVersion && userSeenVersion !== latestVersion) {
                const changelogData = @json(config('changelog.versions')[config('changelog.latest_version')]);
                
                let featuresHtml = '<ul class="changelog-list">';
                changelogData.features.forEach(feature => {
                    featuresHtml += `<li>✅ ${feature}</li>`;
                });
                featuresHtml += '</ul>';

                Swal.fire({
                    title: `O que há de novo? (v${latestVersion})`,
                    html: featuresHtml,
                    icon: 'info',
                    confirmButtonText: 'Entendi!',
                    customClass: {
                        popup: 'swal2-popup'
                    }
                }).then(() => {
                    fetch('{{ route('changelog.seen') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                });
            }
        @endauth
    });
</script>

{{-- Script para ativar o SweetAlert2 com base nas mensagens da sessão do Laravel --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: '{{ session('error') }}'
            });
        @endif

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: '{{ session('info') }}'
            });
        @endif
    });
</script>

@stack('scripts')

</body>
</html>