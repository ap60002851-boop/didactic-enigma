<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = $_POST['dni'];
    $apellidos = $_POST['apellidos'];
    $nombres = $_POST['nombres'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $sexo = $_POST['sexo'];
    $email = $_POST['email'];
    $carrera = $_POST['carrera'];
    $ciclo = $_POST['ciclo'];
    $estado = $_POST['estado'];
    $fecha_registro = date("Y-m-d");

    $sql = "INSERT INTO alumnos (dni, apellido, nombre, fecha_nacimiento, direccion, telefono, sexo, email, carrera, ciclo, fecha_registro, estado) 
            VALUES ('$dni', '$apellidos', '$nombres', '$fecha_nacimiento', '$direccion', '$telefono', '$sexo', '$email', '$carrera', '$ciclo', '$fecha_registro', '$estado')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: listado.php");
        exit();
    } else {
        echo "Error al guardar: " . mysqli_error($conexion);
    }
}
?>