@extends('layout')
@section('conteudo')

    <h2>Editar Curso</h2>

    <form method="POST" action="/cursos/{{ $cursos->id }}">
        @csrf
        @method('PUT')

        <label>Nome</label>
        <div class="campo-linha">
            <input type="text" name="nome" value="{{ $cursos->nome }}">

            @error('nome')
                <span class="erro-campo">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <label>Carga horaria</label>
        <div class="campo-linha">
            <input type="text" name="carga_horaria" value="{{ $cursos->carga_horaria }}">

            @error('carga_horaria')
                <span class="erro-campo">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit">Salvar</button>
        <br><br>
        <a href="/cursos" class="btn">Voltar</a>
    </form>

@endsection