<?php
// src/Modules/Preceptoria/Domain/Estudiante.php

class Estudiante {
    
    // Propiedades privadas: nadie puede modificarlas desde afuera accidentalmente
    private $id;
    private $dni;
    private $apellido;
    private $nombre;
    private $curso;
    private $division;

    // El Constructor: la función que se ejecuta cuando creamos un "nuevo Estudiante"
    public function __construct($id, $dni, $apellido, $nombre, $curso, $division) {
        $this->id = $id;
        $this->dni = $dni;
        $this->apellido = $apellido;
        $this->nombre = $nombre;
        $this->curso = $curso;
        $this->division = $division;
    }

    // Getters: Funciones seguras para leer los datos del estudiante
    public function getId() { return $this->id; }
    public function getDni() { return $this->dni; }
    public function getApellido() { return $this->apellido; }
    public function getNombre() { return $this->nombre; }
    public function getCurso() { return $this->curso; }
    public function getDivision() { return $this->division; }

    // Regla de Negocio: Una función útil para mostrar el nombre completo fácilmente
    public function getNombreCompleto() {
        return $this->apellido . ", " . $this->nombre;
    }
}