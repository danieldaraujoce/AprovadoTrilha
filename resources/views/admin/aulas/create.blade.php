@extends('layouts.admin')

@section('title', 'Adicionar Nova Aula')

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.cursos.show', $modulo->curso_id) }}" class="text-green-400 hover:underline">&larr; Voltar para o curso</a>
    </div>

    <h1 class="text-3xl font-bold mb-2">Adicionar Nova Aula</h1>
    <p class="text-gray-400 mb-8">Módulo: <span class="font-semibold">{{ $modulo->titulo }}</span></p>

    <form action="{{ route('admin.modulos.aulas.store', $modulo->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-300">Título da Aula</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>

            <div>
                <label for="video_url" class="block text-sm font-medium text-gray-300">URL do Vídeo</label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url') }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500"
                       placeholder="Ex: https://vimeo.com/12345678">
                <p class="mt-1 text-xs text-gray-400">Cole a URL completa do vídeo (Vimeo, YouTube, etc.).</p>
            </div>

            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
                <textarea name="descricao" id="descricao" rows="4"
                          class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('descricao') }}</textarea>
            </div>

            <div>
                <label for="ordem" class="block text-sm font-medium text-gray-300">Ordem de Exibição</label>
                <input type="number" name="ordem" id="ordem" value="{{ old('ordem', 0) }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.cursos.show', $modulo->curso_id) }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar Aula
            </button>
        </div>
    </form>
@endsection