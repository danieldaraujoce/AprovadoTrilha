@extends('layouts.admin')

@section('title', 'Gerenciamento de Alunos')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-white mb-4 md:mb-0">Gerenciamento de Alunos</h1>
        <form action="{{ route('admin.alunos.index') }}" method="GET">
            <div class="relative"><input type="text" name="search" placeholder="Buscar por nome ou e-mail..." value="{{ $search ?? '' }}" class="w-full md:w-64 bg-gray-700 text-white rounded-full py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-green-500"><svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></div>
        </form>
    </div>
    <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">E-mail</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Celular</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status da Assinatura</th>
                        <th class="relative px-6 py-3"><span class="sr-only">Ações</span></th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse ($alunos as $aluno)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $aluno->first_name }} {{ $aluno->last_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $aluno->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $aluno->celular ?? '--' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php $assinaturaAtiva = $aluno->aluno && $aluno->aluno->assinaturas->where('status', 'ativa')->isNotEmpty(); @endphp
                                @if ($assinaturaAtiva)<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Ativa</span>
                                @else<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-600 text-gray-200">Inativa</span>@endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.alunos.show', $aluno->id) }}" class="bg-green-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-green-600">Ver Detalhes</a>
                                <a href="{{ route('admin.alunos.edit', $aluno->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Nenhum aluno encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($alunos->hasPages())<div class="p-4 bg-gray-800 border-t border-gray-700">{{ $alunos->links() }}</div>@endif
    </div>

@endsection