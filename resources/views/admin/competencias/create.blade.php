@extends('layouts.admin')

@section('title', 'Adicionar Competência')

@section('content')

    <h1 class="text-3xl font-bold mb-8">Adicionar Nova Competência</h1>

    <form action="{{ route('admin.competencias.store') }}" method="POST" class="bg-gray-800 rounded-lg p-8 max-w-2xl">
        @csrf
        @include('admin.competencias._form')
    </form>
    
@endsection