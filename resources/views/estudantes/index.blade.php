@extends('layout')

@section('conteudo')

    <h2>Lista de Estudantes</h2>

    <a class="btn" href="/estudantes/novo">
        Novo Estudante
    </a>

    @if(session('sucesso'))
        <div class="alert-success">
            {{ session('sucesso') }}
        </div>
    @endif

    @if(session('erro'))
        <div class="alert-erro-estudante">
            ❌ {{ session('erro') }}
        </div>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Matrícula</th>
            <th>Editar</th>
            <th>Excluir</th>
            <th>Vincular cursos</th>

        </tr>

        @foreach($estudantes as $estudante)
            <tr>
                <td>{{ $estudante->id }}</td>
                <td>{{ $estudante->nome }}</td>
                <td>{{ $estudante->matricula }}</td>
                <td><a class="botao-editar" href="/estudantes/editar/{{ $estudante->id }}">Editar</a></td>
                <td>
                    <form method="POST" action="/estudantes/{{ $estudante->id }}" onsubmit="abrirModal(event)">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="botao-excluir">Excluir</button>
                    </form>
                </td>
                <td>
                    <form method="POST" action="/estudantes/{{ $estudante->id }}/adicionar-curso">
                        @csrf

                        <select name="curso_id" required>
                            <option value="">Selecione um curso</option>

                            @foreach($cursos as $curso)
                                <option value="{{ $curso->id }}">
                                    {{ $curso->nome }}
                                </option>
                            @endforeach
                        </select>

                        <button>Vincular</button>
                    </form>
                </td>
            </tr>
        @endforeach

    </table>

@endsection