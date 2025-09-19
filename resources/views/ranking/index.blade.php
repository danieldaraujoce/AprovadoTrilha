@extends('layouts.app')

@section('title', 'Ranking de Alunos')

@section('content')

    <div class="mb-8 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white">Ranking Geral de Alunos</h1>
        <p class="mt-4 text-lg text-gray-400 max-w-2xl mx-auto">Veja a sua posição e a dos seus colegas com base nos tokens acumulados!</p>
    </div>

    <div class="max-w-4xl mx-auto bg-gray-800/50 border border-gray-700/50 rounded-2xl shadow-lg">
        <div class="overflow-hidden rounded-2xl">
            <ul class="divide-y divide-gray-700/50">
                @forelse ($alunos as $aluno)
                    @php
                        $isCurrentUser = ($aluno->user->id === auth()->id());
                        $rank = ($alunos->currentPage() - 1) * $alunos->perPage() + $loop->iteration;
                    @endphp
                    <li class="p-4 flex items-center justify-between {{ $isCurrentUser ? 'bg-green-500/10' : '' }}">
                        <div class="flex items-center space-x-4">
                            <span class="text-xl font-bold text-gray-500 w-8 text-center">{{ $rank }}</span>
                            
                            {{-- LINHA DA IMAGEM CORRIGIDA --}}
                            <img class="h-12 w-12 rounded-full object-cover" 
                                 src="{{ $aluno->user->avatar ? asset('storage/' . $aluno->user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($aluno->user->first_name . ' ' . $aluno->user->last_name) . '&color=7F9CF5&background=111827' }}" 
                                 alt="Avatar de {{ $aluno->user->first_name }}">

                            <div>
                                <p class="font-bold text-lg {{ $isCurrentUser ? 'text-green-400' : 'text-white' }}">
                                    {{ $aluno->user->first_name }} {{ $aluno->user->last_name }}
                                </p>
                                <p class="text-sm text-gray-400">Nível {{ $aluno->nivel->nome ?? 'Iniciante' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-extrabold text-xl text-yellow-400">{{ $aluno->tokens }}</p>
                            <p class="text-xs text-gray-500">Tokens</p>
                        </div>
                    </li>
                @empty
                    <li class="p-8 text-center text-gray-500">
                        O ranking ainda está a ser calculado. Volte em breve!
                    </li>
                @endforelse
            </ul>
        </div>
        
        @if ($alunos->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">
                {{ $alunos->links() }}
            </div>
        @endif
    </div>

@endsection