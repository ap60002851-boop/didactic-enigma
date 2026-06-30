<?php
require_once 'conexion.php';

if(isset($_POST['alumno_id'])){

    $id = $_POST['alumno_id'];
    $dni = $_POST['dni'];
    $apellido = $_POST['apellido'];
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $sexo = $_POST['sexo'];
    $email = $_POST['email'];
    $carrera = $_POST['carrera'];
    $ciclo = $_POST['ciclo'];
    $estado = $_POST['estado'];

    $sql = "UPDATE alumnos SET
        dni='$dni',
        apellido='$apellido',
        nombre='$nombre',
        fecha_nacimiento='$fecha_nacimiento',
        direccion='$direccion',
        telefono='$telefono',
        sexo='$sexo',
        email='$email',
        carrera='$carrera',
        ciclo='$ciclo',
        estado='$estado'
        WHERE alumno_id='$id'";

    if(mysqli_query($conexion, $sql)){
        header("Location: listado.php");
        exit();
    }else{
        echo "Error al actualizar: " . mysqli_error($conexion);
    }

}else{
    header("Location: listado.php");
    exit();
}
?>