<x-app-layout>

    @section('css')
        <link rel="stylesheet" href="../CSS/compras.css"> <!-- Cambia el enlace según sea necesario -->
    @endsection


    <div class=" container py-3">
        <h5 onclick="location.href='{{ route('principal') }}';" class="inicio">INICIO / <span class="fijo">PRODUCTOS</span> </h5>
    </div>
    
    <div class="container py-4">
        <div class="row">
            <div class="col-12 col-md-2 col-lg-3">
                <div>
                    <h5>PRODUCTOS</h5>
                </div>
                <div class="ProductosCategoria">
                    <h6>CASACAS</h6>
                </div>
                <div class="ProductosCategoria">
                    <h6 onclick="location.href='';">PANTALONES</h6>
                </div>
                <div class="ProductosCategoria">
                    <h6 onclick="location.href='';">SHORTS</h6>
                </div>
                <div class="ProductosCategoria">
                    <h6 onclick="location.href='';">POLOS</h6>
                </div>
            </div>
            <div class="col-12 col-md-10 col-lg-9">
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach($productos as $producto)
                    <div class="col">
                        <div class="card">
                            <div class="img-container">
                                
                                @if($producto->imagenes->isNotEmpty())
                            
                                    <img src="{{ asset($producto->imagenes->first()->url) }}" class="card-img-top" alt="Imagen Principal">
                            
                                    @if($producto->imagenes->count() > 1)
                                        <img src="{{ asset($producto->imagenes[1]->url) }}" class="card-img-top hover-img" alt="Imagen Hover">
                                    @endif
                                @else
                            
                                    <img src="{{ asset('imagenes/default.png') }}" class="card-img-top" alt="Imagen por defecto">
                                @endif
                                <div class="overlay">
                                    <span>VISTA RÁPIDA</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h6>{{ $producto->nombre }}</h6>
                                <b>S/{{ number_format($producto->precio, 2) }}</b>
                                <div class="d-flex mt-2">
                                    <button onclick="location.href='{{ route('productos.prendas', $producto->id) }}';" type="button" class="btnSeleccion">SELECCIONAR PRENDA</button>
                                </div>
                            </div>
                        </div>  
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-3">
                    {{$productos->links()}}
                </div>
            </div>          
            </div>
        </div>
    </div>
</x-app-layout>
