@extends('layout')

@section('conteudo')
    <h2>Novo Estudante</h2>
    <form action="/estudantes" method="POST">
        @csrf

        <label>Nome</label>
        <div class="campo-linha">
            <input type="text" name="nome">

            @error('nome')
                <span class="erro-campo">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <label>Matrícula</label>
        <div class="campo-linha">
            <input type="text" name="matricula">

            @error('matricula')
                <span class="erro-campo">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit">
            Salvar
        </button>
        <br><br>
        <a href="/estudantes" class="btn">Voltar</a>
    </form>
@endsection