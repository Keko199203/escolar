<?php
// src/Shared/Presentation/Views/login.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - ERP Escolar 55</title>
    <!-- BOOTSTRAP 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    
    <div class="card shadow-sm border-0" style="width: 100%; max-width: 400px;">
        <div class="card-body p-5 text-center">
            
            <h2 class="text-primary fw-bold mb-0">ERP 55</h2>
            <p class="text-muted small mb-4 fw-semibold">SISTEMA INTEGRAL ESCOLAR</p>

            <!-- Mensaje de Error -->
            <div class="alert alert-danger py-2" style="<?php echo isset($_GET['error']) ? 'display:block;' : 'display:none;'; ?>">
                Usuario o contraseña incorrectos.
            </div>

            <!-- Formulario -->
            <form action="/Escolar/public/index.php?ruta=procesar_login" method="POST" class="text-start">
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary small mb-1">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" placeholder="ejemplo@escuela55.edu.ar" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary small mb-1">Contraseña</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Ingresar al Sistema</button>
            </form>

        </div>
    </div>

</body>
</html>
