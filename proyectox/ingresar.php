<!DOCTYPE html>
<html lang="es">
<?php include 'head.php'; ?>
<body>
    <?php include 'header.php'; ?>

    <section class="listado-section">
        <div class="container-fluid" style="max-width: 600px;">
            
            <div class="table-header">
                <h2>Registrar Nuevo <span class="highlight">Alumno</span></h2>
                <p>Completa los campos para añadir un estudiante a la base de datos.</p>
            </div>

            <div class="table-responsive" style="padding: 2rem;">
                <form action="guardar.php" method="POST">
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">DNI:</label>
                        <input type="text" name="dni" required style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Apellidos:</label>
                        <input type="text" name="apellidos" required style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Nombres:</label>
                        <input type="text" name="nombres" required style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Fecha de Nacimiento:</label>
                        <input type="date" name="fecha_nacimiento" required style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Dirección:</label>
                        <input type="text" name="direccion" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Teléfono:</label>
                        <input type="text" name="telefono" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Sexo:</label>
                        <select name="sexo" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Email:</label>
                        <input type="email" name="email" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Carrera:</label>
                        <input type="text" name="carrera" value="APSTI" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Ciclo:</label>
                        <input type="text" name="ciclo" value="IV" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                    </div>

                    <div style="margin-bottom: 2rem;">
                        <label style="color: #ffd700; display:block; margin-bottom:.5rem;">Estado:</label>
                        <select name="estado" style="width:100%; padding:.7rem; background:#161622; border:1px solid #1f1f2e; color:#fff; border-radius:6px;">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn-table btn-edit" style="border:none; cursor:pointer; width:50%; padding:1rem;">Guardar</button>
                        <a href="listado.php" class="btn-table btn-delete" style="text-align:center; width:50%; padding:1rem;">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</body>
</html>