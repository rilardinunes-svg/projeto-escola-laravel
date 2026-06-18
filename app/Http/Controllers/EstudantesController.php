<?php

namespace App\Http\Controllers;
use App\Models\Curso;
use App\Models\Estudante;
use Illuminate\Http\Request;

class EstudantesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estudantes = Estudante::with('cursos')->get();
        $cursos = Curso::all();

        return view('estudantes.index', [
            'estudantes' => $estudantes,
            'cursos' => $cursos
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('estudantes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'nome' => 'required',
            'matricula' => 'required|unique:estudantes,matricula'
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'matricula.required' => 'A matrícula é obrigatória.',
            'matricula.unique' => 'Esta matrícula já está cadastrada.'
        ]);

        Estudante::create([
            'nome' => $request->nome,
            'matricula' => $request->matricula,
        ]);

        return redirect('/estudantes')
            ->with('sucesso', 'Estudante cadastrado com sucesso!');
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
        $estudantes = Estudante::findOrFail($id);
        return view('estudantes.editar', ['estudantes' => $estudantes]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $estudante = Estudante::findOrFail($id);

        $request->validate([
            'nome' => 'required',
            'matricula' => 'required|unique:estudantes,matricula'
        ], [
            'nome.required' => 'O nome é obrigatório.',
            'matricula.required' => 'A matrícula é obrigatória.',
            'matricula.unique' => 'Esta matrícula já está cadastrada.'
        ]);

        $estudante->update([
            'nome' => $request->nome,
            'matricula' => $request->matricula,
        ]);

        return redirect('/estudantes')
            ->with('sucesso', 'Estudante atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Estudante::destroy($id);
        return redirect('/estudantes')
            ->with('sucesso', 'Estudante excluído com sucesso!');
    }

    public function adicionarCurso(Request $request, $id)
    {
        $estudante = Estudante::findOrFail($id);

        if ($estudante->cursos()->where('curso_id', $request->curso_id)->exists()) {

            return redirect('/estudantes')
                ->with('erro', 'Este estudante já está matriculado neste curso!');
        }

        $estudante->cursos()->attach($request->curso_id);

        return redirect('/estudantes')
            ->with('sucesso', 'Curso vinculado com sucesso!');
    }
}
