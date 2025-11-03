@extends('layouts.app')

@section('title', 'Login')
@section('header', 'Acessar o Sistema')

@section('content')
    <!-- Mensagens de erro -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif
   
        
    <div class="hud-layout">
    <form action="{{ route('login.submit') }}" method="POST" class="card p-4 shadow-sm " >
        @csrf

        <div>
            <p class="title-login">
                Login
            </p>
        </div>


        <div class="mb-3">
            <label class="">E-mail</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }} " placeholder="👤 Informe seu email">
            
        </div>

        <div class="mb-3">
            <label >Senha</label>
            <input type="password" name="password" class="form-control" placeholder="🔒Informe sua senha">
        </div>
        <div class="botao-entrar">
        <button type="submit" class="btn btn-primary w-100 ">Entrar</button>
        </div>
    </form>

    <style>

        .title-login{
            display:flex;
            justify-content: center;
            
            font-size: 30px;
            font-weight: bold;
            
        }
        .hud-layout{
            display: flex;
            margin: auto;
            justify-content: center;
            align-items: center;  
            height: 100vh;
           
        }
        .form-control{
            border-radius: 25px;
        }
        label{
            margin: auto;
        }
        .card{

            margin-bottom: 100px;
            width: 350px;
            height: 330px;
            background: linear-gradient(to top right, #d0fafaff, #edf9fcff);
            border: none;
            border-radius: 15px;

        }
       

       .btn{
            background: linear-gradient(to top right, #617c76ff, #21d1f0ff);
            border: none;
            border-radius: 15px;

       }
        .botao-entrar{
            position: relative;
            top: 15px;
            display:flex;   
        }
    </style>
    </div>


@endsection
