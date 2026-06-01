<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito - Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=VT323&family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Share Tech Mono', monospace; background: #050515; color: #00ffff; }
        .table-pixel { background: #000 !important; color: #fff !important; border: 2px solid #555; }
        .table-pixel th, .table-pixel td { background: #000 !important; color: #fff !important; border-color: #333 !important; }
        .btn-retro { border-radius: 0; font-weight: bold; }
        .btn-checkout {
            background: #000000;
            border: 2px solid #00ff00;
            color: #00ff00;
            font-family: 'Press Start 2P', cursive;
            font-size: 10px;
            border-radius: 0;
            transition: all 0.2s;
        }
        .btn-checkout:hover {
            background: #00ff00;
            color: #000000;
            box-shadow: 0 0 15px #00ff00;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">🛒 PANEL DE COMPRAS (CARRITO)</h2>
            <a href="{{ route('libros.index') }}" class="btn btn-outline-light btn-retro">⬅ VOLVER AL CATÁLOGO</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-0 bg-transparent text-success border-success mb-3">{{ session('success') }}</div>
        @endif

        @if(count($carrito) > 0)
            <table class="table table-pixel align-middle">
                <thead>
                    <tr>
                        <th>MINIATURA</th>
                        <th>ITEM</th>
                        <th>PRECIO UNITARIO</th>
                        <th>CANTIDAD</th>
                        <th>SUBTOTAL</th>
                        <th>ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carrito as $item)
                        <tr>
                            <td>
                                @if($item->portada)
                                    <img src="{{ $item->portada }}" style="width: 50px; height: 60px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">[ SIN IMAGEN ]</span>
                                @endif
                            </td>
                            <td class="fw-bold text-info">◆ {{ $item->titulo }}</td>
                            <td>S/. {{ number_format($item->precio, 2) }}</td>
                            <td class="text-warning font-monospace fw-bold">{{ $item->cantidad }}</td>
                            <td class="text-success fw-bold">S/. {{ number_format($item->subtotal, 2) }}</td>
                            <td>
                                <form action="{{ route('carrito.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm btn-retro">ELIMINAR</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 mt-4 bg-black border border-secondary">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="m-0 text-white">TOTAL GENERAL: <span class="text-success" style="font-family: 'VT323', monospace; font-size: 38px;">S/. {{ number_format($totalGeneral, 2) }}</span></h3>
                    
                    <form action="{{ route('carrito.clear') }}" method="POST" onsubmit="return confirm('¿Seguro que deseas vaciar el carrito completo?');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-retro btn-sm">🗑️ VACIAR CARRITO</button>
                    </form>
                </div>
                
                <div class="text-end">
                    <form action="{{ route('carrito.procesar') }}" method="POST" onsubmit="return confirm('◆ ¿Confirmar la adquisición de estos textos digitales?');">
                        @csrf
                        <button type="submit" class="btn btn-checkout px-4 py-3 w-100 w-md-auto">◆ PROCESAR ORDEN DE COMPRA</button>
                    </form>
                </div>
            </div>
        @else
            <div class="p-5 text-center bg-black border border-secondary text-muted">
                <h4>EL CARRITO SE ENCUENTRA VACÍO</h4>
                <p class="m-0">Explora el catálogo y añade textos a tu inventario.</p>
            </div>
        @endif
    </div>
</body>
</html>