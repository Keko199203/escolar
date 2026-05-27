<?php
// src/Modules/Preceptoria/Infrastructure/MysqlAsistencia.php

require_once __DIR__ . '/../../../Shared/Infrastructure/Database.php';

class MysqlAsistencia {
    
    private $db;

    public function __construct() {
        $this->db = Database::getConexion();
    }

    public function guardarAsistencia($estudiante_id, $fecha, $estado) {
        // ... (Tu código actual queda intacto) ...
        try {
            $sql = "INSERT INTO asistencias (estudiante_id, fecha, estado) VALUES (:estudiante_id, :fecha, :estado)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':estudiante_id' => $estudiante_id, ':fecha' => $fecha, ':estado' => $estado]);
            return true;
        } catch (PDOException $e) {
            return "Error al guardar: " . $e->getMessage();
        }
    }

    public function obtenerTodasLasAsistencias() {
        // ... (Tu código actual queda intacto) ...
        try {
            $sql = "SELECT a.id, a.fecha, a.estado, a.fecha_registro, e.apellido, e.nombre, e.curso, e.division, e.telefono_tutor
                    FROM asistencias a
                    INNER JOIN estudiantes e ON a.estudiante_id = e.id
                    ORDER BY a.fecha DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return []; 
        }
    }

    // --- NUEVA FUNCIÓN: Cuenta faltas de la fecha actual ---
    public function contarAusentesHoy() {
        try {
            // CURDATE() obtiene la fecha de hoy automáticamente en MySQL
            $sql = "SELECT COUNT(*) as total FROM asistencias 
                    WHERE fecha = CURDATE() AND estado IN ('ausente', 'llegada tarde')";
            $stmt = $this->db->query($sql);
            $resultado = $stmt->fetch();
            return $resultado['total'];
        } catch (PDOException $e) {
            return 0;
        }
    }
}