@extends('layout')

@section('conteudo')

    <h2>Estudantes por Curso</h2>

    @foreach($cursos as $curso)
        <h3>{{ $curso->nome }}</h3>

        @if($curso->estudantes->count() > 0)
            <ul>
                @foreach($curso->estudantes as $estudante)
                    <li>{{ $estudante->nome }} - {{ $estudante->matricula }}
                        <form method="POST" action="/cursos/{{ $curso->id }}/estudantes/{{ $estudante->id }}" 
                        onsubmit="abrirModal(event)">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Excluir</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Sem estudantes</p>
        @endif

        <hr>
    @endforeach

@endsection