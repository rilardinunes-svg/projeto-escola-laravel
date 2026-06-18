@extends('layout')

@section('conteudo')

    <h2>Lista de Cursos</h2>

    <a class="btn" href="/cursos/novo">Novo Curso</a>

    @if(session('sucesso'))
        <div class="alert-success">
            {{ session('sucesso') }}
        </div>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Carga Horária</th>
            <th>Estudantes</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>

        @foreach($cursos as $curso)
            <tr>
                <td>{{ $curso->id }}</td>
                <td>{{ $curso->nome }}</td>
                <td>{{ $curso->carga_horaria }}</td>
                <td>
                    @foreach($curso->estudantes as $estudante)
                        <span class="badge">
                            {{ $estudante->nome }}
                        </span>
                    @endforeach
                </td>
                <td><a class="botao-editar" href="/cursos/editar/{{ $curso->id }}">Editar</a></td>
                <td>
                    <form method="POST" action="/cursos/{{ $curso->id }}" onsubmit="abrirModal(event)">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="botao-excluir">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach

    </table>

@endsection