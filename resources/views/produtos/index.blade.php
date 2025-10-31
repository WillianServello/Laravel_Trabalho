@extends('layouts.app')

@section('title', 'Novo Produto')
@section('header', 'Cadastrar Produto')

@section('content')

<h1>Lista de Produtos</h1>
<a href="{{ route('produtos.create') }}" class="btn btn-success">Novo Produto</a>

<table class="table">
  <thead>
   
        <tr>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produtos as $produto)
            <tr>
                <td>{{ $produto->nome }}</td>
                <td>{{ $produto->descricao }}</td >
                <td>{{ $produto->preco }}</td>
                <td>
                <a href="{{ route('produtos.show', $produto) }}" class="btn btn-primary">Ver</a>
                <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-secondary">Editar</a>
                <form action="{{ route('produtos.destroy', $produto) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Excluir</button>
                </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection