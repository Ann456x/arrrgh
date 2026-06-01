<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LibroController extends Controller
{
    private function initLibros() {
        if (!session()->has('tabla_secundaria')) {
            // RF-06: Al menos 5 registros en la tabla secundaria con imágenes/placeholders
            session(['tabla_secundaria' => [
                1 => (object)['id' => 1, 'titulo' => 'El Señor de los Anillos', 'autor' => 'J.R.R. Tolkien', 'anio' => 1954, 'precio' => 89.90, 'portada' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=400', 'genero_id' => 1],
                2 => (object)['id' => 2, 'titulo' => 'Harry Potter y la Piedra Filosofal', 'autor' => 'J.K. Rowling', 'anio' => 1997, 'precio' => 65.00, 'portada' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=400', 'genero_id' => 1],
                3 => (object)['id' => 3, 'titulo' => 'El Resplandor', 'autor' => 'Stephen King', 'anio' => 1977, 'precio' => 75.00, 'portada' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400', 'genero_id' => 2],
                4 => (object)['id' => 4, 'titulo' => 'It (Eso)', 'autor' => 'Stephen King', 'anio' => 1986, 'precio' => 82.00, 'portada' => '', 'genero_id' => 2], // Sin imagen (Placeholder RF-22)
                5 => (object)['id' => 5, 'titulo' => 'Dune', 'autor' => 'Frank Herbert', 'anio' => 1965, 'precio' => 95.00, 'portada' => '', 'genero_id' => 3]
            ]]);
        }
    }

    public function index() {
        if (!session('logged_in')) return redirect('/login');
        $this->initLibros();
        
        $libros = session('tabla_secundaria');
        $generos = session('tabla_principal', [
            1 => (object)['nombre' => 'Fantasía Épica'],
            2 => (object)['nombre' => 'Horror Psicológico'],
            3 => (object)['nombre' => 'Ciencia Ficción']
        ]);

        return view('libros', compact('libros', 'generos'));
    }

    public function show($id) {
        if (!session('logged_in')) return redirect('/login');
        $this->initLibros();
        $libros = session('tabla_secundaria');
        $libro = $libros[$id] ?? abort(404);
        
        $generos = session('tabla_principal', []);
        $genero_nombre = $generos[$libro->genero_id]->nombre ?? 'General';
        $genero_desc = $generos[$libro->genero_id]->descripcion ?? 'Sin descripción';

        return view('detalle', compact('libro', 'genero_nombre', 'genero_desc'));
    }

    // --- ACCIONES EXCLUSIVAS ADMIN (RF-29) ---
    public function create() {
        if (session('user_rol') !== 'admin') abort(403, "◆ ACCESO DENEGADO.");
        $generos = session('tabla_principal', []);
        return view('admin.libros_form', compact('generos'));
    }

    public function store(Request $request) {
        if (session('user_rol') !== 'admin') abort(403);
        $request->validate([
            'titulo' => 'required', 'autor' => 'required', 'anio' => 'required|numeric',
            'precio' => 'required|numeric', 'genero_id' => 'required',
            'portada_file' => 'nullable|mimes:jpg,jpeg,png,gif' // RF-21: Validación de formato de imagen
        ]);

        $this->initLibros();
        $libros = session('tabla_secundaria');
        $nuevoId = max(array_keys($libros)) + 1;

        // Simulación de subida de archivo (guarda una URL de placeholder o el nombre simulado)
        $portadaPath = $request->hasFile('portada_file') ? 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=400' : '';

        $libros[$nuevoId] = (object)[
            'id' => $nuevoId, 'titulo' => $request->titulo, 'autor' => $request->autor,
            'anio' => $request->anio, 'precio' => $request->precio,
            'portada' => $portadaPath, 'genero_id' => $request->genero_id
        ];

        session(['tabla_secundaria' => $libros]);
        return redirect()->route('libros.index')->with('success', '◆ Registro en tabla secundaria creado.');
    }

    public function edit($id) {
        if (session('user_rol') !== 'admin') abort(403);
        $libros = session('tabla_secundaria');
        $libro = $libros[$id] ?? abort(404);
        $generos = session('tabla_principal', []);
        return view('admin.libros_form', compact('libro', 'generos'));
    }

    public function update(Request $request, $id) {
        if (session('user_rol') !== 'admin') abort(403);
        $libros = session('tabla_secundaria');
        if(isset($libros[$id])) {
            $libros[$id]->titulo = $request->titulo;
            $libros[$id]->autor = $request->autor;
            $libros[$id]->anio = $request->anio;
            $libros[$id]->precio = $request->precio;
            $libros[$id]->genero_id = $request->genero_id;
            session(['tabla_secundaria' => $libros]);
        }
        return redirect()->route('libros.index')->with('success', '◆ Libro actualizado.');
    }

    public function destroy($id) {
        if (session('user_rol') !== 'admin') abort(403);
        $libros = session('tabla_secundaria');
        unset($libros[$id]);
        session(['tabla_secundaria' => $libros]);
        return redirect()->route('libros.index')->with('success', '◆ Libro eliminado.');
    }
}