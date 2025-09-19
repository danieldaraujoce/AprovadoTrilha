@extends('layouts.app')
@section('title', $categoria->nome)

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $categoria->nome }}</h1>
        <p class="mt-2 text-lg text-gray-400">{{ $categoria->descricao }}</p>
    </div>

    {{-- Grid de Cursos --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse ($categoria->cursos as $curso)
            <a href="{{ route('aluno.cursos.show', $curso->slug) }}" class="group block">
                <div class="relative h-80 rounded-xl overflow-hidden shadow-lg transform group-hover:scale-105 transition-transform duration-300">
                    <img src="{{ $curso->thumbnail_url ?? 'https://via.placeholder.com/300x400.png/111827?text=Curso' }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $curso->titulo }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h4 class="font-bold text-lg text-white">{{ $curso->titulo }}</h4>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-16">
                <h2 class="text-2xl font-semibold text-gray-400">Em Breve</h2>
                <p class="text-gray-500">Novos conteúdos para esta categoria serão adicionados em breve.</p>
            </div>
        @endforelse
    </div>
@endsection