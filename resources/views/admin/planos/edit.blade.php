@extends('layouts.admin')

@section('title', 'Gestão PLANOS')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Editar Plano</h1>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.planos.update', $plano->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="nome" class="block text-sm font-medium text-gray-300">Nome do Plano</label>
                <input type="text" name="nome" id="nome" value="{{ old('nome', $plano->nome) }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>
            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
                <textarea name="descricao" id="descricao" rows="3" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('descricao', $plano->descricao) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="preco" class="block text-sm font-medium text-gray-300">Preço (R$)</label>
                    <input type="number" name="preco" id="preco" value="{{ old('preco', $plano->preco) }}" required step="0.01" min="0"
                           class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label for="duracao_em_dias" class="block text-sm font-medium text-gray-300">Duração (em dias)</label>
                    <input type="number" name="duracao_em_dias" id="duracao_em_dias" value="{{ old('duracao_em_dias', $plano->duracao_em_dias) }}" required min="1"
                           class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                </div>
            </div>

            {{-- SEÇÃO DE TRILHAS ADICIONADA DIRETAMENTE AQUI --}}
            @php
                $trilhasDoPlanoIds = old('trilhas', $plano->trilhas->pluck('id')->toArray());
            @endphp
            <div class="border-t border-gray-700 pt-6">
                <label class="block text-sm font-medium text-gray-300">Trilhas Inclusas no Plano</label>
                <div class="mt-2 bg-gray-900 border border-gray-600 rounded-md p-4 grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse ($trilhas as $trilha)
                        <label class="flex items-center space-x-3 p-2 rounded hover:bg-gray-700/50">
                            <input type="checkbox" name="trilhas[]" value="{{ $trilha->id }}"
                                   class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600 focus:ring-green-500"
                                   @checked(in_array($trilha->id, $trilhasDoPlanoIds))>
                            <span class="text-gray-300">{{ $trilha->nome }}</span>
                        </label>
                    @empty
                        <p class="text-gray-500 col-span-full">Nenhuma trilha cadastrada.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="ativo" id="ativo" value="1" class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600 focus:ring-green-500"
                       @if(old('ativo', $plano->ativo)) checked @endif>
                <label for="ativo" class="ml-3 block text-sm font-medium text-gray-300">Marcar como Ativo</label>
            </div>
        </div>
        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.planos.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Atualizar Plano
            </button>
        </div>
    </form>

@endsection