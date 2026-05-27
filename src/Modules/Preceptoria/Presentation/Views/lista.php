<?php
// src/Modules/Preceptoria/Presentation/Views/lista.php
setlocale(LC_TIME, 'es_ES.UTF-8', 'esp');
$fecha_actual = strtoupper(strftime("%d DE %b, %Y"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Asistencia - ERP Escolar 55</title>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0 text-dark fw-bold">Panel de Asistencia</h4>
                    <a href="?ruta=formulario" class="btn btn-primary fw-bold"><i class="bi bi-plus-circle me-1"></i> Registrar Nueva</a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">Estudiante</th>
                                        <th class="py-3">Fecha</th>
                                        <th class="py-3">Estado</th>
                                        <th class="py-3">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if (!empty($asistencias)) {
                                        foreach ($asistencias as $fila) { 
                                            // Lógica de colores de Bootstrap
                                            $clase_estado = 'bg-warning';
                                            if ($fila['estado'] === 'presente') $clase_estado = 'bg-success';
                                            if ($fila['estado'] === 'ausente') $clase_estado = 'bg-danger';
                                    ?>
                                            <tr>
                                                <td class="ps-4 py-3">
                                                    <div class="fw-bold text-dark"><?php echo strtoupper($fila['apellido']) . ", " . $fila['nombre']; ?></div>
                                                    <div class="small text-muted"><?php echo $fila['curso'] . " " . $fila['division']; ?></div>
                                                </td>
                                                <td class="py-3 text-secondary"><?php echo date('d/m/Y', strtotime($fila['fecha'])); ?></td>
                                                <td class="py-3">
                                                    <span class="badge rounded-pill <?php echo $clase_estado; ?> px-3 py-2">
                                                        <?php echo strtoupper($fila['estado']); ?>
                                                    </span>
                                                </td>
                                                
                                                <td class="py-3">
                                                    <?php if ($fila['estado'] === 'ausente' || $fila['estado'] === 'llegada tarde'): ?>
                                                        <?php
                                                        $texto_msj = "Estimada familia:\n\nNos comunicamos de la Escuela 55 para informar que el estudiante *" . trim($fila['nombre']) . " " . trim($fila['apellido']) . "* registra una condición de *" . strtoupper($fila['estado']) . "* el día " . date('d/m/Y', strtotime($fila['fecha'])) . ".\n\nPor favor, enviar la justificación correspondiente a la brevedad.\n\nSaludos,\nPreceptoría.";
                                                        $url_whatsapp = "https://wa.me/" . $fila['telefono_tutor'] . "?text=" . urlencode($texto_msj);
                                                        ?>
                                                        <a href="<?php echo $url_whatsapp; ?>" target="_blank" class="btn btn-success btn-sm fw-bold">
                                                            <i class="bi bi-whatsapp me-1"></i> Notificar
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                    <?php 
                                        } 
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center py-5 text-muted'>No hay registros de asistencia aún.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>