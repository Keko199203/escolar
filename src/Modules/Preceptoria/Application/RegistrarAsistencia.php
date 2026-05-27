<?php
// src/Modules/Preceptoria/Application/RegistrarAsistencia.php

// Traemos el repositorio que se encarga de guardar en MySQL
require_once __DIR__ . '/../Infrastructure/MysqlAsistencia.php';

class RegistrarAsistencia {
    
    private $repositorio;

    public function __construct() {
        // Instanciamos el obrero que guarda los datos en la base
        $this->repositorio = new MysqlAsistencia();
    }

    // Esta es la acción principal que llamaremos cuando el preceptor haga clic en guardar
    public function ejecutar($estudiante_id, $fecha, $estado) {
        
        // 1. Lógica de validación (Nivel Senior)
        // Verificamos que no nos manden campos vacíos
        if (empty($estudiante_id) || empty($fecha) || empty($estado)) {
            return "Error: Todos los campos son obligatorios para registrar la asistencia.";
        }

        // Validamos que el estado sea uno de los permitidos por el sistema
        $estados_validos = ['presente', 'ausente', 'llegada tarde', 'retiro anticipado'];
        if (!in_array(strtolower($estado), $estados_validos)) {
            return "Error: El estado de asistencia no es válido.";
        }

        // 2. Si todo está perfecto, le decimos al repositorio que lo guarde definitivamente
        $resultado = $this->repositorio->guardarAsistencia($estudiante_id, $fecha, strtolower($estado));

        if ($resultado === true) {
            return "¡Éxito! Asistencia registrada correctamente.";
        } else {
            return $resultado; // Devuelve el error de la base de datos si falló por algo
        }
    }
}