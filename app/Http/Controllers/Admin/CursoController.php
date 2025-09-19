<?php

// Caminho: app/Http/Controllers/Admin/AdminCursoController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

// ATUALIZAÇÃO: O nome da classe foi alterado para ser único
class CursoController extends Controller
{
    /**
     * CORRIGIDO: Exibe a lista de cursos no painel de administração.
     */
    public function index(): View
    {
        // Agora busca todos os cursos, não apenas os publicados
        $cursos = Curso::latest()->paginate(10); 
        // E aponta para a view correta do admin
        return view('admin.cursos.index', compact('cursos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('admin.cursos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255|unique:cursos',
            'descricao' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'publicado' => 'sometimes|boolean',
            'categorias' => 'nullable|array',
            'categorias.*' => 'exists:categorias,id',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $curso = Curso::create([
            'titulo' => $validatedData['titulo'],
            'slug' => Str::slug($validatedData['titulo']),
            'descricao' => $validatedData['descricao'],
            'thumbnail_url' => $thumbnailPath ? Storage::url($thumbnailPath) : null,
            'publicado' => $request->has('publicado'),
        ]);

        if (!empty($validatedData['categorias'])) {
            $curso->categorias()->sync($validatedData['categorias']);
        }

        return redirect()->route('admin.cursos.index')->with('success', 'Curso criado com sucesso!');
    }

    /**
     * CORRIGIDO: Exibe os detalhes de um curso específico no painel de administração.
     */
    public function show(Curso $curso): View
    {
        // Carrega o curso com seus módulos e aulas para a gestão
        $curso->load('modulos.aulas');
        // Aponta para a view correta do admin
        return view('admin.cursos.show', compact('curso'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curso $curso)
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('admin.cursos.edit', compact('curso', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Curso $curso)
    {
        $validatedData = $request->validate([
            'titulo' => 'required|string|max:255|unique:cursos,titulo,' . $curso->id,
            'descricao' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'publicado' => 'sometimes|boolean',
            'categorias' => 'nullable|array',
            'categorias.*' => 'exists:categorias,id',
        ]);

        $dadosParaAtualizar = [
            'titulo' => $validatedData['titulo'],
            'slug' => Str::slug($validatedData['titulo']),
            'descricao' => $validatedData['descricao'],
            'publicado' => $request->has('publicado'),
        ];

        if ($request->hasFile('thumbnail')) {
            if ($curso->thumbnail_url) {
                $caminhoAntigo = str_replace('/storage', '', parse_url($curso->thumbnail_url, PHP_URL_PATH));
                Storage::disk('public')->delete($caminhoAntigo);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            $dadosParaAtualizar['thumbnail_url'] = Storage::url($thumbnailPath);
        }

        $curso->update($dadosParaAtualizar);
        $curso->categorias()->sync($validatedData['categorias'] ?? []);

        return redirect()->route('admin.cursos.index')->with('success', 'Curso atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curso $curso)
    {
        if ($curso->thumbnail_url) {
            $caminhoAntigo = str_replace('/storage', '', parse_url($curso->thumbnail_url, PHP_URL_PATH));
            Storage::disk('public')->delete($caminhoAntigo);
        }
        $curso->delete();
        return redirect()->route('admin.cursos.index')->with('success', 'Curso excluído com sucesso!');
    }
}