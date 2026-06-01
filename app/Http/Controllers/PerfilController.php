<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index() {
        if (!session('logged_in')) return redirect('/login');
        return view('perfil');
    }

    public function updateName(Request $request) {
        if (!session('logged_in')) return redirect('/login');
        
        // RF-33: El nombre es obligatorio y no puede quedar vacío
        $request->validate(['name' => 'required|string|max:50']);

        session(['user_name' => $request->name]);
        return back()->with('success_name', '◆ Tu nombre ha sido actualizado correctamente.');
    }

    public function updatePassword(Request $request) {
        if (!session('logged_in')) return redirect('/login');

        // RF-35 y RF-37: Validaciones del formulario y longitud mínima de 8 caracteres
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8|confirmed' 
        ]);

        // RF-36: Verificar que la contraseña actual sea la correcta
        if ($request->old_password !== session('user_password')) {
            return back()->withErrors(['password_error' => '◆ La contraseña actual introducida es incorrecta.']);
        }

        session(['user_password' => $request->new_password]);
        return back()->with('success_pass', '◆ Tu contraseña se ha modificado exitosamente.');
    }
}