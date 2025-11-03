<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Meu CRUD')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    
</head>
<body class="container cor">
    <style>

        
        body{
            box-shadow: 0 10px 10px rgba(10, 10, 10, 0.5);
            
        }
        .cor {
            
        min-height: 100vh; /* pega a tela inteira */
        width: 100%;
        }
        .navbar{
            box-shadow: 0 0px 10px rgba(10, 10, 10, 0.6);
            border-radius: 10px;
        }
        .navhud{
            padding: 15px;
            
        }

        .rodape{
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 0;
        }

        .tcc{
            margin-left: 10px;
            font-size: 20px;
            font-weight: bold;
        }

        .fonttexto{

            color: black;
            font-size: 18px;
        }
        
        .headerCss{
            padding: 10px;
            display: inline-block;
            
            border-radius: 20px;
            background: linear-gradient(to top right, #d1faffff, #faf1f1ff);
            
        }
        .cabecahud{
            margin-top: 40px;
            
            
        }
        .tamanhoPe{
            margin-top: 30px;
        }
    </style>
    
    <header>
    
    
        


        <!-- Descobri que esse if serve para não aparecer nas paginas que você não quer que apareça, que nem o sair no login ou a navBar -->
    @if(Auth::check())
    <nav class="navbar navhud navbar-expand-lg navbar-light bg-light container">
    <a class="navbar-brand tcc" href="#">TCC</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link fonttexto" href="{{ url('/welcome') }}">Página Inicial</a>
            </li>

            <li class="nav-item">
                <a class="nav-link fonttexto" href="{{ url('/produtos') }}">Produtos</a>
            </li>
        </ul>



                
        


            </div>
        </div>
        @if(Auth::check())
        <div class="topo">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf

                <button class="btn btn-danger btn-sm ">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
                    
                </style>
            </form>

            <style>
                .topo {
                    display: flex;
                    justify-content: flex-start;
                    align-items: center;
                    padding: 10px 20px;
                    background: #f8f9fa;
                }
            </style>
        </div>
        @endif    
    </nav>
     @endif  




    
         @if(Auth::check())   
        <div class="container cabecahud">
            <h1 class="">@yield('header', '')</h1>
        </div>
        @endif    

    </header>
         

    <main class="container">
        @yield('content')
    </main>

    @if(Auth::check())   
    <footer class="mt-4 text-center text-muted rodape">
        <hr>
        <p>&copy; {{ date('Y') }} - Meu CRUD Simples</p>
    </footer>
    @endif   




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
