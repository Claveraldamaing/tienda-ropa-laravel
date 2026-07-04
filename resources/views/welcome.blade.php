<x-app-layout>

    @section('css')
        <link rel="stylesheet" href="../CSS/principal.css"> <!-- Cambia el enlace según sea necesario -->
    @endsection

    <div class=" py-4">
        <div  id="slider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button class="active" data-bs-target="#slider" data-bs-slide-to="0"></button>
                <button data-bs-target="#slider" data-bs-slide-to="1"></button>
                <button data-bs-target="#slider" data-bs-slide-to="2"></button>
                <button data-bs-target="#slider" data-bs-slide-to="3"></button>
            </div>
            <div class="carousel-inner carousel-fade">
                <div class="carousel-item active" data-bs-interval="4000">
                    <img class="d-block w-100 carousel-img img-fluid " src="/imagenes/PortadaGrafitiR.png" alt="">
                    <div class="carousel-caption d-none d-md-block">
                        <a href="{{ route('productos.compras') }}" class="custom-button">MIRAR TODA LA COLECCIÓN</a>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="4000">
                    <img class="d-block w-100 carousel-img img-fluid " src="/imagenes/PortadaOscuraR.png" alt="">
                    <div class="carousel-caption d-none d-md-block">
                        <a href="{{ route('productos.compras') }}" class="custom-button">MIRAR TODA LA COLECCIÓN</a>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="4000">
                    <img class="d-block w-100 carousel-img img-fluid" src="../imagenes/PortadaGrafiti2R.png" alt="">
                    <div class="carousel-caption d-none d-md-block">
                        <a href="{{ route('productos.compras') }}" class="custom-button">MIRAR TODA LA COLECCIÓN</a>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="4000">
                    <img class="d-block w-100 carousel-img img-fluid" src="/imagenes/PortadaOscuraR.png" alt="">
                    <div class="carousel-caption d-none d-md-block">
                        <a href="{{ route('productos.compras') }}" class="custom-button">MIRAR TODA LA COLECCIÓN</a>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" data-bs-target="#slider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" ></span>
            </button>

            <button class="carousel-control-next" data-bs-target="#slider" data-bs-slide="next">
                <span class="carousel-control-next-icon" ></span>
            </button>
        </div>
    </div>
    
    <div class="container py-4">
        <div class="row row-cols-3 row-cols-md-3 row-cols-lg-3">
            <div class="col mb-4">
                <div class="card h-100">
                    <div class="image-container">
                        <img src="../imagenes/Pantalones/Pantalon 1.1.png" class="card-img-top" alt="Imagen 1">
                    </div>
                </div>
            </div>
            <div class="col mb-4">
                <div class="card h-100">
                    <div class="image-container">
                        <img src="../imagenes/Pantalones/Pantalon 4.1.png" class="card-img-top" alt="Imagen 2">
                    </div>
                </div>
            </div>
            <div class="col mb-4">
                <div class="card h-100">
                    <div class="image-container">
                        <img src="../imagenes/Pantalones/Pantalon 6.1.png" class="card-img-top" alt="Imagen 3">
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>