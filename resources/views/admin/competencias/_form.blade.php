<div class="space-y-6">
    <div>
        <label for="cargo_id" class="block text-sm font-medium text-gray-300">Cargo ao qual esta competência pertence</label>
        <select name="cargo_id" id="cargo_id" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">
            <option value="">Selecione um Cargo</option>
            @foreach($cargos as $cargo)
                <option value="{{ $cargo->id }}" @selected(old('cargo_id', $competencia->cargo_id ?? '') == $cargo->id)>{{ $cargo->nome }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="nome" class="block text-sm font-medium text-gray-300">Nome da Competência (Matéria)</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $competencia->nome ?? '') }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">
    </div>
    <div>
        <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
        <textarea name="descricao" id="descricao" rows="4" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">{{ old('descricao', $competencia->descricao ?? '') }}</textarea>
    </div>
</div>
<div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
    <a href="{{ route('admin.competencias.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
    <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">Salvar Competência</button>
</div>