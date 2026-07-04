<x-app-layout>

    @section('css')
        <link rel="stylesheet" href="{{ asset('CSS/carrito.css') }}">
    @endsection

    <div class="container my-5">
        <h2 class="text-center mb-4">Carrito de Compras</h2>

        <!-- Tabla de carrito -->
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="text-center" style="width: 15%;">Imagen</th>
                    <th scope="col">Nombre</th>
                    <th scope="col" class="text-center">Precio Unitario</th>
                    <th scope="col" class="text-center">Cantidad</th>
                    <th scope="col" class="text-center">Subtotal</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach (session('carrito', []) as $index => $producto)
                    <tr>
                        <!-- Columna para la imagen -->
                        <td class="text-center">
                            <img src="{{ asset($producto['imagen']) }}" class="img-fluid" alt="{{ $producto['nombre'] }}">
                        </td>

                        <!-- El nombre, precio, cantidad, y subtotal -->
                        <td>{{ $producto['nombre'] }}</td>
                        <td class="text-center">S/ {{ number_format($producto['precio'], 2) }}</td>
                        <td class="text-center">{{ $producto['cantidad'] }}</td>
                        <td class="text-center">S/ {{ number_format($producto['subtotal'], 2) }}</td>

                        <!-- Columna de acciones -->
                        <td class="text-center">
                            <form action="{{ route('productos.eliminarCarrito') }}" method="POST">
                                @csrf
                                <input type="hidden" name="index" value="{{ $index }}">
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @php $total += $producto['subtotal']; @endphp
                @endforeach
            </tbody>
        </table>

        <!-- Total del carrito -->
        <div class="d-flex justify-content-end">
            <h4>Total: S/ {{ number_format($total, 2) }}</h4>
        </div>

        <!-- Botón para continuar con la compra -->
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-custom">Proceder al Pago</button>
        </div>
    </div>

</x-app-layout>
