@extends('layouts.admin')

@section('title', 'Gestão NÍVEL')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Adicionar Novo Nível</h1>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.niveis.store') }}" method="POST" class="bg-gray-800 rounded-lg p-8">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-300">Nome do Nível</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500"
                       placeholder="Ex: Iniciante, Aprendiz, Mestre">
            </div>

            <div>
                <label for="tokens_necessarios" class="block text-sm font-medium text-gray-300">Tokens Necessários para Alcançar</label>
                <input type="number" name="tokens_necessarios" id="tokens_necessarios" value="{{ old('tokens_necessarios', 0) }}" required min="0"
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>

            <div>
                <label for="icone_svg" class="block text-sm font-medium text-gray-300">Ícone SVG (Opcional)</label>
                <textarea name="icone_svg" id="icone_svg" rows="5"
                          class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500"
                          placeholder="Cole o código SVG completo aqui. Ex: <svg>...</svg>">{{ old('icone_svg') }}</textarea>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.niveis.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Salvar Nível
            </button>
        </div>
    </form>

 @endsection