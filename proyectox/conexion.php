<?php
/**
 * Conexión a la Base de Datos - Instituto
 * Desarrollado con enfoque profesional (MySQLi Orientado a Objetos)
 */

// Configuración de credenciales de Localhost
$host     = "localhost";
$usuario  = "root";
$password = ""; // Por defecto en XAMPP viene vacío
$base_datos = "instituto";

// Crear la conexión utilizando la clase mysqli
$conexion = new mysqli($host, $usuario, $password, $base_datos);

// Validar si ocurrió un error en el proceso de conexión
if ($conexion->connect_error) {
    // En producción es mejor registrar el error en un log oculto, 
    // pero en desarrollo matamos el proceso mostrando el fallo exacto.
    die("Fallo crítico de conexión backend: " . $conexion->connect_error);
}

// Forzar el juego de caracteres a UTF-8 para evitar problemas con eñes, tildes y caracteres especiales
$conexion->set_charset("utf8mb4");

// La conexión queda lista en la variable $conexion para ser reutilizada