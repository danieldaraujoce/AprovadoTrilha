@extends('layouts.admin')

@section('title', 'Gestão de Tópicos')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <h1 class="text-3xl font-bold">Catálogo de Tópicos de Estudo</h1>
    <a href="{{ route('admin.topicos.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded hover:bg-green-600 whitespace-nowrap">
        Adicionar Novo Tópico
    </a>
</div>

@if (session('success'))
    <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
        {{ session('success') }}
    </div>
@endif

@forelse ($groupedTopicos as $trilhaNome => $topicos)
    <div class="mb-10">
        <h2 class="text-2xl font-semibold mb-4 text-green-400 border-b-2 border-gray-700 pb-2">{{ $trilhaNome }}</h2>
        <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-700/50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome do Tópico</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Área do Conhecimento</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Dificuldade</th>
                            <th scope="col" class="relative px-6 py-3"><span class="sr-only">Ações</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800 divide-y divide-gray-700">
                        @foreach ($topicos->sortBy('areaDeConhecimento.nome') as $topico)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-white">{{ $topico->nome }}</div></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $topico->areaDeConhecimento->nome ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">Nível {{ $topico->nivel_dificuldade }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.topicos.edit', $topico->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600">Editar</a>
                                    <form action="{{ route('admin.topicos.destroy', $topico->id) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Tem certeza?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@empty
    <div class="bg-gray-800 rounded-lg shadow p-8 text-center text-gray-500">
        Nenhum tópico encontrado no catálogo.
    </div>
@endforelse

{{-- **INÍCIO DA MODIFICAÇÃO** --}}
<div class="mt-8">
    {{ $paginator->links() }}
</div>
{{-- **FIM DA MODIFICAÇÃO** --}}

@endsection