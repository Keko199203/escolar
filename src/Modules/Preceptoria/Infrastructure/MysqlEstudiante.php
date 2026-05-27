<?php
// src/Modules/Preceptoria/Infrastructure/MysqlEstudiante.php

require_once __DIR__ . '/../../../Shared/Infrastructure/Database.php';

class MysqlEstudiante {
    
    private $db;

    public function __construct() {
        $this->db = Database::getConexion();
    }

    public function guardarEstudiante($dni, $apellido, $nombre, $curso, $division) {
        // ... (Tu código actual de guardarEstudiante queda intacto acá adentro) ...
        try {
            $sql = "INSERT INTO estudiantes (dni, apellido, nombre, curso, division) 
                    VALUES (:dni, :apellido, :nombre, :curso, :division)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':dni' => $dni, ':apellido' => $apellido, ':nombre' => $nombre, ':curso' => $curso, ':division' => $division]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) return "Error: Ya existe un estudiante registrado con ese DNI.";
            return "Error al guardar: " . $e->getMessage();
        }
    }

    public function obtenerTodos() {
        // ... (Tu código actual de obtenerTodos queda intacto acá adentro) ...
        try {
            $sql = "SELECT id, dni, apellido, nombre, curso, division, estado FROM estudiantes ORDER BY apellido ASC, nombre ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // --- NUEVA FUNCIÓN: Cuenta cuántos alumnos hay en total ---
    public function contarTotalEstudiantes() {
        try {
            // COUNT(*) es una función nativa súper rápida de SQL
            $sql = "SELECT COUNT(*) as total FROM estudiantes";
            $stmt = $this->db->query($sql);
            $resultado = $stmt->fetch();
            return $resultado['total'];
        } catch (PDOException $e) {
            return 0;
        }
    }
}