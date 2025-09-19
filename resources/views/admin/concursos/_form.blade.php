<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Coluna de Informações Básicas --}}
    <div class="lg:col-span-1 space-y-6">
        <div>
            <label for="titulo" class="block text-sm font-medium text-gray-300">Título do Cargo/Concurso</label>
            <input type="text" name="titulo" id="titulo" value="{{ old('titulo', $concurso->titulo ?? '') }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white focus:ring-green-500 focus:border-green-500">
        </div>
        <div>
            <label for="orgao_id" class="block text-sm font-medium text-gray-300">Órgão</label>
            <select name="orgao_id" id="orgao_id" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white focus:ring-green-500 focus:border-green-500">
                <option value="">Selecione um órgão</option>
                @foreach($orgaos as $orgao)
                    <option value="{{ $orgao->id }}" @selected(old('orgao_id', $concurso->orgao_id ?? '') == $orgao->id)>{{ $orgao->nome }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="banca_id" class="block text-sm font-medium text-gray-300">Banca</label>
            <select name="banca_id" id="banca_id" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white focus:ring-green-500 focus:border-green-500">
                <option value="">Selecione uma banca</option>
                @foreach($bancas as $banca)
                    <option value="{{ $banca->id }}" @selected(old('banca_id', $concurso->banca_id ?? '') == $banca->id)>{{ $banca->nome }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="ano" class="block text-sm font-medium text-gray-300">Ano</label>
            <input type="number" name="ano" id="ano" value="{{ old('ano', $concurso->ano ?? date('Y')) }}" required min="2000" max="2099" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white focus:ring-green-500 focus:border-green-500">
        </div>
        <div>
            <label for="edital_url" class="block text-sm font-medium text-gray-300">URL do Edital (Opcional)</label>
            <input type="url" name="edital_url" id="edital_url" value="{{ old('edital_url', $concurso->edital_url ?? '') }}" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white focus:ring-green-500 focus:border-green-500">
        </div>
         <div>
            <label class="flex items-center">
                <input type="hidden" name="ativo" value="0">
                <input type="checkbox" name="ativo" value="1" class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600 focus:ring-green-500" @checked(old('ativo', $concurso->ativo ?? true))>
                <span class="ml-2 text-sm text-gray-300">Concurso Ativo (visível para os alunos)</span>
            </label>
        </div>
    </div>

    {{-- Coluna de Tópicos (Edital) --}}
    <div class="lg:col-span-2">
        <label class="block text-sm font-medium text-gray-300">Conteúdo do Edital (Selecione os Tópicos)</label>
        <div class="mt-1 bg-gray-900 border border-gray-600 rounded-md p-4 max-h-[450px] overflow-y-auto">
            @forelse ($topicosCatalogo as $areaNome => $topicos)
                <div class="mb-4">
                    <p class="font-bold text-green-400 border-b border-gray-700 pb-2">{{ $areaNome }}</p>
                    <div class="space-y-1 mt-2">
                        @foreach($topicos as $topico)
                            <label class="flex items-center space-x-3 p-2 rounded hover:bg-gray-700/50 cursor-pointer">
                                <input type="checkbox" name="topicos[]" value="{{ $topico->id }}" class="h-4 w-4 rounded border-gray-500 bg-gray-600 text-green-600 focus:ring-green-500 focus:ring-offset-gray-800"
                                       @checked(in_array($topico->id, old('topicos', $topicosDoConcursoIds ?? [])))>
                                <span class="text-gray-300">{{ $topico->nome }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Nenhum tópico encontrado no catálogo. Cadastre os tópicos primeiro na seção "Catálogo de Tópicos".</p>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
    <a href="{{ route('admin.concursos.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
    <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
        Salvar Concurso
    </button>
</div>