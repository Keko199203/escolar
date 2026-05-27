<?php
// src/Modules/Preceptoria/Presentation/Views/formulario.php
setlocale(LC_TIME, 'es_ES.UTF-8', 'esp');
$fecha_actual = strtoupper(strftime("%d DE %b, %Y"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Asistencia - ERP Escolar 55</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style> .nav-link:hover { background-color: #f8f9fa; color: #0d6efd !important; } </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row flex-nowrap">
        
        <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-white shadow-sm border-end" style="min-height: 100vh;">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white min-vh-100">
                <div class="w-100 text-center mb-4 pb-3 border-bottom">
                    <h4 class="text-primary fw-bold mb-0">ERP 55</h4>
                    <span class="text-muted" style="font-size: 0.75rem; font-weight: bold;">SISTEMA ESCOLAR</span>
                </div>
                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100">
                    <li class="nav-item w-100 mb-1">
                        <a href="?ruta=dashboard" class="nav-link text-secondary fw-semibold"><i class="bi bi-house-door me-2"></i> Inicio</a>
                    </li>
                    <li class="nav-item w-100 mb-1">
                        <a href="?ruta=listar_asistencias" class="nav-link active fw-semibold"><i class="bi bi-calendar-check me-2"></i> Preceptoría</a>
                    </li>
                    <li class="nav-item w-100 mb-1">
                        <a href="#" class="nav-link text-secondary fw-semibold"><i class="bi bi-people me-2"></i> Módulo EOE</a>
                    </li>
                    <li class="nav-item w-100 mb-1">
                        <a href="#" class="nav-link text-secondary fw-semibold"><i class="bi bi-folder2-open me-2"></i> Secretaría</a>
                    </li>
                    <li class="nav-item w-100 mb-1">
                        <a href="#" class="nav-link text-secondary fw-semibold"><i class="bi bi-book me-2"></i> Biblioteca</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col py-3">
            <div class="d-flex justify-content-between align-items-center p-3 mb-4 bg-white shadow-sm rounded border">
                <span class="text-muted fw-bold small"><?php echo $fecha_actual; ?></span>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold text-dark"><i class="bi bi-person-circle text-primary me-1"></i> <?php echo $_SESSION['nombre']; ?></span>
                    <a href="?ruta=logout" class="btn btn-outline-danger btn-sm fw-bold"><i class="bi bi-box-arrow-right"></i> Salir</a>
                </div>
            </div>

            <div class="px-3">
                <a href="?ruta=listar_asistencias" class="text-decoration-none text-muted fw-semibold mb-3 d-inline-block"><i class="bi bi-arrow-left me-1"></i> Volver al listado</a>
                
                <div class="card border-0 shadow-sm" style="max-width: 600px;">
                    <div class="card-body p-4">
                        <h4 class="card-title fw-bold text-dark mb-4">Cargar Asistencia Diaria</h4>
                        
                        <form action="/Escolar/public/index.php?ruta=guardar_asistencia" method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Seleccionar Estudiante:</label>
                                <select class="form-select border-secondary-subtle" name="estudiante_id" required>
                                    <option value="">-- Buscar en la lista --</option>
                                    <?php 
                                    if (!empty($estudiantes)) {
                                        foreach ($estudiantes as $alumno) {
                                            echo "<option value='" . $alumno['id'] . "'>";
                                            echo strtoupper($alumno['apellido']) . ", " . $alumno['nombre'] . " (" . $alumno['curso'] . " " . $alumno['division'] . ")";
                                            echo "</option>";
                                        }
                                    } else {
                                        echo "<option value=''>No hay estudiantes registrados</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Fecha de la carga:</label>
                                <input type="date" class="form-control border-secondary-subtle" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Estado de Asistencia:</label>
                                <select class="form-select border-secondary-subtle" name="estado" required>
                                    <option value="">-- Seleccionar estado --</option>
                                    <option value="presente">Presente</option>
                                    <option value="ausente">Ausente</option>
                                    <option value="llegada tarde">Llegada Tarde</option>
                                    <option value="retiro anticipado">Retiro Anticipado</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="bi bi-cloud-arrow-up me-2"></i> Guardar Registro</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>