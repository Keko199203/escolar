<?php
// src/Modules/Preceptoria/Presentation/Controllers/AsistenciaController.php

require_once __DIR__ . '/../../Application/RegistrarAsistencia.php';
require_once __DIR__ . '/../../Application/ListarAsistencias.php';
require_once __DIR__ . '/../../Application/ListarEstudiantes.php';
require_once __DIR__ . '/../../Infrastructure/MysqlEstudiante.php';
require_once __DIR__ . '/../../Infrastructure/MysqlAsistencia.php';

class AsistenciaController {
    
    // --- EL CANDADO DE SEGURIDAD ---
    public function __construct() {
        // 1. Reanudamos la sesión
        session_start();
        
        // 2. Si NO existe el usuario_id en la sesión, significa que entró por la ventana
        if (!isset($_SESSION['usuario_id'])) {
            // Lo pateamos de vuelta al login
            header('Location: /Escolar/public/index.php?ruta=login');
            exit;
        }
    }

    public function dashboard() {
        $repoEstudiantes = new MysqlEstudiante();
        $repoAsistencia = new MysqlAsistencia();

        $total_alumnos = $repoEstudiantes->contarTotalEstudiantes();
        $ausentes_hoy = $repoAsistencia->contarAusentesHoy();

        require_once __DIR__ . '/../Views/dashboard.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $estudiante_id = $_POST['estudiante_id'] ?? null;
            $fecha         = $_POST['fecha'] ?? null;
            $estado        = $_POST['estado'] ?? null;

            $casoDeUso = new RegistrarAsistencia();
            $resultado = $casoDeUso->ejecutar($estudiante_id, $fecha, $estado);

            echo "<div style='font-family: sans-serif; padding: 20px;'>";
            echo "<h2>Gestión de Asistencia</h2>";
            echo "<p><strong>Resultado:</strong> " . $resultado . "</p>";
            echo "<a href='/Escolar/public/index.php?ruta=listar_asistencias' style='padding: 10px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Ver listado</a>";
            echo "</div>";
        }
    }

    public function listar() {
        $casoDeUso = new ListarAsistencias();
        $asistencias = $casoDeUso->ejecutar();
        require_once __DIR__ . '/../Views/lista.php';
    }

    public function mostrarFormulario() {
        $casoDeUsoEstudiantes = new ListarEstudiantes();
        $estudiantes = $casoDeUsoEstudiantes->ejecutar();
        require_once __DIR__ . '/../Views/formulario.php';
    }
}