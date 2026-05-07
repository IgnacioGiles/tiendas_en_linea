<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLogin()
    {
        return view('auth.login');
    }
    
    // Procesar login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        $usuario = Usuario::where('email', $request->email)->first();
        
        if ($usuario && Hash::check($request->password, $usuario->password)) {
            Auth::login($usuario);
            
            if ($usuario->rol === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Bienvenido al panel de administración');
            }
            
            return redirect()->route('inicio')->with('success', 'Inicio de sesión exitoso');
        }
        
        return back()->with('error', 'Credenciales incorrectas');
    }
    
    // Mostrar formulario de registro
    public function showRegistro()
    {
        return view('auth.registro');
    }
    
    // Procesar registro
    public function registro(Request $request)
    {
        $request->validate([
            'ci' => 'required|unique:cliente,ci',
            'nombres' => 'required|string|max:100',
            'ap_paterno' => 'nullable|string|max:100',
            'ap_materno' => 'nullable|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'nro_celular' => 'nullable|string|max:20',
            'password' => 'required|min:6|confirmed'
        ]);
        
        // Crear usuario
        $usuario = Usuario::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => 'cliente',
            'estado' => true
        ]);
        
        // Crear cliente
        Cliente::create([
            'ci' => $request->ci,
            'usuario_id' => $usuario->id,
            'nombres' => $request->nombres,
            'ap_paterno' => $request->ap_paterno,
            'ap_materno' => $request->ap_materno,
            'correo' => $request->email,
            'nro_telefono' => $request->nro_telefono,
            'nro_celular' => $request->nro_celular
        ]);
        
        Auth::login($usuario);
        
        return redirect()->route('inicio')->with('success', 'Registro exitoso. ¡Bienvenido!');
    }
    
    // Cerrar sesión
    public function logout()
    {
        Auth::logout();
        return redirect()->route('inicio')->with('success', 'Sesión cerrada correctamente');
    }
    
    // Perfil de usuario
    public function perfil()
    {
        $usuario = Auth::user();
        $cliente = $usuario->cliente;
        return view('auth.perfil', compact('usuario', 'cliente'));
    }
    
    // Actualizar perfil
    public function actualizarPerfil(Request $request)
    {
        $usuario = Auth::user();
        $cliente = $usuario->cliente;
        
        $request->validate([
            'nombres' => 'required|string|max:100',
            'ap_paterno' => 'nullable|string|max:100',
            'ap_materno' => 'nullable|string|max:100',
            'nro_celular' => 'nullable|string|max:20'
        ]);
        
        $cliente->update([
            'nombres' => $request->nombres,
            'ap_paterno' => $request->ap_paterno,
            'ap_materno' => $request->ap_materno,
            'nro_telefono' => $request->nro_telefono,
            'nro_celular' => $request->nro_celular
        ]);
        
        return back()->with('success', 'Perfil actualizado correctamente');
    }
}