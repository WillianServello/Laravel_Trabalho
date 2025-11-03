@extends('layouts.app')

@section('title', 'Novo Produto')


@section('content')


<h1 class="headerCss "> Editar Produto </h1>
@if($errors->any())
    <div style="color:red">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif




<form class="tamanhoPe" action="{{ route('produtos.update', $produto) }}" method="POST">
    @csrf
    @method('PUT')
  <div class="form-group">
    <label for="nome">Nome</label>
    <input type="text" name="nome" class="form-control" value="{{ $produto->nome }}" placeholder="Atualizar Nome">
  </div>
  <div class="form-group">
    <label for="preco">Preço</label>
    <input type="text" name="preco" class="form-control" value="{{ $produto->preco }}" placeholder="Atualizar Preço">
  </div>

  <br>
  <a href="{{ route('produtos.index') }}" class="btn btn-primary">← Voltar para lista</a>
  <button type="submit" class="btn btn-success">Atualizar</button>
</form>


@endsection