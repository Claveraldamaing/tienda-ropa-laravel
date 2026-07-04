<x-app-layout>

    @section('css')
        <link rel="stylesheet" href="{{ asset('CSS/login.css') }}">
    @endsection

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card p-4" style="width: 100%; max-width: 400px;">
            <h2 class="text-center mb-4">Registro</h2>

            <form method="POST" action="{{ route('login.registrar') }}">
                @csrf
                @method('POST')
                <div class="form-group">
                    <label for="name">Nombre Completo</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <hr>
                <h4 class="text-center mt-3">Información de Cliente</h4>
                <div class="form-group">
                    <label for="dni">DNI</label>
                    <input type="text" class="form-control" id="dni" name="dni" required>
                </div>
                <div class="form-group">
                    <label for="numero">Número de Teléfono</label>
                    <input type="text" class="form-control" id="numero" name="numero" required>
                </div>
                <button type="submit" class="btn btn-custom btn-block mt-3">Registrarse</button>
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}">¿Ya tienes una cuenta? Iniciar sesión</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
