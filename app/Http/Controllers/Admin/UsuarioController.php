<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // ========== LISTAR USUARIOS ==========
    public function index()
    {
        $usuarios = Usuario::with('cliente')->orderBy('id', 'desc')->paginate(15);
        return view('admin.usuarios.index', compact('usuarios'));
    }
    
    // ========== VER DETALLE ==========
    public function show($id)
    {
        $usuario = Usuario::with('cliente', 'ventas')->findOrFail($id);
        return view('admin.usuarios.show', compact('usuario'));
    }
    
    // ========== FORMULARIO CREAR USUARIO ==========
    public function create()
    {
        return view('admin.usuarios.create');
    }
    
    // ========== GUARDAR USUARIO ==========
    public function store(Request $request)
    {
        $request->validate([
            'ci' => 'required|unique:cliente,ci',
            'nombres' => 'required|string|max:100',
            'ap_paterno' => 'nullable|string|max:100',
            'ap_materno' => 'nullable|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'nro_celular' => 'nullable|string|max:20',
            'rol' => 'required|in:admin,cliente',
            'password' => 'required|min:6|confirmed'
        ]);
        
        // Crear usuario
        $usuario = Usuario::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'estado' => true
        ]);
        
        // Crear cliente asociado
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
        
        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente');
    }
    
    // ========== FORMULARIO EDITAR USUARIO ==========
    public function edit($id)
    {
        $usuario = Usuario::with('cliente')->findOrFail($id);
        return view('admin.usuarios.edit', compact('usuario'));
    }
    
    // ========== ACTUALIZAR USUARIO ==========
    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        $cliente = $usuario->cliente;
        
        $request->validate([
            'ci' => 'required|unique:cliente,ci,' . ($cliente ? $cliente->ci : '') . ',ci',
            'nombres' => 'required|string|max:100',
            'ap_paterno' => 'nullable|string|max:100',
            'ap_materno' => 'nullable|string|max:100',
            'email' => 'required|email|unique:usuarios,email,' . $id,
            'nro_celular' => 'nullable|string|max:20',
            'rol' => 'required|in:admin,cliente',
            'password' => 'nullable|min:6|confirmed'
        ]);
        
        // Actualizar usuario
        $data = [
            'email' => $request->email,
            'rol' => $request->rol,
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $usuario->update($data);
        
        // Actualizar o crear cliente
        if ($cliente) {
            $cliente->update([
                'ci' => $request->ci,
                'nombres' => $request->nombres,
                'ap_paterno' => $request->ap_paterno,
                'ap_materno' => $request->ap_materno,
                'correo' => $request->email,
                'nro_telefono' => $request->nro_telefono,
                'nro_celular' => $request->nro_celular
            ]);
        } else {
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
        }
        
        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente');
    }
    
    // ========== ELIMINAR USUARIO ==========
    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        // Verificar si tiene ventas
        if ($usuario->ventas()->count() > 0) {
            return back()->with('error', 'No se puede eliminar el usuario porque tiene ventas asociadas');
        }
        
        $usuario->delete();
        
        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado correctamente');
    }
    
    // ========== CAMBIAR ROL ==========
    public function cambiarRol($id)
    {
        $usuario = Usuario::findOrFail($id);
        
        if ($usuario->rol === 'admin') {
            $usuario->update(['rol' => 'cliente']);
            $mensaje = 'Usuario cambiado a cliente';
        } else {
            $usuario->update(['rol' => 'admin']);
            $mensaje = 'Usuario cambiado a administrador';
        }
        
        return back()->with('success', $mensaje);
    }
    
    // ========== CAMBIAR ESTADO ==========
    public function cambiarEstado($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->update(['estado' => !$usuario->estado]);
        
        $estado = $usuario->estado ? 'activado' : 'desactivado';
        
        return back()->with('success', "Usuario {$estado} correctamente");
    }
    
    // ========== RESETEAR CONTRASEÑA ==========
    public function resetearPassword($id)
    {
        $usuario = Usuario::findOrFail($id);
        $nuevaPassword = '12345678';
        $usuario->update(['password' => Hash::make($nuevaPassword)]);
        
        return back()->with('success', "Contraseña restablecida a: {$nuevaPassword}");
    }
}