<?php
// src/Modules/Preceptoria/Application/ListarAsistencias.php

require_once __DIR__ . '/../Infrastructure/MysqlAsistencia.php';

class ListarAsistencias {
    
    private $repositorio;

    public function __construct() {
        $this->repositorio = new MysqlAsistencia();
    }

    // Esta función es muy sencilla porque no hay que validar contraseñas ni nada, 
    // solo le pide los datos al obrero y se los pasa al controlador.
    public function ejecutar() {
        return $this->repositorio->obtenerTodasLasAsistencias();
    }
}