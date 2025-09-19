@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')

       <div class="max-w-7xl mx-auto space-y-6">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white">Meu Perfil</h1>
        </div>

        <div class="p-4 sm:p-8 bg-gray-800/50 border border-gray-700/50 shadow rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        @if(auth()->user()->stripe_customer_id)
        <div class="p-4 sm:p-8 bg-gray-800/50 border border-gray-700/50 shadow rounded-lg">
            <div class="max-w-xl">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-100">
                            Gerenciar Assinatura
                        </h2>
                
                        <p class="mt-1 text-sm text-gray-400">
                            Clique no botão abaixo para ser redirecionado para o nosso portal de pagamentos seguro, onde pode gerenciar a sua assinatura, ver o seu histórico de faturas e atualizar os seus métodos de pagamento.
                        </p>
                    </header>
                
                    <div class="mt-6">
                        <a href="{{ route('aluno.subscription.portal') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            Ir para o Portal do Cliente
                        </a>
                    </div>
                </section>
            </div>
        </div>
        @endif

        <div class="p-4 sm:p-8 bg-gray-800/50 border border-gray-700/50 shadow rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-4 sm:p-8 bg-gray-800/50 border border-gray-700/50 shadow rounded-lg">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

@endsection