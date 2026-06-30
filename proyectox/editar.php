<?php
require_once 'conexion.php';

if(!isset($_GET['id'])) {
    header("Location: listado.php");
    exit();
}

$alumno_id = $_GET['id'];

$consulta = mysqli_query($conexion, "SELECT * FROM alumnos WHERE alumno_id = '$alumno_id'");

if(!$consulta){
    die("Error en la consulta: " . mysqli_error($conexion));
}

$alumno = mysqli_fetch_array($consulta);

if(!$alumno) {
    echo "El alumno seleccionado no existe en el sistema.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<?php include 'head.php'; ?>
<body>

<?php include 'header.php'; ?>

<section class="listado-section">
    <div class="container-fluid form-container">

        <div class="table-header">
            <h2>Actualizar Datos del <span class="highlight">Alumno</span></h2>
            <p>Modifica los campos del formulario y presiona "Guardar Cambios".</p>
        </div>

        <div class="table-responsive form-box">
            <form action="actualizar.php" method="POST">

                <input type="hidden" name="alumno_id" value="<?php echo $alumno['alumno_id']; ?>">

                <div class="form-group">
                    <label>DNI:</label>
                    <input type="text" name="dni" value="<?php echo $alumno['dni']; ?>" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Apellido:</label>
                    <input type="text" name="apellido" value="<?php echo $alumno['apellido']; ?>" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" value="<?php echo $alumno['nombre']; ?>" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Fecha de Nacimiento:</label>
                    <input type="date" name="fecha_nacimiento" value="<?php echo $alumno['fecha_nacimiento']; ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Dirección:</label>
                    <input type="text" name="direccion" value="<?php echo $alumno['direccion']; ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="text" name="telefono" value="<?php echo $alumno['telefono']; ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Sexo:</label>
                    <select name="sexo" class="form-control">
                        <option value="M" <?php if($alumno['sexo'] == 'M') echo 'selected'; ?>>Masculino</option>
                        <option value="F" <?php if($alumno['sexo'] == 'F') echo 'selected'; ?>>Femenino</option>
                        <option value="Otro" <?php if($alumno['sexo'] == 'Otro') echo 'selected'; ?>>Otro</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo $alumno['email']; ?>" class="form-control">
                </div>

                <div class="form-group">
        <label>Carrera:</label>
        <select name="carrera" class="form-control">
            <option value="APSTI" <?php if($alumno['carrera']=="APSTI") echo "selected"; ?>>APSTI</option>
            <option value="Contabilidad" <?php if($alumno['carrera']=="Contabilidad") echo "selected"; ?>>Contabilidad</option>
            <option value="Enfermería" <?php if($alumno['carrera']=="Enfermería") echo "selected"; ?>>Enfermería</option>
            <option value="Mecánica Automotriz" <?php if($alumno['carrera']=="Mecánica Automotriz") echo "selected"; ?>>Mecánica Automotriz</option>
            <option value="Construcción Civil" <?php if($alumno['carrera']=="Construcción Civil") echo "selected"; ?>>Construcción Civil</option>
            <option value="Administración" <?php if($alumno['carrera']=="Administración") echo "selected"; ?>>Administración</option>
        </select>
    </div>

                <div class="form-group">
                    <label>Ciclo:</label>
                    <input type="text" name="ciclo" value="<?php echo $alumno['ciclo']; ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Estado:</label>
                    <select name="estado" class="form-control">
                        <option value="Activo" <?php if($alumno['estado'] == 'Activo') echo 'selected'; ?>>Activo</option>
                        <option value="Inactivo" <?php if($alumno['estado'] == 'Inactivo') echo 'selected'; ?>>Inactivo</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-table btn-edit btn-form">
                        Guardar Cambios
                    </button>

                    <a href="listado.php" class="btn-table btn-delete btn-form">
                        Cancelar
                    </a>
                </div>

            </form>
        </div>

    </div>
</section>

</body>
</html>