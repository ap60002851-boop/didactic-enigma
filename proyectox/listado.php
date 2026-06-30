<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="en">
<?php include 'head.php'; ?>
<body>

<?php include 'header.php'; ?>

<section class="listado-section">
    <div class="container-fluid">

        <div class="table-header">
            <h2>Registros de <span class="highlight">Alumnos</span></h2>
            <p>Gestión y control de los estudiantes matriculados.</p>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>alumno_id</th>
                        <th>dni</th>
                        <th>apellidos</th>
                        <th>nombres</th>
                        <th>fecha_nacimiento</th>
                        <th>direccion</th>
                        <th>telefono</th>
                        <th>sexo</th>
                        <th>email</th>
                        <th>carrera</th>
                        <th>ciclo</th>
                        <th>fecha_registro</th>
                        <th>estado</th>
                        <th class="text-center">acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php

                $alumnoConsulta = mysqli_query($conexion, "SELECT * FROM alumnos");

                if(mysqli_num_rows($alumnoConsulta) > 0){

                    while($alumnoLista = mysqli_fetch_array($alumnoConsulta)){
                ?>

                    <tr>
                        <td><?php echo $alumnoLista['alumno_id']; ?></td>
                        <td><?php echo $alumnoLista['dni']; ?></td>
                        <td><?php echo $alumnoLista['apellido']; ?></td>
                        <td><?php echo $alumnoLista['nombre']; ?></td>
                        <td><?php echo $alumnoLista['fecha_nacimiento']; ?></td>
                        <td><?php echo $alumnoLista['direccion']; ?></td>
                        <td><?php echo $alumnoLista['telefono']; ?></td>
                        <td><?php echo $alumnoLista['sexo']; ?></td>
                        <td><?php echo $alumnoLista['email']; ?></td>
                        <td><?php echo $alumnoLista['carrera']; ?></td>
                        <td><?php echo $alumnoLista['ciclo']; ?></td>
                        <td><?php echo $alumnoLista['fecha_registro']; ?></td>

                        <td>
                            <span class="status-badge active">
                                <?php echo $alumnoLista['estado']; ?>
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="editar.php?id=<?php echo $alumnoLista['alumno_id']; ?>" class="btn-table btn-edit">Editar</a>

                                <a href="eliminar.php?id=<?php echo $alumnoLista['alumno_id']; ?>"
                                   class="btn-table btn-delete"
                                   onclick="return confirm('¿Desea eliminar este alumno?');">
                                   Eliminar
                                </a>

                            </div>
                        </td>

                    </tr>

                <?php
                    }

                }else{
                ?>

                    <tr>
                        <td colspan="14" style="text-align:center;padding:25px;">
                            No hay alumnos registrados.
                        </td>
                    </tr>

                <?php
                }
                ?>

                </tbody>

            </table>
        </div>

    </div>
</section>

</body>
</html>