<?php
require_once("conexion.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM alumnos WHERE alumno_id='$id'";

    if (mysqli_query($conexion, $sql)) {

        header("Location: listado.php");
        exit();

    } else {

        echo "Error al eliminar: " . mysqli_error($conexion);

    }

} else {

    header("Location: listado.php");
    exit();

}
?>