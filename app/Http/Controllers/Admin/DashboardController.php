<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Assinatura;
use App\Models\HistoricoDesempenho;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        // --- MÉTRICAS PRINCIPAIS ---
        $totalAlunos = User::where('role', 'aluno')->count();
        $novosAlunosMes = User::where('role', 'aluno')->where('created_at', '>=', Carbon::now()->subDays(30))->count();
        $assinaturasAtivas = Assinatura::where('status', 'ativa')->count();

        // --- ATIVIDADE RECENTE ---
        $atividadesRecentes = HistoricoDesempenho::with('aluno.user', 'topico')
            ->latest()
            ->limit(5)
            ->get();

        // --- DADOS PARA O GRÁFICO DE NOVOS ALUNOS ---
        $dias = [];
        $novosAlunosPorDia = [];
        for ($i = 6; $i >= 0; $i--) {
            $data = Carbon::now()->subDays($i);
            $dias[] = $data->format('d/m');
            $novosAlunosPorDia[] = User::where('role', 'aluno')->whereDate('created_at', $data)->count();
        }

        return view('admin.dashboard', [
            'totalAlunos' => $totalAlunos,
            'novosAlunosMes' => $novosAlunosMes,
            'assinaturasAtivas' => $assinaturasAtivas,
            'atividadesRecentes' => $atividadesRecentes,
            'graficoLabels' => json_encode($dias),
            'graficoData' => json_encode($novosAlunosPorDia),
        ]);
    }
}