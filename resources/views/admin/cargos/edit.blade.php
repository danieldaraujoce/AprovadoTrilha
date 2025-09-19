@extends('layouts.admin')

@section('title', 'Editar Cargo')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Editar Cargo: <span class="text-green-400">{{ $cargo->nome }}</span></h1>
    
    <form action="{{ route('admin.cargos.update', $cargo->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        @method('PUT')
        @include('admin.cargos._form')
    </form>

@endsection