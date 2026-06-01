<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Share Tech Mono', monospace; background: #050515; color: #00ffff; }
        .panel-perfil { background: #000; border: 3px solid #ff00ff; padding: 25px; box-shadow: 0 0 15px rgba(255,0,255,0.3); }
        .form-control { background: #111; border: 2px solid #555; color: #fff; border-radius: 0; }
        .btn-retro { border-radius: 0; font-weight: bold; width: 100%; }
    </style>
</head>
<body>
    <div class="container py-5" style="max-width: 600px;">
        <div class="mb-4">
            <a href="{{ route('libros.index') }}" class="btn btn-outline-light rounded-0" style="width: auto;">⬅ VOLVER AL CATÁLOGO</a>
        </div>

        <h2 class="text-center text-white mb-4">⚙️ CONFIGURACIÓN DE MI PERFIL</h2>

        <div class="panel-perfil mb-4" style="border-color: #00ffff; box-shadow: 0 0 15px rgba(0,255,255,0.2);">
            <h5 class="text-info mb-3">◆ ACTUALIZAR DATOS BÁSICOS</h5>
            @if(session('success_name'))
                <div class="alert alert-success rounded-0 bg-transparent text-success border-success small py-2">{{ session('success_name') }}</div>
            @endif
            <form action="{{ route('perfil.updateName') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-white text-sm">NOMBRE COMPLETO ACTUAL:</label>
                    <input type="text" name="name" class="form-control" value="{{ session('user_name') }}" required>
                </div>
                <button type="submit" class="btn btn-outline-info btn-retro">GUARDAR NUEVO NOMBRE</button>
            </form>
        </div>

        <div class="panel-perfil">
            <h5 class="text-danger mb-3">◆ MODIFICAR CLAVE DE INGRESO</h5>
            @if(session('success_pass'))
                <div class="alert alert-success rounded-0 bg-transparent text-success border-success small py-2">{{ session('success_pass') }}</div>
            @endif
            @if ($errors->has('password_error'))
                <div class="alert alert-danger rounded-0 bg-transparent text-danger border-danger small py-2">{{ $errors->first('password_error') }}</div>
            @endif
            <form action="{{ route('perfil.updatePassword') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-white">CONTRASEÑA ACTUAL:</label>
                    <input type="password" name="old_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">NUEVA CONTRASEÑA (MÍNIMO 8 CARACTERES):</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-white">CONFIRMAR NUEVA CONTRASEÑA:</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-outline-danger btn-retro">EJECUTAR CAMBIO DE CLAVE</button>
            </form>
        </div>
    </div>
</body>
</html>