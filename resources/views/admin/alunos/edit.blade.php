@extends('layouts.admin')

@section('title', 'Editar Aluno')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.alunos.show', $aluno->id) }}" class="text-sm text-green-400 hover:underline flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Voltar para Detalhes do Aluno
        </a>
    </div>

    <h1 class="text-3xl font-bold text-white mb-8">Editar Aluno: {{ $aluno->first_name }}</h1>

    <form action="{{ route('admin.alunos.update', $aluno->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Coluna Principal --}}
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-white mb-6">Dados Pessoais</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-300">Primeiro Nome</label>
                            <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $aluno->first_name) }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-300">Sobrenome</label>
                            <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $aluno->last_name) }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-300">E-mail</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $aluno->email) }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="celular" class="block text-sm font-medium text-gray-300">Celular / WhatsApp</label>
                            <input type="text" name="celular" id="celular" value="{{ old('celular', $aluno->celular) }}" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500" placeholder="(99) 99999-9999" maxlength="15">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-white mb-6">Gerenciar Cursos</h2>
                    <div class="space-y-3">
                        @php $cursosInscritos = $aluno->aluno->cursos->pluck('id')->toArray(); @endphp
                        @forelse($cursos as $curso)
                            <div class="flex items-center">
                                <input id="curso_{{ $curso->id }}" name="cursos[]" type="checkbox" value="{{ $curso->id }}" @if(in_array($curso->id, $cursosInscritos)) checked @endif class="h-4 w-4 text-green-600 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
                                <label for="curso_{{ $curso->id }}" class="ml-3 text-sm text-gray-300">{{ $curso->titulo }}</label>
                            </div>
                        @empty
                             <p class="text-sm text-gray-500">Nenhum curso publicado encontrado.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Coluna Lateral --}}
            <div class="h-fit">
                <div class="bg-gray-800 rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-white mb-6">Gerenciar Assinatura</h2>
                    @php $assinaturaAtiva = $aluno->aluno->assinaturas->where('status', 'ativa')->first(); @endphp
                    @if($assinaturaAtiva)
                        <p class="text-sm text-gray-300 mb-4">Plano atual: <span class="font-bold">{{ $assinaturaAtiva->plano->nome ?? 'Plano Inválido' }}</span>.</p>
                        <div class="flex items-start"><div class="flex items-center h-5"><input id="revogar_assinatura" name="revogar_assinatura" type="checkbox" value="1" class="focus:ring-red-500 h-4 w-4 text-red-600 bg-gray-700 border-gray-600 rounded"></div><div class="ml-3 text-sm"><label for="revogar_assinatura" class="font-medium text-red-400">Revogar Assinatura Atual</label><p class="text-gray-500">Esta ação cancelará o acesso do aluno imediatamente.</p></div></div>
                        <hr class="my-6 border-gray-700">
                    @endif
                    <div>
                        <label for="plano_id" class="block text-sm font-medium text-gray-300">Conceder Novo Plano</label>
                        <select id="plano_id" name="plano_id" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
                            <option value="">{{ $assinaturaAtiva ? 'Manter plano atual' : 'Nenhum plano novo' }}</option>
                            @foreach($planos as $plano) <option value="{{ $plano->id }}">{{ $plano->nome }} ({{ $plano->duracao_meses }} meses)</option> @endforeach
                        </select>
                        <p class="mt-2 text-xs text-gray-500">Selecionar um plano aqui substituirá a assinatura atual do aluno.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button type="submit" class="bg-green-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-600">Salvar Alterações</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const celularInput = document.getElementById('celular');

        const applyPhoneMask = (value) => {
            if (!value) return '';

            // 1. Limpa tudo que não for dígito
            let onlyNumbers = value.replace(/\D/g, '');

            // 2. Limita o tamanho para 11 dígitos (DDD + 9 dígitos do celular)
            onlyNumbers = onlyNumbers.substring(0, 11);

            // 3. Aplica a máscara dinamicamente
            let maskedValue = onlyNumbers;
            if (onlyNumbers.length > 2) {
                maskedValue = `(${onlyNumbers.substring(0, 2)}) ${onlyNumbers.substring(2)}`;
            }
            if (onlyNumbers.length > 7) {
                maskedValue = `(${onlyNumbers.substring(0, 2)}) ${onlyNumbers.substring(2, 7)}-${onlyNumbers.substring(7)}`;
            }

            return maskedValue;
        };

        // Formata o valor inicial que vem do banco de dados
        celularInput.value = applyPhoneMask(celularInput.value);

        // Adiciona o listener para formatar enquanto o usuário digita
        celularInput.addEventListener('input', (e) => {
            e.target.value = applyPhoneMask(e.target.value);
        });
    });
</script>
@endpush