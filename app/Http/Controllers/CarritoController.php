<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    /**
     * Valida de manera estricta que solo el usuario registrado use el carrito.
     * Si es Administrador, interrumpe la petición con un error 403 (RF-30).
     */
    private function checkUsuario() {
        if (!session('logged_in')) {
            abort(redirect('/login'));
        }
        if (session('user_rol') === 'admin') {
            abort(403, "◆ ACCESO DENEGADO: El administrador no tiene permitido usar ni simular el carrito de compras.");
        }
    }

    /**
     * Muestra la pantalla dedicada con todos los ítems agregados (RF-40).
     */
    public function index() {
        $this->checkUsuario();
        
        $carrito = session('carrito', []);
        $totalGeneral = 0;
        
        // RF-41: Calcula la sumatoria total de los subtotales de la orden
        foreach($carrito as $item) { 
            $totalGeneral += $item->subtotal; 
        } 
        
        return view('carrito', compact('carrito', 'totalGeneral'));
    }

    /**
     * Añade un libro de la tabla secundaria al carrito de compras (RF-38).
     */
    public function add(Request $request, $id) {
        $this->checkUsuario();
        
        $libros = session('tabla_secundaria', []);
        if(!isset($libros[$id])) {
            abort(404);
        }

        $libro = $libros[$id];
        $carrito = session('carrito', []);

        // RF-39: Si el registro ya existe, incrementa su cantidad y actualiza el subtotal
        if (isset($carrito[$id])) {
            $carrito[$id]->cantidad += 1;
            $carrito[$id]->subtotal = $carrito[$id]->cantidad * $carrito[$id]->precio;
        } else {
            // Estructura requerida en la vista (RF-40)
            $carrito[$id] = (object)[
                'id' => $libro->id,
                'titulo' => $libro->titulo,
                'precio' => $libro->precio,
                'portada' => $libro->portada,
                'cantidad' => 1,
                'subtotal' => $libro->precio
            ];
        }

        session(['carrito' => $carrito]);
        return redirect()->route('carrito.index')->with('success', '◆ Ítem añadido correctamente a tu carrito de compras.');
    }

    /**
     * Elimina un artículo específico basándose en su ID de registro (RF-42).
     */
    public function remove($id) {
        $this->checkUsuario();
        
        $carrito = session('carrito', []);
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
        }
        
        session(['carrito' => $carrito]);
        return redirect()->route('carrito.index')->with('success', '◆ El libro seleccionado ha sido removido del carrito.');
    }

    /**
     * Vacía de forma completa la variable de sesión destinada al carrito (RF-43).
     */
    public function clear() {
        $this->checkUsuario();
        
        session()->forget('carrito');
        return redirect()->route('carrito.index')->with('success', '◆ El carrito ha sido vaciado por completo.');
    }

    /**
     * Procesa y finaliza la simulación de compra limpiando la sesión.
     * Devuelve confirmación legible sin tecnicismos (RF-14 / RF-50).
     */
    public function procesar() {
        $this->checkUsuario();
        
        // Limpiamos el carrito simulando que los libros ya fueron adquiridos
        session()->forget('carrito'); 
        
        // Redirige al catálogo con el mensaje de éxito para el usuario (RF-14)
        return redirect()->route('libros.index')->with('success', '◆ ¡COMPRA PROCESADA CORRECTAMENTE! Los textos han sido añadidos a tu inventario digital.');
    }
}