<x-app-layout>

    @section('css')
    <link rel="stylesheet" href="../../../CSS/DetallePrenda.css"> <!-- Cambia el enlace según sea necesario -->
    @endsection

    <div class="container py-4">
        <div class="row">
            <!-- Columna izquierda: Carrusel -->
            <div class="col-12 col-md-6 col-lg-5 mb-3">
                <div id="carouselExampleIndicators" class="carousel slide">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset($producto->imagenes->first()->url) }}" class="d-block w-100" alt="...">
                        </div>
                        @foreach($producto->imagenes as $imagen)
                            <div class="carousel-item">
                                <img src="{{ asset($imagen->url) }}" class="d-block w-100" alt="...">
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <!-- Columna derecha: Detalles del producto -->
            <div class="col-12 col-md-6 col-lg-7">
                <div class="product-detail">

                    <div class="NombrePrenda">
                        <h2>{{ $producto->nombre }}</h2>
                    </div>

                    <div class="PrecioPrenda">
                        <h4>S/ {{ number_format($producto->precio, 2) }}</h4>
                    </div>

                    <!-- Formulario para agregar al carrito -->
                    <form action="{{ route('productos.agregarcarrito') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $producto->id }}">
                        <input type="hidden" name="nombre" value="{{ $producto->nombre }}">
                        <input type="hidden" name="precio" value="{{ $producto->precio }}">

                        <div class="form-group">
                            <div class="TextoTallas">
                                <h6>TALLAS:</h6>
                            </div>
                            <select name="talla" class="form-select" aria-label="Default select example" required>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                            </select>
                        </div>

                        <!-- Selector de cantidad -->
                        <div class="quantity-container my-3 d-flex align-items-center">
                            <button class="btn btn-outline-secondary quantity-btn" type="button">-</button>
                            <input type="text" class="form-control mx-2 text-center quantity-input" value="1" readonly style="width: 60px;">
                            <button class="btn btn-outline-secondary quantity-btn" type="button">+</button>
                        </div>

                        <!-- Campo de cantidad oculto para enviar al servidor -->
                        <input type="hidden" name="cantidad" id="cantidad" value="1">

                        <!-- Verifica si el usuario está autenticado -->
                        @if(Auth::check())
                        <!-- Botón para agregar al carrito si el usuario está autenticado -->
                        <button type="submit" class="btnSeleccion">AÑADIR AL CARRITO</button>
                    @else
                        <!-- Botón para redirigir al inicio de sesión si no está autenticado -->
                        <button type="button" onclick="window.location='{{ route('login') }}'" class="btnSeleccion">INICIA SESIÓN</button>
                    @endif
                    </form>

                    <!-- Información adicional del producto -->
                    <div class="product-info mt-3">
                        <p><strong>SKU:</strong> N/D</p>
                        <p><strong>Categorías:</strong> COACH JACKET, HARDCORE PLEASURE</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Función para actualizar la cantidad
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', () => {
                const input = button.parentElement.querySelector('.quantity-input');
                let currentValue = parseInt(input.value);

                if (button.textContent === '+') {
                    input.value = currentValue + 1;
                    document.getElementById('cantidad').value = currentValue + 1;
                } else if (button.textContent === '-' && currentValue > 1) {
                    input.value = currentValue - 1;
                    document.getElementById('cantidad').value = currentValue - 1;
                }
            });
        });
    </script>

    <!--
    <div class="container py-4">
        <div class="Separador">
            <h4>PRODUCTOS RELACIONADOS</h4>       
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4">
            <div class="col">
                <div class="card h-100">
                    <div class="img-container">
                        <img src="../../../imagenes/Pantalones/Pantalon 2.png" class="card-img-top" alt="Imagen 1">
                        <img src="../../../imagenes/Pantalones/Pantalon 2.4.png" class="card-img-top hover-img" alt="Imagen 1 Hover">
                        <div class="overlay">
                            <span>VISTA RÁPIDA</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6>URBAN CAMO</h6>
                        <b>S/129.00</b>
                        <div>
                            <button onclick="location.href='../../../HTML/Productos/Pantalones/Prenda2.html';" type="submit" class="btnSeleccion">SELECCIONAR PRENDA</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col">
                <div class="card h-100">
                    <div class="img-container">
                        <img src="../../../imagenes/Pantalones/Pantalon 6.png" class="card-img-top" alt="Imagen 1">
                        <img src="../../../imagenes/Pantalones/Pantalon 6.4.png" class="card-img-top hover-img" alt="Imagen 1 Hover">
                        <div class="overlay">
                            <span>VISTA RÁPIDA</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6>MIDNIGHT CARGO</h6>
                        <b>S/129.00</b>
                        <div>
                            <button onclick="location.href='../../../HTML/Productos/Pantalones/Prenda6.html';" type="submit" class="btnSeleccion">SELECCIONAR PRENDA</button>
                        </div>
                    </div>
                </div>
            </div>
    
            
            <div class="col">
                <div class="card h-100">
                    <div class="img-container">
                        <img src="../../../imagenes/Pantalones/Pantalon 5.png" class="card-img-top" alt="Imagen 1">
                        <img src="../../../imagenes/Pantalones/Pantalon 5.4.png" class="card-img-top hover-img" alt="Imagen 1 Hover">
                        <div class="overlay">
                            <span>VISTA RÁPIDA</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6>SCARLET STREETWEAR</h6>
                        <b>S/129.00</b>
                        <div>
                            <button onclick="location.href='../../../HTML/Productos/Pantalones/Prenda5.html';" type="submit" class="btnSeleccion">SELECCIONAR PRENDA</button>
                        </div>
                    </div>
                </div>
            </div>
    
            
            <div class="col">
                <div class="card h-100">
                    <div class="img-container">
                        <img src="../../../imagenes/Pantalones/Pantalon 3.png" class="card-img-top" alt="Imagen 1">
                        <img src="../../../imagenes/Pantalones/Pantalon 3.3.png" class="card-img-top hover-img" alt="Imagen 1 Hover">
                        <div class="overlay">
                            <span>VISTA RÁPIDA</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6>DESERT DRIFT</h6>
                        <b>S/129.00</b>
                        <div>
                            <button onclick="location.href='../../../HTML/Productos/Pantalones/Prenda3.html';" type="submit" class="btnSeleccion">SELECCIONAR PRENDA</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
-->
</x-app-layout>