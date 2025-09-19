<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register'); // Mostra o formulário de cadastro
    }

    public function register(Request $request)
    {
        // 1. Validar os dados do formulário
        $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:155'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'whatsapp' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'trilha' => ['required', 'in:fundamentos,avanco,performance'], // Campo do formulário
        ]);

        // 2. Criar o Usuário
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'password' => Hash::make($request->password),
        ]);

        // 3. Criar o perfil de Aluno associado
        $aluno = $user->aluno()->create([
            'trilha' => $request->trilha,
        ]);

        // 4. Criar o Plano de Estudos inicial para o aluno
        $aluno->planoDeEstudo()->create([
            'titulo' => 'Plano de Estudos Principal - ' . ucfirst($request->trilha),
            'status' => 'ativo',
        ]);
        
        // Futuramente, aqui entraria a lógica para popular o plano de estudos com os tópicos iniciais

        // 5. Logar o usuário recém-criado
        auth()->login($user);

        // 6. Redirecionar para o dashboard
        return redirect()->route('aluno.dashboard');
    }
}