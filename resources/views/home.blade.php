<!DOCTYPE html>
<html lang="pt-br" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trilha do Aprovado - Sua Vaga no ENEM Garantida com IA</title>

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Fontes do Google --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #030712;
            color: #f9fafb;
        }
        .text-gradient {
            background: -webkit-linear-gradient(45deg, #10B981, #34D399, #A7F3D0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Efeito de overlay suave para a imagem de fundo */
        .hero-bg::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(3, 7, 18, 0.7);
            z-index: 1;
        }
    </style>
</head>
<body class="antialiased">

<div class="relative min-h-screen">
    
    <header class="absolute top-0 left-0 w-full z-20 p-6">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-white">
                Trilha<span class="text-green-400">Do</span>Aprovado
            </a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors">HOME</a>
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors">LOGIN</a>
                <a href="{{ route('register') }}" class="bg-green-500 text-white font-bold py-2 px-5 rounded-lg hover:bg-green-600 transition-all">
                    CADASTRAR
                </a>
            </div>
            <div class="md:hidden">
                 <a href="{{ route('register') }}" class="bg-green-500 text-white font-bold py-2 px-5 rounded-lg hover:bg-green-600 transition-all">
                    ENTRAR
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section class="relative min-h-screen flex items-center pt-24 pb-12 hero-bg bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1742&q=80');">
            <div class="container mx-auto text-center px-6 relative z-10">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black uppercase tracking-tighter">
                    Sua Aprovação no <span class="text-gradient">ENEM</span> Começa Agora
                </h1>
                <p class="mt-6 max-w-3xl mx-auto text-lg md:text-xl text-gray-300">
                    Nossa Plataforma cria uma trilha de estudos única para você, focada exatamente no que cai na prova e nas suas dificuldades. Pare de perder tempo com o que não importa.
                </p>
                <div class="mt-10">
                    <a href="{{ route('register') }}" class="bg-green-500 text-white font-extrabold py-4 px-10 rounded-xl text-lg hover:bg-green-600 transition-all transform hover:scale-105">
                        CRIE SUA TRILHA DE APROVAÇÃO
                    </a>
                </div>
            </div>
        </section>

        <section class="py-20 bg-gray-900">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-bold mb-4">Uma Plataforma de Outro Nível</h2>
                <p class="text-gray-400 mb-12">Ferramentas desenhadas para a sua performance máxima.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50">
                        <svg class="h-12 w-12 mx-auto mb-4 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                        <h3 class="text-2xl font-bold text-white mb-3">Trilhas Adaptativas</h3>
                        <p class="text-gray-400">Seu caminho é recalculado a cada exercício para focar nos seus pontos fracos e acelerar nos fortes.</p>
                    </div>
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50">
                        <svg class="h-12 w-12 mx-auto mb-4 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V8.25a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 8.25v7.5a2.25 2.25 0 002.25 2.25z" /></svg>
                        <h3 class="text-2xl font-bold text-white mb-3">Conteúdo Exclusivo</h3>
                        <p class="text-gray-400">Resumos, exercícios e simulados gerados sob medida para seu nível e estilo de aprendizado.</p>
                    </div>
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50">
                        <svg class="h-12 w-12 mx-auto mb-4 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" /></svg>
                        <h3 class="text-2xl font-bold text-white mb-3">Cursos em Vídeo</h3>
                        <p class="text-gray-400">Tenha acesso a uma biblioteca de cursos completos para aprofundar em matérias essenciais.</p>
                    </div>
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50">
                        <svg class="h-12 w-12 mx-auto mb-4 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h12A2.25 2.25 0 0020.25 14.25V3.75M16.5 18.75h-9a2.25 2.25 0 00-2.25 2.25v.008c0 .412.336.75.75.75h12.75c.412 0 .75-.338.75-.75v-.008a2.25 2.25 0 00-2.25-2.25h-9z" /></svg>
                        <h3 class="text-2xl font-bold text-white mb-3">Análise de Desempenho</h3>
                        <p class="text-gray-400">Relatórios detalhados que mostram sua evolução, acertos por competência e onde você precisa focar.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl font-bold mb-12">Aprovados que seguiram a trilha</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50 flex flex-col items-center">
                        <img class="w-20 h-20 rounded-full mb-4 border-2 border-green-400" src="https://i.pravatar.cc/150?u=joao" alt="Avatar João P.">
                        <p class="text-gray-400 italic">"Minha nota em matemática subiu 200 pontos! A plataforma organizou tudo e me fez focar no que realmente importava."</p>
                        <p class="mt-4 font-bold text-white">- João P., Aprovado em Engenharia</p>
                    </div>
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50 flex flex-col items-center">
                         <img class="w-20 h-20 rounded-full mb-4 border-2 border-green-400" src="https://i.pravatar.cc/150?u=maria" alt="Avatar Maria S.">
                        <p class="text-gray-400 italic">"Foi como ter um professor particular 24 horas por dia. Consegui minha vaga em Medicina!"</p>
                        <p class="mt-4 font-bold text-white">- Maria S., Aprovada em Medicina</p>
                    </div>
                    <div class="bg-gray-800/50 p-8 rounded-xl border border-gray-700/50 flex flex-col items-center">
                         <img class="w-20 h-20 rounded-full mb-4 border-2 border-green-400" src="https://i.pravatar.cc/150?u=carlos" alt="Avatar Carlos A.">
                        <p class="text-gray-400 italic">"Os cursos em vídeo me ajudaram a entender a base de humanas que eu não tinha. A trilha adaptativa fez o resto. Recomendo de olhos fechados."</p>
                        <p class="mt-4 font-bold text-white">- Carlos A., Aprovado em Direito</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-gray-900">
            <div class="container mx-auto px-6 text-center">
                 <h2 class="text-5xl font-black mb-4">Sua Vaga Está a um Clique de Distância</h2>
                 <p class="text-gray-400 mb-8 max-w-2xl mx-auto">Junte-se a milhares de alunos e transforme seu sonho em realidade. A trilha para a sua aprovação está pronta. Só falta você.</p>
                 <a href="{{ route('register') }}" class="bg-green-500 text-white font-extrabold py-4 px-10 rounded-xl text-lg hover:bg-green-600 transition-all transform hover:scale-105">
                    COMEÇAR AGORA MESMO
                </a>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900/50 border-t border-gray-700/50">
        <div class="container mx-auto py-6 px-6 flex flex-col md:flex-row justify-between items-center text-center md:text-left">
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} TrilhaDoAprovado. Todos os direitos reservados.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="text-gray-400 hover:text-white transition-colors" aria-label="Instagram"><svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.316 1.363.364 2.427.048 1.067.06 1.407.06 3.808s-.012 2.74-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.316-2.427.364-1.067.048-1.407.06-3.808.06s-2.74-.012-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.316-1.363-.364-2.427C2.013 14.74 2 14.4 2 12s.013-2.74.06-3.808c.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.316 2.427-.364C8.933 2.013 9.273 2 12 2h.315zM12 6.848c-2.848 0-5.152 2.304-5.152 5.152s2.304 5.152 5.152 5.152 5.152-2.304 5.152-5.152S14.848 6.848 12 6.848zM12 15.152c-1.728 0-3.152-1.424-3.152-3.152s1.424-3.152 3.152-3.152 3.152 1.424 3.152 3.152-1.424 3.152-3.152 3.152zm4.148-7.212a1.224 1.224 0 11-2.448 0 1.224 1.224 0 012.448 0z" clip-rule="evenodd" /></svg></a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors" aria-label="Facebook"><svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg></a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors" aria-label="YouTube"><svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M19.812 5.418c.861.23 1.538.907 1.768 1.768C21.998 8.78 22 12 22 12s0 3.22-.42 4.814a2.506 2.506 0 0 1-1.768 1.768c-1.594.42-7.812.42-7.812.42s-6.218 0-7.812-.42a2.506 2.506 0 0 1-1.768-1.768C2 15.22 2 12 2 12s0-3.22.42-4.814a2.506 2.506 0 0 1 1.768-1.768C5.782 5 12 5 12 5s6.218 0 7.812.418zM9.75 15.562V8.438L15.25 12 9.75 15.562z" clip-rule="evenodd" /></svg></a>
            </div>
        </div>
    </footer>

</div>

</body>
</html>