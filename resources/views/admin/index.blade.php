<x-app-layout>

    @section('css')
    <link rel="stylesheet" href="{{ asset('CSS/carrito.css') }}">
    @endsection

    <table class="table table-striped container ">
        <thead>
            <tr>

                <th>CLIENTE</th>
                <th>DIRECCIÓN</th>
                <th>MÉTODO DE PAGO</th>
                <th>MONTO TOTAL</th>
                <th>FECHA PEDIDO</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedidos as $pedido)
            <tr>

                <td>{{ $pedido->cliente->dni ?? 'Sin cliente' }}</td>
                <td>{{ $pedido->direccion }}</td>
                <td>{{ $pedido->metodo_pago->tipo_pago ?? 'Sin método' }}</td>
                <td>{{ $pedido->monto_total }}</td>
                <td>{{ $pedido->fecha_pedido }}</td>

                <td><a href="{{route('admin.show',$pedido->id)}}">VER MAS</a></td>

            </tr>
            @endforeach
        </tbody>
    </table>

</x-app-layout>

