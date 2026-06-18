<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Estudante;
use Illuminate\Http\Request;

class CursosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cursos = Curso::with('estudantes')->get();

        return view('cursos.index', [
            'cursos' => $cursos
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cursos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'nome' => 'required',
            'carga_horaria' => 'required|numeric'
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'carga_horaria.required' => 'A carga horaria é obrigatória.'
        ]);

        Curso::create([
            'nome' => $request->nome,
            'carga_horaria' => $request->carga_horaria,
        ]);

        return redirect('/cursos')
            ->with('sucesso', 'Curso cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cursos = Curso::findOrFail($id);
        return view('cursos.editar', ['cursos' => $cursos]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $curso = Curso::findOrFail($id);

        $request->validate([
            'nome' => 'required',
            'carga_horaria' => 'required|numeric'
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'carga_horaria.required' => 'A carga horaria é obrigatória.'
        ]);

        $curso->update([
            'nome' => $request->nome,
            'carga_horaria' => $request->carga_horaria,
        ]);

        return redirect('/cursos')
            ->with('sucesso', 'Curso atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Curso::destroy($id);
        return redirect('/cursos')
            ->with('sucesso', 'Curso excluído com sucesso!');
    }
    public function relatorio()
    {
        $cursos = Curso::with('estudantes')->get();

        return view('cursos.relatorio', [
            'cursos' => $cursos
        ]);
    }

    public function removerEstudante($cursoId, $estudanteId)
    {
        $curso = Curso::findOrFail($cursoId);

        $curso->estudantes()->detach($estudanteId);

        return redirect('/cursos/relatorio');
    }

}
