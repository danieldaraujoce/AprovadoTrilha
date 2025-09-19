<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Se o usuário já estiver logado, redireciona para o dashboard
        if (auth()->check()) {
            return redirect()->route('aluno.dashboard');
        }

        // Caso contrário, mostra a nova home page
        return view('home');
    }
}