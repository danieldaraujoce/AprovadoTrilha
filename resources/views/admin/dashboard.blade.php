@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold text-white mb-8">Dashboard</h1>

    {{-- SEÇÃO DE MÉTRICAS (KPIs) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        {{-- Card: Total de Alunos --}}
        <div class="bg-gray-800 rounded-lg shadow p-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400">Total de Alunos</p>
                <p class="text-3xl font-bold text-white">{{ $totalAlunos }}</p>
            </div>
            <div class="bg-green-500/20 text-green-400 p-3 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
        {{-- Card: Novos Alunos (Últimos 30 dias) --}}
        <div class="bg-gray-800 rounded-lg shadow p-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400">Novos Alunos (30d)</p>
                <p class="text-3xl font-bold text-white">{{ $novosAlunosMes }}</p>
            </div>
             <div class="bg-blue-500/20 text-blue-400 p-3 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            </div>
        </div>
        {{-- Card: Assinaturas Ativas --}}
        <div class="bg-gray-800 rounded-lg shadow p-6 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400">Assinaturas Ativas</p>
                <p class="text-3xl font-bold text-white">{{ $assinaturasAtivas }}</p>
            </div>
            <div class="bg-yellow-500/20 text-yellow-400 p-3 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Coluna Principal: Gráfico --}}
        <div class="lg:col-span-2 bg-gray-800 rounded-lg shadow p-6">
             <h2 class="text-xl font-bold text-white mb-4">Novos Alunos na Última Semana</h2>
            <canvas id="novosAlunosChart"></canvas>
        </div>
        {{-- Coluna Lateral: Atividade Recente --}}
        <div class="bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-white mb-4">Atividade Recente</h2>
            <div class="space-y-4">
                @forelse($atividadesRecentes as $atividade)
                    <div class="flex items-center space-x-3 text-sm">
                        <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($atividade->aluno->user->first_name) }}&color=7F9CF5&background=EBF4FF" alt="">
                        <p class="text-gray-300">
                            <span class="font-bold">{{ $atividade->aluno->user->first_name }}</span> concluiu o tópico <span class="font-semibold text-green-400">{{ $atividade->topico->nome }}</span>.
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">Nenhuma atividade recente registrada.</p>
                @endforelse
            </div>
        </div>
    </div>
    
@endsection

@push('scripts')
{{-- Inclui a biblioteca Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('novosAlunosChart').getContext('2d');
        const novosAlunosChart = new Chart(ctx, {
            type: 'line', // Tipo de gráfico
            data: {
                labels: {!! $graficoLabels !!}, // Dias da semana
                datasets: [{
                    label: 'Novos Alunos',
                    data: {!! $graficoData !!}, // Contagem de alunos por dia
                    backgroundColor: 'rgba(52, 211, 153, 0.2)',
                    borderColor: 'rgba(52, 211, 153, 1)',
                    borderWidth: 2,
                    tension: 0.4 // Para deixar a linha mais suave
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#9CA3AF'
                        },
                         grid: {
                            color: '#374151'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#9CA3AF'
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>

@endpush