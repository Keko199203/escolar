<?php
// src/Shared/Presentation/Controllers/LoginController.php

require_once __DIR__ . '/../../Infrastructure/MysqlUsuario.php';

class LoginController {
    
    public function procesar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $repo = new MysqlUsuario();
            $usuario = $repo->buscarPorEmail($email);

            // Verificamos si el usuario existe Y si la contraseña coincide (password_verify desencripta)
            if ($usuario && password_verify($password, $usuario['password'])) {
                
                // ¡Éxito! Arrancamos el motor de sesiones (La pulsera VIP)
                session_start();
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['nombre'] = $usuario['nombre_completo'];
                $_SESSION['rol'] = $usuario['rol'];

                // Lo mandamos al Dashboard
                header('Location: /Escolar/public/index.php?ruta=dashboard');
                exit;
            } else {
                // Falló: Lo mandamos de vuelta al login pero con un mensaje de error en la URL
                header('Location: /Escolar/public/index.php?ruta=login&error=1');
                exit;
            }
        }
    }

    // Función para destruir la pulsera y salir del sistema
    public function salir() {
        session_start();
        session_destroy();
        header('Location: /Escolar/public/index.php?ruta=login');
        exit;
    }
}