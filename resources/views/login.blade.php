<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital [G3] - Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Share Tech Mono', monospace; background: #050515; color: #00ffff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { background: #000000; border: 4px solid #ffffff; padding: 30px; box-shadow: 0 0 20px rgba(255, 0, 255, 0.4); max-width: 450px; width: 100%; }
        .pixel-title { font-family: 'Press Start 2P', cursive; font-size: 14px; color: #ffff00; text-shadow: 2px 2px #ff00ff; text-align: center; }
        .form-control, .form-select { background: #111; border: 2px solid #555; color: #fff; border-radius: 0; }
        .form-control:focus, .form-select:focus { background: #111; border-color: #00ffff; color: #fff; box-shadow: 0 0 10px #00ffff; }
        .btn-deltarune { background: #000000; border: 2px solid #ff00ff; color: #ff00ff; font-family: 'Press Start 2P', cursive; font-size: 11px; border-radius: 0; width: 100%; padding: 12px; }
        .btn-deltarune:hover { background: #ff00ff; color: #000000; box-shadow: 0 0 15px #ff00ff; }
        .nav-tabs { border-bottom: 2px solid #555; }
        .nav-link { color: #555 !important; font-family: 'Press Start 2P', cursive; font-size: 10px; border: none !important; }
        .nav-link.active { background: transparent !important; color: #00ffff !important; border-bottom: 3px solid #00ffff !important; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 class="pixel-title mb-4">◆ PORTAL DEL GRUPO 3</h2>

        <ul class="nav nav-tabs justify-content-center mb-4" id="authTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-panel" type="button" role="tab">INGRESAR</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-panel" type="button" role="tab">REGISTRARSE</button>
            </li>
        </ul>

        <div class="tab-content" id="authTabsContent">
            <div class="tab-pane fade show active" id="login-panel" role="tabpanel">
                @if ($errors->has('login_error'))
                    <div class="alert alert-danger rounded-0 bg-transparent text-danger border-danger small mb-3">{{ $errors->first('login_error') }}</div>
                @endif
                <form action="{{ url('/login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-white">CORREO ELECTRÓNICO:</label>
                        <input type="email" name="email" class="form-control" value="anibal@tecsup.edu.pe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">CONTRASEÑA:</label>
                        <input type="password" name="password" class="form-control" value="123456" required>
                    </div>
                    <button type="submit" class="btn-deltarune">◆ INICIAR SESIÓN</button>
                </form>
            </div>

            <div class="tab-pane fade" id="register-panel" role="tabpanel">
                <form action="{{ url('/register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-white">NOMBRE COMPLETO:</label>
                        <input type="text" name="name" class="form-control" placeholder="Ej. Juan Perez" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">CORREO ELECTRÓNICO:</label>
                        <input type="email" name="email" class="form-control" placeholder="usuario@tecsup.edu.pe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">CONTRASEÑA:</label>
                        <input type="password" name="password" class="form-control" placeholder="Mínimo 4 caracteres" required>
                    </div>
                    <button type="submit" class="btn-deltarune" style="border-color: #00ff00; color: #00ff00;">◆ REGISTRAR CUENTA</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>