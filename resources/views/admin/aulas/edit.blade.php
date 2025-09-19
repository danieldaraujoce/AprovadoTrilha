@extends('layouts.admin')

@section('title', 'Editar Aula')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.cursos.show', $aula->modulo->curso_id) }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para o curso</a>
    </div>

    <h1 class="text-3xl font-bold mb-8">Editar Aula: {{ $aula->titulo }}</h1>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.aulas.update', $aula->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-300">Título da Aula</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $aula->titulo) }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>
            <div>
                <label for="video_url" class="block text-sm font-medium text-gray-300">URL do Vídeo (Vimeo, YouTube, etc.)</label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url', $aula->video_url) }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>
            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
                <textarea name="descricao" id="descricao" rows="4" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('descricao', $aula->descricao) }}</textarea>
            </div>
            <div>
                <label for="ordem" class="block text-sm font-medium text-gray-300">Ordem de Exibição</label>
                <input type="number" name="ordem" id="ordem" value="{{ old('ordem', $aula->ordem) }}" required min="0"
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <button type="submit" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Atualizar Aula
            </button>
        </div>
    </form>

@endsection