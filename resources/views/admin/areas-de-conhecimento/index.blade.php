@extends('layouts.admin')

@section('title', 'Áreas de Conhecimento')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="text-3xl font-bold">Gerenciar Áreas de Conhecimento</h1>
        <a href="{{ route('admin.areas-de-conhecimento.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded hover:bg-green-600 whitespace-nowrap">
            Adicionar Nova Área
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-500/10 text-red-300 border border-red-500/30 rounded-lg p-4 mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="space-y-10">
        @forelse ($areasAgrupadas as $conteudoNome => $areas)
            <div>
                <h2 class="text-2xl font-bold mb-4 pb-2 border-b-2 border-gray-700 text-green-400">
                    {{ $conteudoNome ?: 'Não categorizado' }}
                </h2>
                <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
                    <ul class="divide-y divide-gray-700">
                        @foreach ($areas as $area)
                            <li class="p-4 flex justify-between items-center hover:bg-gray-700/50 transition-colors">
                                <span class="text-white font-medium">{{ $area->nome }}</span>
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.areas-de-conhecimento.edit', $area->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">Editar</a>
                                    <form action="{{ route('admin.areas-de-conhecimento.destroy', $area->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600 transition-colors">Excluir</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @empty
            <div class="bg-gray-800 rounded-lg p-8 text-center">
                <p class="text-gray-500">Nenhuma Área de Conhecimento encontrada.</p>
                <p class="text-gray-400 mt-2 text-sm">Clique em "Adicionar Nova Área" para começar.</p>
            </div>
        @endforelse
    </div>

@endsection