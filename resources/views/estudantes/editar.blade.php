@extends('layout')

@section('conteudo')

    <h2>Editar Estudante</h2>

    <form method="POST" action="/estudantes/{{ $estudantes->id }}">
        @csrf
        @method('PUT')
        <label>Nome</label>
        <div class="campo-linha">
            <input type="text" name="nome" value="{{ $estudantes->nome }}">

            @error('nome')
                <span class="erro-campo">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <label>Matrícula</label>
        <div class="campo-linha">
            <input type="text" name="matricula" value="{{ $estudantes->matricula }}">

            @error('matricula')
                <span class="erro-campo">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit">Salvar</button>
        <br><br>
        <a href="/estudantes" class="btn">Voltar</a>
    </form>

@endsection