@extends('layouts.app')

@section('content')
@auth
    <h1 class="headerCss">Página Inicial</h1>
    <h2 class="tamanhoPe">Seja Bem-Vindo, {{ Auth::user()->name }}!</h2>
    <p>Você está logado e possui acesso total ao sistema.</p>

@endauth

@guest
    <h2>Seja Bem-Vindo</h2>
    <p>Caso não esteja logado clique no botão abaixo ou digite /login na URL.</p>

    <a href="{{ route('login') }}" class="btn btn-success">Efetuar Login</a>
    
@endguest


@endsection