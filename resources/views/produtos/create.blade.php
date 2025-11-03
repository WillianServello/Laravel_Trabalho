@extends('layouts.app')

@section('title', 'Novo Produto')


@section('content')

<h1 class="headerCss">Novo Produto</h1>

@if($errors->any())
    <div style="color:red">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



<form class="tamanhoPe" action="{{ route('produtos.store') }}" method="POST">
    @csrf
  <div class="form-group" >
    <label for="nome">Nome</label>
    <input type="text" name="nome"  class="form-control" placeholder="Informar Nome">
  </div>
  

  <div class="form-group">
    <label for="descricao">Descrição</label>
    <input type="text" name="descricao" class="form-control" placeholder="Informar a Descrição">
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