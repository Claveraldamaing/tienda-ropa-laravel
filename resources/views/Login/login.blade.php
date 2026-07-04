<x-app-layout>

    @section('css')
        <link rel="stylesheet" href="{{ asset('CSS/login.css') }}">
    @endsection

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4" style="width: 100%; max-width: 400px;">
            <h2 class="text-center mb-4">Iniciar Sesión</h2>
            <form method="POST" action="{{ route('login.logear') }}">
                @csrf
                @method('post')
                <div class="form-group mb-3">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-custom">INICIAR SESIÓN</button>
                <div class="text-center mt-4">
                    <a href="{{ route('login.registro') }}">CREAR NUEVA CUENTA</a>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>

