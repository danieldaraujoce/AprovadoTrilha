@extends('layouts.admin')

@section('title', 'Adicionar Novo Módulo')

@section('content')
    <div class="mb-8">
        <a href="{{ route('admin.cursos.show', $curso->id) }}" class="text-green-400 hover:underline">&larr; Voltar para o curso "{{ $curso->titulo }}"</a>
    </div>

    <h1 class="text-3xl font-bold mb-8">Adicionar Novo Módulo</h1>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
            {{-- Código para exibir erros de validação --}}
        </div>
    @endif

    <form action="{{ route('admin.cursos.modulos.store', $curso->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-300">Título do Módulo</label>
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>

            <div>
                <label for="ordem" class="block text-sm font-medium text-gray-300">Ordem de Exibição</label>
                <input type="number" name="ordem" id="ordem" value="{{ old('ordem', 0) }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                <p class="mt-1 text-xs text-gray-400">Módulos com ordem menor (0, 1, 2...) aparecem primeiro.</p>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.cursos.show', $curso->id) }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar Módulo
            </button>
        </div>
    </form>
@endsection