@extends('layouts.app')

@section('title', $aula->titulo)

@section('content')
    <div class="mb-6">
        <a href="{{ route('aluno.cursos.show', $aula->modulo->curso->slug) }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para o curso: {{ $aula->modulo->curso->titulo }}</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Player de Vídeo e Conteúdo --}}
        <div class="lg:col-span-2 bg-gray-800/50 rounded-xl p-6">
            {{-- Player Responsivo --}}
            <div class="aspect-w-16 aspect-h-9 mb-6">
                {{-- Usamos um iframe para incorporar o vídeo. Adapte conforme seu serviço de hospedagem. --}}
                <iframe src="https://player.vimeo.com/video/{{ basename(parse_url($aula->video_url, PHP_URL_PATH)) }}"
                        frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen
                        class="w-full h-full rounded-lg"></iframe>
            </div>
            
            <h1 class="text-3xl font-bold text-white">{{ $aula->titulo }}</h1>
            <p class="mt-4 text-gray-400">{{ $aula->descricao }}</p>

            {{-- Formulário para Marcar como Concluída --}}
            <hr class="my-6 border-gray-700">
            <form action="{{ route('aluno.aulas.concluir', $aula->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition-colors">
                    Marcar como Concluída
                </button>
            </form>
        </div>

        {{-- Lista de Aulas do Módulo (Navegação) --}}
        <div class="lg:col-span-1 bg-gray-800/50 rounded-xl p-6 self-start">
             <h3 class="font-bold text-lg text-green-400 mb-4">{{ $aula->modulo->titulo }}</h3>
             <ul class="space-y-2">
                @foreach ($aula->modulo->aulas as $aulaItem)
                    <li>
                        <a href="{{ route('aluno.aulas.show', $aulaItem->id) }}"
                           class="block p-3 rounded-md transition-colors {{ $aulaItem->id === $aula->id ? 'bg-green-500/10 text-green-300 font-semibold' : 'text-gray-300 hover:bg-gray-700' }}">
                           {{ $aulaItem->titulo }}
                        </a>
                    </li>
                @endforeach
             </ul>
        </div>
    </div>
@endsection