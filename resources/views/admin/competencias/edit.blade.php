@extends('layouts.admin')

@section('title', 'Editar Competência')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Editar Competência: <span class="text-green-400">{{ $competencia->nome }}</span></h1>

    <form action="{{ route('admin.competencias.update', $competencia->id) }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        @method('PUT')
        @include('admin.competencias._form')
    </form>
    
@endsection