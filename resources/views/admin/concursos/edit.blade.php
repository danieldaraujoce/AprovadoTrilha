@extends('layouts.admin')

@section('title', 'Editar Concurso')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.concursos.index') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para a lista</a>
    </div>

    <h1 class="text-3xl font-bold mb-8">Editar Concurso: <span class="text-green-400">{{ $concurso->titulo }}</span></h1>

    @if ($errors->any())
        <div class="bg-red-500/10 text-red-300 border border-red-500/30 rounded-lg p-4 mb-6 max-w-7xl">
            <h3 class="font-bold text-lg mb-2">Ocorreram alguns erros:</h3>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- A classe max-w-7xl garante que o formulário ocupe mais espaço na tela --}}
    <form action="{{ route('admin.concursos.update', $concurso->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-7xl">
        @csrf
        @method('PUT')
        
        {{-- Inclui o mesmo formulário parcial --}}
        @include('admin.concursos._form')
    </form>

@endsection