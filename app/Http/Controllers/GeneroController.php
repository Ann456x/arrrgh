<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneroController extends Controller
{
    private function checkAdmin() {
        if (!session('logged_in')) abort(redirect('/login'));
        if (session('user_rol') !== 'admin') {
            abort(403, "◆ ACCESO DENEGADO: No tienes permisos de Administrador para gestionar la tabla principal.");
        }
    }

    private function getGeneros() {
        // RF-06: Inicializa al menos 3 registros en la tabla principal
        if (!session()->has('tabla_principal')) {
            session(['tabla_principal' => [
                1 => (object)['id' => 1, 'nombre' => 'Fantasía Épica', 'descripcion' => 'Mundos imaginarios y magia.'],
                2 => (object)['id' => 2, 'nombre' => 'Horror Psicológico', 'descripcion' => 'Suspenso y tensiones mentales.'],
                3 => (object)['id' => 3, 'nombre' => 'Ciencia Ficción', 'descripcion' => 'Futuros alternativos y tecnología.']
            ]]);
        }
        return session('tabla_principal');
    }

    public function index() {
        $this->checkAdmin();
        $generos = $this->getGeneros();
        return view('admin.generos', compact('generos'));
    }

    public function create() {
        $this->checkAdmin();
        return view('admin.generos_form');
    }

    public function store(Request $request) {
        $this->checkAdmin();
        // RF-10 y RF-11: Validaciones de campos obligatorios
        $request->validate(['nombre' => 'required|max:40', 'descripcion' => 'required|max:200']);

        $generos = $this->getGeneros();
        $nuevoId = count($generos) > 0 ? max(array_keys($generos)) + 1 : 1;

        $generos[$nuevoId] = (object)[
            'id' => $nuevoId,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion
        ];

        session(['tabla_principal' => $generos]);
        return redirect()->route('generos.index')->with('success', '◆ Registro creado exitosamente en la tabla principal.');
    }

    public function edit($id) {
        $this->checkAdmin();
        $generos = $this->getGeneros();
        $genero = $generos[$id] ?? abort(404);
        return view('admin.generos_form', compact('genero'));
    }

    public function update(Request $request, $id) {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|max:40', 'descripcion' => 'required|max:200']);

        $generos = $this->getGeneros();
        if(isset($generos[$id])) {
            $generos[$id]->nombre = $request->nombre;
            $generos[$id]->descripcion = $request->descripcion;
            session(['tabla_principal' => $generos]);
        }

        return redirect()->route('generos.index')->with('success', '◆ Registro actualizado exitosamente.');
    }

    public function destroy($id) {
        $this->checkAdmin();
        $generos = $this->getGeneros();
        unset($generos[$id]);
        session(['tabla_principal' => $generos]);
        return redirect()->route('generos.index')->with('success', '◆ Registro eliminado de la tabla principal.');
    }
}