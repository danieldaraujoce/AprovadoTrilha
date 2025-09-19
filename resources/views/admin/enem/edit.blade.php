@extends('layouts.admin')

@section('title', 'Gestão ENEM')

@section('content')

<h1 class="text-3xl font-bold mb-8">Editar Tópico da Trilha ENEM</h1>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.enem.update', $topico->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Coluna da Esquerda --}}
            <div class="space-y-6">
                <div>
                    <label for="nome" class="block text-sm font-medium text-gray-300">Nome do Tópico</label>
                    <input type="text" name="nome" id="nome" value="{{ old('nome', $topico->nome) }}" required
                           class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                </div>
                
                {{-- CAMPO DE SELECT DINÂMICO --}}
                <div>
                    <label for="area_de_conhecimento_id" class="block text-sm font-medium text-gray-300">Área do Conhecimento</label>
                    <select name="area_de_conhecimento_id" id="area_de_conhecimento_id" required
                            class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                        <option value="">Selecione uma área</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" @selected(old('area_de_conhecimento_id', $topico->area_de_conhecimento_id) == $area->id)>
                                {{ $area->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                 <div>
                    <label for="nivel_dificuldade" class="block text-sm font-medium text-gray-300">Nível de Dificuldade</label>
                    <input type="number" name="nivel_dificuldade" id="nivel_dificuldade" value="{{ old('nivel_dificuldade', $topico->nivel_dificuldade) }}" required min="1"
                           class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                </div>
                <div>
                    <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
                    <textarea name="descricao" id="descricao" rows="4"
                              class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('descricao', $topico->descricao) }}</textarea>
                </div>
            </div>
            {{-- Coluna da Direita --}}
            <div>
                <label for="prompt_personalizado" class="block text-sm font-medium text-gray-300">Prompt Personalizado (Opcional)</label>
                <textarea name="prompt_personalizado" id="prompt_personalizado" rows="16"
                          class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500"
                          placeholder="Se deixado em branco, o prompt padrão será usado.">{{ old('prompt_personalizado', $topico->prompt_personalizado) }}</textarea>
                <p class="mt-2 text-xs text-gray-400">Insira aqui o prompt completo que a IA deve usar para este tópico.</p>
            </div>
        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.enem.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Atualizar Tópico
            </button>
        </div>
    </form>

@endsection