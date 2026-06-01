<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital - Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Share Tech Mono', monospace; background: #050515; color: #00ffff; min-height: 100vh; }
        .navbar-custom { background: rgba(5, 5, 20, 0.9); border-bottom: 3px solid #ff00ff; box-shadow: 0 0 15px rgba(255, 0, 255, 0.4); }
        .navbar-brand { font-family: 'Press Start 2P', cursive; font-size: 11px; color: #ffff00 !important; text-shadow: 2px 2px #ff00ff; }
        .game-panel { background: rgba(0, 0, 0, 0.85); border: 4px solid #ffffff; }
        .game-card { background: #000000; border: 3px solid #555555; border-radius: 0; transition: all 0.2s; }
        .game-card:hover { transform: scale(1.02); border-color: #00ffff; box-shadow: 0 0 20px rgba(0, 255, 255, 0.5); }
        .btn-deltarune { background: #000000; border: 2px solid #ff00ff; color: #ff00ff; font-family: 'Press Start 2P', cursive; font-size: 9px; border-radius: 0; }
        .btn-deltarune:hover { background: #ff00ff; color: #000000; }
        .badge-rol { font-family: 'Press Start 2P', cursive; font-size: 8px; padding: 5px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand" href="#">📚 BIBLIOTECA DIGITAL [G3]</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-3">
                    <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('libros.index') }}">[ CATÁLOGO ]</a></li>
                    @if(session('user_rol') === 'admin')
                        <li class="nav-item"><a class="nav-link text-warning fw-bold" href="{{ route('generos.index') }}">[ MANTENIMIENTO T. PRINCIPAL ]</a></li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link text-info fw-bold" href="{{ route('carrito.index') }}">
                                [ MI CARRITO ({{ count(session('carrito', [])) }}) ]
                            </a>
                        </li>
                    @endif
                    <li class="nav-item"><a class="nav-link text-secondary" href="{{ route('perfil.index') }}">[ MI PERFIL ]</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="badge {{ session('user_rol') === 'admin' ? 'bg-danger' : 'bg-primary' }} badge-rol me-3">{{ strtoupper(session('user_rol')) }}</span>
                    <span class="text-white me-3">{{ session('user_name') }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-0 font-monospace">SALIR</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        @if(session('success'))
            <div class="alert alert-success rounded-0 bg-transparent text-success border-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="game-panel p-4 text-center mb-5">
            <h1 class="fw-bold text-white mb-1" style="font-family: 'VT323', monospace; font-size: 45px;">SISTEMA GENERAL DE CONTROL</h1>
            <p class="fs-5 text-info">◆ Conectado en modo corporativo. Identificación: {{ session('user_email') }}</p>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($libros as $libro)
                <div class="col">
                    <div class="card h-100 game-card text-white p-3">
                        @if($libro->portada)
                            <img src="{{ $libro->portada }}" class="card-img-top" style="height: 220px; object-fit: cover;">
                        @else
                            <div class="bg-dark text-center py-5 text-muted mb-2 border border-secondary" style="height: 220px;">[ IMAGEN NO DISPONIBLE ]</div>
                        @endif
                        <div class="card-body d-flex flex-column px-0 pb-0">
                            <h5 class="fw-bold text-info">◆ {{ $libro->titulo }}</h5>
                            <p class="small text-muted mb-3">Género: {{ $generos[$libro->genero_id]->nombre ?? 'General' }} <br>Autor: {{ $libro->autor }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center border-top border-dark pt-2">
                                <span class="text-success fw-bold fs-4" style="font-family: 'VT323', monospace;">S/. {{ number_format($libro->precio,2) }}</span>
                                <a href="{{ route('libros.show', $libro->id) }}" class="btn btn-deltarune px-2 py-1">⭐ DETALLES</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>