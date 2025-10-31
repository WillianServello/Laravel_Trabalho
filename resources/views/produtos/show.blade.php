@extends('layouts.app')

@section('title', 'Novo Produto')
@section('header', 'Cadastrar Produto')

@section('content')

<h1>Detalhes do Produto</h1>





<ul class="list-group list-group-flush">
  <li class="list-group-item"><strong>ID:</strong> {{ $produto->id }}</li>
  <li class="list-group-item"><strong>Nome:</strong> {{ $produto->nome }}</li>
  <li class="list-group-item"><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</li>
  <li class="list-group-item"><strong>Descrição:</strong> {{ $produto->descricao ?? 'Sem descrição' }}</li>
  <li class="list-group-item"><strong>Criado em:</strong> {{ $produto->created_at->format('d/m/Y H:i') }}</li>
  <li class="list-group-item"><strong>Atualizado em:</strong> {{ $produto->updated_at->format('d/m/Y H:i') }}</li>
</ul>
<br>
<a href="{{ route('produtos.index') }}" class="btn btn-primary">← Voltar para lista</a>
<a href="{{ route('produtos.edit', $produto) }}" class="btn btn-success">✏️ Editar</a>

@endsection



