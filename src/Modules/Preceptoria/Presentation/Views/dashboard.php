<?php
// src/Modules/Preceptoria/Presentation/Views/dashboard.php

/**
 * Variables inyectadas por el Controlador:
 * @var int $total_alumnos
 * @var int $ausentes_hoy
 */

setlocale(LC_TIME, 'es_ES.UTF-8', 'esp');
$fecha_actual = strtoupper(strftime("%d DE %b, %Y"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Preceptoría - ERP Escolar 55</title>
    <!-- BOOTSTRAP 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Un mínimo toque para el hover del menú lateral */
        .nav-link:hover { background-color: #f8f9fa; color: #0d6efd !important; }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row flex-nowrap">
        
        <!-- SIDEBAR (MENÚ LATERAL) -->
        <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-white shadow-sm border-end" style="min-height: 100vh;">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4 text-white min-vh-100">
                <div class="w-100 text-center mb-4 pb-3 border-bottom">
                    <h4 class="text-primary fw-bold mb-0">ERP 55</h4>
                    <span class="text-muted" style="font-size: 0.75rem; font-weight: bold;">SISTEMA ESCOLAR</span>
                </div>
                
                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100" id="menu">
                    <li class="nav-item w-100 mb-1">
                        <a href="?ruta=dashboard" class="nav-link active fw-semibold"><i class="bi bi-house-door me-2"></i> Inicio</a>
                    </li>
                    <li class="nav-item w-100 mb-1">
                        <a href="?ruta=listar_asistencias" class="nav-link text-secondary fw-semibold"><i class="bi bi-calendar-check me-2"></i> Preceptoría</a>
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

        <!-- CONTENIDO PRINCIPAL -->
        <div class="col py-3">
            
            <!-- TOPBAR -->
            <div class="d-flex justify-content-between align-items-center p-3 mb-4 bg-white shadow-sm rounded border">
                <span class="text-muted fw-bold small"><?php echo $fecha_actual; ?></span>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold text-dark"><i class="bi bi-person-circle text-primary me-1"></i> <?php echo $_SESSION['nombre']; ?></span>
                    <a href="?ruta=logout" class="btn btn-outline-danger btn-sm fw-bold"><i class="bi bi-box-arrow-right"></i> Salir</a>
                </div>
            </div>

            <!-- DASHBOARD DATA -->
            <div class="px-3">
                <h3 class="mb-1 text-dark fw-bold">Hola, <?php echo explode(' ', trim($_SESSION['nombre']))[0]; ?></h3>
                <p class="text-muted mb-4">Bienvenido al módulo de gestión y seguimiento escolar.</p>

                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase fw-bold mb-2 small">Total Alumnos</h6>
                                <h2 class="text-primary fw-bold mb-0"><?php echo $total_alumnos; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase fw-bold mb-2 small">Ausentes Hoy</h6>
                                <h2 class="text-danger fw-bold mb-0"><?php echo $ausentes_hoy; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase fw-bold mb-2 small">Mensajes Pendientes</h6>
                                <h2 class="text-warning fw-bold mb-0">0</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CURSOS ASIGNADOS -->
                <h5 class="mb-3 text-dark border-bottom pb-2 fw-bold">Mis Cursos Asignados</h5>
                
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold text-dark mb-1">7mo Grado - División "A"</h6>
                            <p class="card-text text-muted small mb-0">Click para gestionar asistencia o revisar el historial.</p>
                        </div>
                        <div>
                            <a href="?ruta=formulario" class="btn btn-primary btn-sm fw-bold px-3"><i class="bi bi-plus-circle me-1"></i> Asistencia</a>
                            <a href="?ruta=listar_asistencias" class="btn btn-outline-primary btn-sm fw-bold px-3 ms-2"><i class="bi bi-clock-history me-1"></i> Historial</a>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold text-dark mb-1">7mo Grado - División "B"</h6>
                            <p class="card-text text-muted small mb-0">Click para gestionar asistencia o revisar el historial.</p>
                        </div>
                        <div>
                            <a href="?ruta=formulario" class="btn btn-primary btn-sm fw-bold px-3"><i class="bi bi-plus-circle me-1"></i> Asistencia</a>
                            <a href="?ruta=listar_asistencias" class="btn btn-outline-primary btn-sm fw-bold px-3 ms-2"><i class="bi bi-clock-history me-1"></i> Historial</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- SCRIPT NECESARIO PARA BOTONES INTERACTIVOS DE BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>