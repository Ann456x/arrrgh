<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $libro->titulo }} - Ficha Técnica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Share Tech Mono', monospace;
            background: linear-gradient(135deg, #0f0c1b 0%, #050515 50%, #1a0b2e 100%),
                        url('https://www.transparenttextures.com/patterns/60-lines.png');
            background-size: cover;
            color: #00ffff;
            min-height: 100vh;
        }
        .wall-bg {
            background-color: #5c94e1;
            background-image: 
                linear-gradient(rgba(255,255,255,0.15) 2px, transparent 2px),
                linear-gradient(90deg, rgba(255,255,255,0.15) 2px, transparent 2px);
            background-size: 60px 30px;
            border: 4px solid #ffffff;
            box-shadow: 0 0 25px rgba(92, 148, 225, 0.6);
        }
        .stats-box {
            background: #000000;
            border: 3px solid #ff00ff;
        }
        .btn-back {
            background: #000000;
            border: 2px solid #ffffff;
            color: #ffffff;
            font-family: 'Press Start 2P', cursive;
            font-size: 10px;
            border-radius: 0;
        }
        .btn-back:hover {
            background: #ffffff;
            color: #000000;
        }
        .pixel-title {
            font-family: 'Press Start 2P', cursive;
            font-size: 20px;
            color: #ffff00;
            text-shadow: 2px 2px #ff00ff;
        }
        .price-value {
            font-family: 'VT323', monospace;
            font-size: 42px;
            color: #00ff00;
        }
        .btn-retro-success {
            background: #000000;
            border: 2px solid #00ff00;
            color: #00ff00;
            font-family: 'Press Start 2P', cursive;
            font-size: 11px;
            border-radius: 0;
            transition: all 0.2s;
        }
        .btn-retro-success:hover {
            background: #00ff00;
            color: #000000;
            box-shadow: 0 0 15px #00ff00;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="mb-4">
            <a href="{{ route('libros.index') }}" class="btn btn-back">⬅ RETURN</a>
        </div>

        <div class="wall-bg p-4 p-md-5">
            <div class="stats-box p-4 p-md-5 text-white">
                <div class="row g-0 align-items-center">
                    <div class="col-md-4 text-center">
                        @if($libro->portada)
                            <img src="{{ $libro->portada }}" class="img-fluid border border-3 border-secondary" alt="Portada" style="max-height: 380px; object-fit: cover;">
                        @else
                            <div class="bg-dark text-muted d-flex align-items-center justify-content-center border border-3 border-secondary font-monospace" style="height: 350px; width: 100%;">
                                [ PLACEHOLDER: SIN IMAGEN ]
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-md-8 ps-md-5 mt-4 mt-md-0">
                        <span class="badge bg-transparent border border-info text-info rounded-0 mb-2">[ GÉNERO T. PRINCIPAL: {{ $genero_nombre }} ]</span>
                        
                        <h1 class="pixel-title mb-3">◆ {{ $libro->titulo }}</h1>
                        <p class="fs-4 text-info font-monospace">AUTOR: <span class="text-white">{{ $libro->autor }}</span></p>
                        <hr class="border-secondary">
                        
                        <div class="row my-4 fs-5 text-info font-monospace">
                            <div class="col-6">◆ AÑO PUBLICACIÓN: <span class="text-white">{{ $libro->anio }}</span></div>
                            <div class="col-6">◆ CÓDIGO REGISTRO: <span class="text-white">#00{{ $libro->id }}</span></div>
                        </div>
                        
                        <div class="mb-4 bg-dark p-3 border border-secondary">
                            <h6 class="fw-bold text-warning mb-2">PROPIEDADES DE LA RELACIÓN:</h6>
                            <p class="text-light opacity-75 m-0 fst-italic">"{{ $genero_desc }}"</p>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between mt-5 pt-3 border-top border-dark">
                            <div>
                                <span class="text-muted small d-block">COSTO DE RESERVA</span>
                                <h2 class="price-value m-0">S/. {{ number_format($libro->precio, 2) }}</h2>
                            </div>
                            
                            @if(session('user_rol') !== 'admin')
                                <form action="{{ route('carrito.add', $libro->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-retro-success px-4 py-3 fw-bold">🛒 AGREGAR AL CARRITO</button>
                                </form>
                            @else
                                <div class="text-center p-2 border border-warning">
                                    <span class="text-warning small d-block font-monospace fw-bold">[ MODO ADMINISTRADOR ]</span>
                                    <span class="text-muted small font-monospace" style="font-size: 11px;">(Carrito Deshabilitado)</span>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>