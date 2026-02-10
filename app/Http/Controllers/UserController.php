<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Listar usuarios
     */
    public function index()
    {
        // Solo admins pueden gestionar usuarios
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $usuarios = User::orderBy('name')->get();
        return view('declaracion.admin-usuarios', compact('usuarios'));
    }

    /**
     * Crear usuario
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'rol' => 'required|in:admin,delegado',
            'distrito' => 'nullable|string|max:255',
        ], [
            'email.unique' => 'Este correo ya está registrado.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'distrito' => $request->rol === 'delegado' ? $request->distrito : null,
        ]);

        return back()->with('success', 'Usuario creado correctamente.');
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $usuario = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'rol' => 'required|in:admin,delegado',
            'distrito' => 'nullable|string|max:255',
        ];

        // Password es opcional al editar
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'rol' => $request->rol,
            'distrito' => $request->rol === 'delegado' ? $request->distrito : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Eliminar usuario
     */
    public function destroy($id)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $usuario = User::findOrFail($id);

        // No permitir eliminarse a sí mismo
        if ($usuario->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $usuario->delete();

        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}
