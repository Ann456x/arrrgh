<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('logged_in')) return redirect('/libros');
        return view('login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // RF-05: Administrador preconfigurado y usuario inicial
        $usuariosBase = [
            'anibal@tecsup.edu.pe' => ['name' => 'Anibal', 'password' => '123456', 'rol' => 'admin'],
            'victor@tecsup.edu.pe' => ['name' => 'Victor', 'password' => '123456', 'rol' => 'usuario']
        ];

        $usuariosRegistrados = session('usuarios_dinamicos', []);
        $todosLosUsuarios = array_merge($usuariosBase, $usuariosRegistrados);

        // RF-26 & RF-27: Validación estricta y mensaje genérico sin revelar cuál falló
        if (isset($todosLosUsuarios[$email]) && $todosLosUsuarios[$email]['password'] === $password) {
            session([
                'user_name' => $todosLosUsuarios[$email]['name'],
                'user_email' => $email,
                'user_rol' => $todosLosUsuarios[$email]['rol'],
                'user_password' => $todosLosUsuarios[$email]['password'],
                'logged_in' => true
            ]);
            return redirect('/libros');
        }

        return back()->withErrors(['login_error' => '◆ El correo electrónico o la contraseña son incorrectos.'])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email',
            'password' => 'required|string|min:4'
        ]);

        $email = $request->input('email');
        $usuariosRegistrados = session('usuarios_dinamicos', []);

        if ($email === 'anibal@tecsup.edu.pe' || $email === 'victor@tecsup.edu.pe' || isset($usuariosRegistrados[$email])) {
            return back()->withErrors(['register_error' => '◆ Este correo ya está registrado.'])->withInput();
        }

        // RF-03: Rol por defecto 'usuario'
        $usuariosRegistrados[$email] = [
            'name' => $request->input('name'),
            'password' => $request->input('password'),
            'rol' => 'usuario'
        ];

        session(['usuarios_dinamicos' => $usuariosRegistrados]);
        session(['user_name' => $request->input('name'), 'user_email' => $email, 'user_rol' => 'usuario', 'user_password' => $request->input('password'), 'logged_in' => true]);

        return redirect('/libros');
    }

    public function logout()
    {
        session()->forget(['user_name', 'user_email', 'user_rol', 'user_password', 'logged_in', 'carrito']);
        return redirect('/login');
    }
}