<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="../imagenes/CJ.jpg" alt="" height="50">
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mi-menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mi-menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('principal') }}">INICIO</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('productos.compras') }}">ROPA</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://wa.me/51923216654">CONTACTANOS</a>
                </li>
                <a class="nav-link" href="{{route('productos.carrito')}}">
                    <img  src="../imagenes/CarritoCompras.png" alt="Carrito" height="40">
                </a> 
            </ul>

            <div class="d-flex align-items-center">             
                @if(Auth::check()) <!-- Verifica si el usuario está autenticado -->
                    <span class="navbar-text me-3">
                        {{ Auth::user()->name }} <!-- Muestra el nombre del usuario -->
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Cerrar Sesión</button>
                    </form>
                @else
                    <a class="btn btn-outline-primary ms-4" href="{{ route('login') }}">Iniciar Sesión</a>
                @endif
            </div>
        </div>
    </div>
</nav>