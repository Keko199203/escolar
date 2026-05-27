<?php
// src/Modules/Preceptoria/Application/ListarEstudiantes.php

require_once __DIR__ . '/../Infrastructure/MysqlEstudiante.php';

class ListarEstudiantes {
    
    private $repositorio;

    public function __construct() {
        $this->repositorio = new MysqlEstudiante();
    }

    public function ejecutar() {
        return $this->repositorio->obtenerTodos();
    }
}