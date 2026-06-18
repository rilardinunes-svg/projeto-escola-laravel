@extends('layout')

@section('conteudo')

<h2>Login</h2>


@if($errors->any())
    <p class="alert-error">
        {{ $errors->first() }}
    </p>
@endif

<form method="POST" action="/login">
    @csrf

    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Senha">

    <button type="submit">Entrar</button>
</form>

@endsection