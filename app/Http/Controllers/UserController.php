<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        return view('Login/login');
    }

    public function registro(){
        return view('Login/registro');
    }

    public function registrar(Request $request)
        {

            // Crear usuario
            $item = new User();
            $item->name = $request->name;
            $item->email = $request->email;
            $item->password = Hash::make($request->password);
            $item->save();

            // Crear y guardar el cliente asociado
            $cliente = new Cliente();
            $cliente->dni = $request->dni;   
            $cliente->nombre = $item->name;     
            $cliente->numero = $request->numero; 
            $cliente->user_id = $item->id;    
            $cliente->fecha_registro = now();  
            $cliente->save();

            return redirect()->route('login')->with('success', 'Registro exitoso. Por favor, inicia sesión.');
}

public function logear(Request $request)
{
    $credenciales = [
        'email' => $request->email,
        'password' => $request->password
    ];

    if (Auth::attempt($credenciales)) {
        $user = Auth::user();
        if ($user->role == 'admin') {
            return to_route('admin.index');
        }
        return to_route('productos.compras'); 
    }
    return to_route('login');
}
    
    public function dashboard() {
        $user = Auth::user(); // Obtiene el usuario autenticado
        return view('', compact('user')); // Pasa el usuario a la vista
    }

    public function logout(Request $request) {
    Auth::logout(); // Cierra la sesión del usuario
    return redirect()->route('productos.compras')->with('message', 'Has cerrado sesión con éxito.'); // Redirige a la página de productos
}
}
