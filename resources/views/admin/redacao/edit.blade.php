@extends('layouts.admin')

@section('title', 'Editar Tema de Redação')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Editar Tema: <span class="text-green-400">{{ $tema->titulo }}</span></h1>
    <form action="{{ route('admin.redacao-temas.update', $tema->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-8xl">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-300">Título do Tema</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $tema->titulo) }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">
            </div>
            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição Breve</label>
                <input type="text" name="descricao" id="descricao" value="{{ old('descricao', $tema->descricao) }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">
            </div>
            <div>
                <label for="textos_apoio" class="block text-sm font-medium text-gray-300">Textos de Apoio</label>
                <textarea name="textos_apoio" id="textos_apoio" rows="10" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">{{ old('textos_apoio', $tema->textos_apoio) }}</textarea>
                <p class="mt-2 text-xs text-gray-400">Você pode usar formatação Markdown aqui (ex: **negrito**, *itálico*, listas).</p>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="ativo" id="ativo" value="1" class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600" @checked(old('ativo', $tema->ativo))>
                <label for="ativo" class="ml-3 block text-sm font-medium text-gray-300">Marcar como Ativo (visível para os alunos)</label>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.redacao-temas.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">Atualizar Tema</button>
        </div>
    </form>

@endsection