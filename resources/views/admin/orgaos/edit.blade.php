@extends('layouts.admin')

@section('title', 'Editar Órgão')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Editar Órgão: <span class="text-green-400">{{ $orgao->nome }}</span></h1>
    
    <form action="{{ route('admin.orgaos.update', $orgao->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-300">Nome do Órgão</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome', $orgao->nome ?? '') }}" required
                    class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                @error('nome') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="esfera" class="block text-sm font-medium text-gray-300">Esfera</label>
                <select name="esfera" id="esfera" required
                        class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                    <option value="Federal" @selected(old('esfera', $orgao->esfera ?? '') == 'Federal')>Federal</option>
                    <option value="Estadual" @selected(old('esfera', $orgao->esfera ?? '') == 'Estadual')>Estadual</option>
                    <option value="Municipal" @selected(old('esfera', $orgao->esfera ?? '') == 'Municipal')>Municipal</option>
                </select>
                @error('esfera') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.orgaos.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar Órgão
            </button>
        </div>
    </form>

@endsection