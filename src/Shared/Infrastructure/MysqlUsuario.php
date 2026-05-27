<?php
// src/Shared/Infrastructure/MysqlUsuario.php

require_once __DIR__ . '/Database.php'; // Usa tu archivo Database existente

class MysqlUsuario {
    
    private $db;

    public function __construct() {
        $this->db = Database::getConexion();
    }

    // Busca un usuario por su email para verificar si existe
    public function buscarPorEmail($email) {
        try {
            $sql = "SELECT id, nombre_completo, email, password, rol 
                    FROM usuarios 
                    WHERE email = :email AND estado = 'Activo'";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            
            // fetch() devuelve los datos si lo encuentra, o "false" si no existe
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
}