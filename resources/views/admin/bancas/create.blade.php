@extends('layouts.admin')

@section('title', 'Adicionar Banca')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Adicionar Nova Banca</h1>
    <form action="{{ route('admin.bancas.store') }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-300">Nome da Banca</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome', $banca->nome ?? '') }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>
        </div>
        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.bancas.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar
            </button>
        </div>
    </form>

@endsection