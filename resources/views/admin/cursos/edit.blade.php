@extends('layouts.admin')

@section('title', 'Editar Curso')

@section('content')
    <h1 class="text-3xl font-bold mb-8">Editar Curso: <span class="text-green-400">{{ $curso->titulo }}</span></h1>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
            {{-- ... (código de erros igual ao do create.blade.php) ... --}}
        </div>
    @endif

    {{-- DIFERENÇA 1: A action aponta para a rota de UPDATE e usamos o método PUT --}}
    <form action="{{ route('admin.cursos.update', $curso->id) }}" method="POST" enctype="multipart/form-data" class="bg-gray-800 rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="titulo" class="block text-sm font-medium text-gray-300">Título</label>
                {{-- DIFERENÇA 2: O value é preenchido com os dados existentes do curso --}}
                <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $curso->titulo) }}" required
                       class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">
            </div>

            <div>
                <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição</label>
                <textarea name="descricao" id="descricao" rows="4"
                          class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500">{{ old('descricao', $curso->descricao) }}</textarea>
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-medium text-gray-300">Thumbnail (Trocar Imagem de Capa)</label>
                <input type="file" name="thumbnail" id="thumbnail"
                       class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-500 file:text-white hover:file:bg-green-600">
                
                {{-- NOVO: Mostra a imagem atual --}}
                @if($curso->thumbnail_url)
                    <div class="mt-4">
                        <p class="text-sm text-gray-400 mb-2">Imagem Atual:</p>
                        <img src="{{ $curso->thumbnail_url }}" alt="Thumbnail atual" class="h-24 w-auto rounded-md">
                    </div>
                @endif
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-300">Categorias</label>
                <div class="mt-2 bg-gray-700 border-gray-600 rounded-md p-4 max-h-48 overflow-y-auto space-y-2">
                    @foreach($categorias as $categoria)
                        <label class="flex items-center">
                            {{-- DIFERENÇA 3: Verifica se a categoria já está associada para marcá-la --}}
                            <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                   class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600 focus:ring-green-500"
                                   @if(in_array($categoria->id, old('categorias', $curso->categorias->pluck('id')->toArray()))) checked @endif>
                            <span class="ml-3 text-gray-300">{{ $categoria->nome }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center">
                {{-- DIFERENÇA 4: Verifica o status atual do curso para marcar o checkbox --}}
                <input type="checkbox" name="publicado" id="publicado" value="1"
                       class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600 focus:ring-green-500"
                       @if(old('publicado', $curso->publicado)) checked @endif>
                <label for="publicado" class="ml-3 block text-sm font-medium text-gray-300">Marcar como Publicado</label>
            </div>

        </div>

        <div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
            <a href="{{ route('admin.cursos.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
            <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
                Atualizar Curso
            </button>
        </div>
    </form>
@endsection