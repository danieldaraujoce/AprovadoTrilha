@extends('layouts.app')

@section('title', $titulo)

@section('content')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-white mb-2">{{ $titulo }}</h1>
    <p class="text-lg text-gray-400 mb-8">{{ $descricao }}</p>

    @if($itens->isEmpty())
        <div class="bg-gray-800 rounded-lg p-8 text-center">
            <p class="text-gray-400">Nenhum item encontrado nesta categoria no momento.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($itens as $item)
                <a href="{{ route($rotaItem, $item->slug ?? $item) }}" class="block bg-gray-800 rounded-lg shadow-lg hover:shadow-green-400/20 hover:scale-105 transition-transform duration-300">
                    <div class="p-6">
                        {{-- O nome/título do item pode variar, então tentamos os mais comuns --}}
                        <h3 class="text-xl font-bold text-green-400">{{ $item->nome ?? $item->titulo }}</h3>
                        
                        @if(isset($item->descricao))
                            <p class="text-gray-400 mt-2">{{ Str::limit($item->descricao, 100) }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>

@endsection