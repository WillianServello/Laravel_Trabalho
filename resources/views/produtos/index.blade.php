@extends('layouts.app')

@section('title', 'Novo Produto')


@section('content')

<h1 class="headerCss">Lista de Produtos</h1>
<div class="hudnovoproduto ">
    
<a href="{{ route('produtos.create') }}" class="btn btn-success">
    <i class="fa-solid fa-plus"></i></a>
    
</div>


<table class="table">
  <thead class="table-dark">
   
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
                <a href="{{ route('produtos.show', $produto) }}" class="btn btn-primary ">Ver</a>
                <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-secondary ">Editar</a>
                <form action="{{ route('produtos.destroy', $produto) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rodapetable">Excluir</button>
                </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<style>

    .hudnovoproduto{
        display:flex;
        margin-left: 95%;
    }
    table {
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid black;
        border-radius: 15px;
        overflow: hidden;
        margin-top: 10px;
    }
</style>
@endsection 