@extends('layouts.admin')

@section('title', 'Detalhes do Curso: ' . $curso->titulo)

@section('content')

    <div class="mb-8">
        {{-- Link de navegação para voltar à lista --}}
        <a href="{{ route('admin.cursos.index') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para a lista de cursos</a>
    </div>

    {{-- CABEÇALHO DO CURSO --}}
    <div class="flex flex-col md:flex-row justify-between items-start mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold">{{ $curso->titulo }}</h1>
            <p class="text-gray-400 mt-1">{{ $curso->descricao ?? 'Sem descrição.' }}</p>
        </div>
        <a href="{{ route('admin.cursos.edit', $curso->id) }}" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-600 whitespace-nowrap">
            Editar Curso
        </a>
    </div>

    {{-- ESTRUTURA DE MÓDULOS E AULAS --}}
    <div class="bg-gray-800 rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Estrutura do Curso</h2>
            <a href="{{ route('admin.cursos.modulos.create', $curso->id) }}" class="bg-green-500/50 text-white font-bold py-2 px-4 rounded hover:bg-green-600/50 text-sm">
                + Adicionar Módulo
            </a>
        </div>

        <div class="space-y-6">
            @forelse ($curso->modulos as $modulo)
                <div class="bg-gray-700/50 p-4 rounded-lg border border-gray-600">
                    {{-- Cabeçalho do Módulo --}}
                    <div class="flex justify-between items-center">
                        <h3 class="font-bold text-lg text-green-400">{{ $modulo->titulo }}</h3>
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('admin.modulos.edit', $modulo->id) }}" class="text-xs text-blue-400 hover:underline">Editar</a>
                            <form action="{{ route('admin.modulos.destroy', $modulo->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este módulo e todas as suas aulas?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:underline">Excluir</button>
                            </form>
                        </div>
                    </div>
                    
                    {{-- Lista de Aulas --}}
                    <ul class="mt-3 ml-4 space-y-2">
                        @forelse ($modulo->aulas as $aula)
                            <li class="flex justify-between items-center text-gray-300 border-b border-gray-600/50 py-2">
                                <span>{{ $aula->titulo }}</span>
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('admin.aulas.edit', $aula->id) }}" class="text-xs text-blue-400 hover:underline">Editar</a>
                                    <form action="{{ route('admin.aulas.destroy', $aula->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta aula?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-400 hover:underline">Excluir</button>
                                    </form>
                                </div>
                            </li>
                        @empty
                            <li class="italic text-gray-500 py-2">Nenhuma aula neste módulo.</li>
                        @endforelse
                    </ul>
                    <a href="{{ route('admin.modulos.aulas.create', $modulo->id) }}" class="mt-3 inline-block text-sm text-green-400 hover:underline">+ Adicionar Aula a este Módulo</a>
                </div>
            @empty
                <div class="text-center py-8 px-4 border-2 border-dashed border-gray-700 rounded-lg">
                    <p class="text-gray-500">Nenhum módulo foi adicionado a este curso ainda.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
{{-- Incluindo a biblioteca SortableJS --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function inicializarSortable(containerId) {
        const container = document.getElementById(containerId);
        if (container) {
            new Sortable(container, {
                animation: 150,
                handle: '.cursor-grab',
                onEnd: function (evt) {
                    enviarNovaOrdem(evt.target);
                }
            });
        }
    }

    function inicializarSortableParaAulas() {
        const listasDeAulas = document.querySelectorAll('.aulas-list');
        listasDeAulas.forEach(lista => {
            new Sortable(lista, {
                animation: 150,
                handle: '.cursor-grab',
                onEnd: function (evt) {
                    enviarNovaOrdem(evt.target);
                }
            });
        });
    }

    function enviarNovaOrdem(container) {
        const modelo = container.dataset.modelo;
        const ids = Array.from(container.children).map(el => el.dataset.id);

        fetch('{{ route("admin.ordem.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                ids: ids,
                modelo: modelo
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data.message); // Opcional: feedback no console
            // Poderia adicionar um alerta de sucesso aqui
        })
        .catch(error => {
            console.error('Erro ao atualizar a ordem:', error);
            alert('Ocorreu um erro ao tentar salvar a nova ordem.');
        });
    }

    // Inicializa para a lista de módulos
    inicializarSortable('modulos-list');
    
    // Inicializa para todas as listas de aulas
    inicializarSortableParaAulas();
});
</script>
@endpush