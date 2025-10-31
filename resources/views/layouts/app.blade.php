<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Meu CRUD')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
</head>
<body class="container-fluid">
    
    
    <header class="mb-4">
    
    <div class="topo">
        @if(Auth::check())
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button class="btn btn-danger btn-sm sair fa-solid fa-door-open">Sair</button>
                

                <style>
                    .topo {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 10px 20px;
                        background: #f8f9fa;
                    }                   

                    
                </style>
            </form>
        @endif    
        


        <!-- Descobri que esse if serve para não aparecer nas paginas que você não quer que apareça, que nem o sair no login ou a navBar -->
    @if(Auth::check())
    <nav class="navbar navbar-expand-lg navbar-light bg-light container">
    <a class="navbar-brand" href="#">TCC</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/welcome') }}">Página Inicial</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ url('/produtos') }}">Produtos</a>
            </li>
        </ul>
                
            </div>
        </div>
    </nav>
     @endif  




     <style>
            .hr_navbar{
                margin-top: auto;
            }
    </style>
     <hr class="hr_navbar">

            
        <div class="container">
            <h1>@yield('header', 'CRUD Laravel')</h1>
        </div>

    </header>
        <hr>    

    <main class="container">
        @yield('content')
    </main>

    <footer class="mt-4 text-center text-muted">
        <hr>
        <p>&copy; {{ date('Y') }} - Meu CRUD Simples</p>
    </footer>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
