<?php
// src/Shared/Infrastructure/Database.php

class Database {
    
    // Acá guardamos la conexión activa. Es 'estática' para que persista.
    private static $conexion = null;

    // Bloque 1: Constructor privado. 
    // Lo hacemos privado a propósito para que nadie pueda usar "new Database()".
    // Obligamos a todo el sistema a usar la función getConexion().
    private function __construct() {}

    // Bloque 2: La función principal que usarán tus módulos
    public static function getConexion() {
        
        // Si la conexión todavía no existe, la creamos
        if (self::$conexion === null) {
            
            // Traemos el array de credenciales que creamos en el archivo 1
            // __DIR__ nos da la ruta de la carpeta actual, y desde ahí subimos a /config
            $config = require __DIR__ . '/../../../config/database.php';

            try {
                // Preparamos el "DSN" (Data Source Name) con los datos
                $dsn = "mysql:host=" . $config['host'] . ";dbname=" . $config['dbname'] . ";charset=" . $config['charset'];
                
                // Instanciamos PDO con el DSN, usuario y contraseña
                self::$conexion = new PDO($dsn, $config['user'], $config['password']);
                
                // Bloque 3: Configuraciones nivel Senior para PDO
                // 1. Le decimos que si hay un error en SQL, lance una "Excepción" en PHP para atraparlo
                self::$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // 2. Le decimos que cuando hagamos un SELECT, nos devuelva un array asociativo limpio
                // (Ej: $alumno['nombre'] en lugar de un objeto raro o datos duplicados)
                self::$conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                // Si XAMPP está apagado o la base no existe, frena todo y muestra este error
                die("Error crítico de conexión a la base de datos central: " . $e->getMessage());
            }
        }

        // Si ya existía (o la acabamos de crear), la devolvemos lista para usar
        return self::$conexion;
    }
}