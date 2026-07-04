<x-app-layout>
    @section('css')
    <link rel="stylesheet" href="{{ asset('CSS/carrito.css') }}">
    @endsection

    <table class="table table-striped container">
        <thead>
            <tr>
                <th>Producto ID</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detalle_pedidos as $detalle)
            <tr>
                <td>{{ $detalle->producto->nombre }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td>{{ $detalle->precio_unitario }}</td>
                <td>{{ $detalle->subtotal }}</td>
            </tr>
            @endforeach
        </tbody>
        
    </table>
    <div class="d-flex justify-content-center mt-4">
        <a href="{{ url('/admin') }}" class="btn btn-primary">Volver</a>
    </div>
    
</x-app-layout>

