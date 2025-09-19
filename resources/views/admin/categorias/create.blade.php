@extends('layouts.admin')

@section('title', 'Criar Nova Categoria')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Criar Nova Categoria</h1>

    <form action="{{ route('admin.categorias.store') }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-300">Nome da Categoria</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                @error('nome') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
                <textarea name="descricao" id="descricao" rows="4" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('descricao') }}</textarea>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.categorias.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar Categoria
            </button>
        </div>
    </form>
    
@endsection