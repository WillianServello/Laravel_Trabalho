@extends('layouts.app')

@section('title', 'Novo Produto')
@section('header', 'Cadastrar Produto')

@section('content')

<h1>Novo Produto</h1>

@if($errors->any())
    <div style="color:red">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- <form action="{{ route('produtos.store') }}" method="POST">
    @csrf
    <label>Nome</label>
    <input name="nome" type="text"/>
    <br/>
    <label>Descrição</label>
    <input name="descricao" type="text"/>
    <br/>
    <label>Preço</label>
    <input name="preco" type="text"/>
    <br/>
    <button type="submit">Cadatrar</button>
</form> -->


<form action="{{ route('produtos.store') }}" method="POST">
    @csrf
  <div class="form-group" >
    <label for="nome">Nome</label>
    <input type="text" name="nome"  class="form-control" placeholder="Informar Nome">
  </div>
  

  <div class="form-group">
    <label for="descricao">Preço</label>
    <input type="text" name="descricao" class="form-control" placeholder="Informar Preço">
  </div>

  <div class="form-group">
    <label for="preco">Preço</label>
    <input type="text" name="preco" class="form-control"  placeholder="Informar Preço">
  </div>
  
  <br>
  <a href="{{ route('produtos.index') }}" class="btn btn-primary">← Voltar para lista</a>
  <button type="submit" class="btn btn-success">Criar</button>
</form>



@endsection