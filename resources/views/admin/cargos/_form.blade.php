<div class="space-y-6">
    <div>
        <label for="nome" class="block text-sm font-medium text-gray-300">Nome do Cargo</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $cargo->nome ?? '') }}" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">
    </div>
    <div>
        <label for="descricao" class="block text-sm font-medium text-gray-300">Descrição (Opcional)</label>
        <textarea name="descricao" id="descricao" rows="4" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">{{ old('descricao', $cargo->descricao ?? '') }}</textarea>
    </div>
</div>
<div class="mt-8 border-t border-gray-700 pt-6 flex justify-end">
    <a href="{{ route('admin.cargos.index') }}" class="text-gray-300 py-2 px-4 rounded-md hover:bg-gray-700">Cancelar</a>
    <button type="submit" class="ml-4 bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">Salvar Cargo</button>
</div>