<?php
// public/index.php

// 1. Mostrar errores (Modo Desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Importamos los Controladores
require_once __DIR__ . '/../src/Modules/Preceptoria/Presentation/Controllers/AsistenciaController.php';
require_once __DIR__ . '/../src/Shared/Presentation/Controllers/LoginController.php';

// 3. El Enrutador Lógico (Por defecto ahora te manda al login)
$ruta = $_GET['ruta'] ?? 'login';

// 4. Decidimos qué hacer según la ruta
switch ($ruta) {
    
    // --- RUTAS DE AUTENTICACIÓN (EL PATOVICA) ---
    case 'login':
        require_once __DIR__ . '/../src/Shared/Presentation/Views/login.php';
        break;

    case 'procesar_login':
        $controller = new LoginController();
        $controller->procesar();
        break;

    case 'logout':
        $controller = new LoginController();
        $controller->salir();
        break;

    // --- RUTAS DE PRECEPTORÍA ---
    case 'dashboard':
        $controller = new AsistenciaController();
        $controller->dashboard();
        break;

    case 'listar_asistencias':
        $controller = new AsistenciaController();
        $controller->listar();
        break;

    case 'formulario':
        $controller = new AsistenciaController();
        $controller->mostrarFormulario();
        break;
        
    case 'guardar_asistencia':
        $controller = new AsistenciaController();
        $controller->guardar();
        break;

    // --- RUTA DE ERROR ---
    default:
        echo "<h1 style='text-align:center; font-family:sans-serif; margin-top:50px;'>Error 404: Ruta no encontrada.</h1>";
        break;
}