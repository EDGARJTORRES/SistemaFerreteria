<?php
include("../conexion_bd.php");

if (isset($_GET['id'])) {
    $id_empleado = $_GET['id'];
    $query = "SELECT * FROM empleado WHERE id_empleado = $id_empleado";
    $result = mysqli_query($conexion, $query);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $nombres = $row['nombres'];
        $apellido_paterno = $row['apellido_paterno'];
        $apellido_materno = $row['apellido_materno'];
        $fecha_registro = $row['fecha_registro'];
        $dni = $row['dni'];
        $telefono1 = $row['telefono1'];
        $telefono2 = $row['telefono2'];
        $estado_civil = $row['estado_civil'];
        $correo = $row['correo'];
    }
}

if (isset($_POST['update'])) {
    $id_empleado = $_POST['id_empleado'];
    $nombres = $_POST['nombres'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $fecha_registro = $_POST['fecha_registro'];
    $dni = $_POST['dni'];
    $telefono1 = $_POST['telefono1'];
    $telefono2 = $_POST['telefono2'];
    $estado_civil = $_POST['estado_civil'];
    $correo = $_POST['correo'];

    $query = "UPDATE empleado SET nombres = '$nombres', apellido_paterno = '$apellido_paterno', apellido_materno = '$apellido_materno', fecha_registro = '$fecha_registro', dni = '$dni', telefono1 = '$telefono1', telefono2 = '$telefono2', estado_civil = '$estado_civil', correo = '$correo' WHERE id_empleado = $id_empleado";
    mysqli_query($conexion, $query);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empleado</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-3">
        <div class="form-container">
            <form action="editar_empleado.php?id=<?php echo $_GET['id']; ?>" method="POST">
                <h4>Editar Trabajador</h4>
                <br>
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="nombres">Nombres</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $nombres; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="apellido_paterno">Apellido Paterno</label>
                        <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="<?php echo $apellido_paterno; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="apellido_materno">Apellido Materno</label>
                        <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="<?php echo $apellido_materno; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="fecha_registro">Fecha de Registro</label>
                        <input type="date" class="form-control" id="fecha_registro" name="fecha_registro" value="<?php echo $fecha_registro; ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="dni">DNI</label>
                        <input type="text" class="form-control" id="dni" name="dni" value="<?php echo $dni; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="telefono1">Teléfono 1</label>
                        <input type="text" class="form-control" id="telefono1" name="telefono1" value="<?php echo $telefono1; ?>" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="telefono2">Teléfono 2</label>
                        <input type="text" class="form-control" id="telefono2" name="telefono2" value="<?php echo $telefono2; ?>">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="estado_civil">Estado Civil</label>
                        <select class="form-control" id="estado_civil" name="estado_civil" required>
                            <option value="soltero" <?php if ($estado_civil == 'soltero') echo 'selected'; ?>>Soltero</option>
                            <option value="casado" <?php if ($estado_civil == 'casado') echo 'selected'; ?>>Casado</option>
                            <option value="divorciado" <?php if ($estado_civil == 'divorciado') echo 'selected'; ?>>Divorciado</option>
                            <option value="viudo" <?php if ($estado_civil == 'viudo') echo 'selected'; ?>>Viudo</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" value="<?php echo $correo; ?>" required>
                    </div>
                </div>
                <input type="hidden" name="id_empleado" value="<?php echo $id_empleado; ?>">
                <button type="submit" name="update" class="btn btn-primary">Actualizar</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
