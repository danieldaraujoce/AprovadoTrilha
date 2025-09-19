@extends('layouts.admin')

@section('title', 'Adicionar Nova Área de Conhecimento')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.areas-de-conhecimento.index') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para a lista</a>
    </div>

    <h1 class="text-3xl font-bold mb-8">Adicionar Nova Área de Conhecimento</h1>

    <form action="{{ route('admin.areas-de-conhecimento.store') }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        <div class="space-y-6">
            <div>
                {{-- Rótulo alterado conforme solicitado --}}
                <label for="nome" class="block text-sm font-medium text-gray-300">Nome do Tópico</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                @error('nome') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                {{-- Novo campo de Conteúdo adicionado --}}
                <label for="conteudo" class="block text-sm font-medium text-gray-300">Conteúdo</label>
                <textarea name="conteudo" id="conteudo" rows="10" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('conteudo') }}</textarea>
                @error('conteudo') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.areas-de-conhecimento.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar
            </button>
        </div>
    </form>

@endsection