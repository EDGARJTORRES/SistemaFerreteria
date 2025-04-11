<?php
include("../conexion_bd.php");

if (isset($_GET['id'])) {
    $id_empleado = $_GET['id'];

    $stmt = $conexion->prepare("SELECT * FROM empleado WHERE id_empleado = ?");
    $stmt->bind_param("i", $id_empleado);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $nombres = $row['nombres'];
        $apellidos = $row['apellidos'];
        $fecha_registro = $row['fecha_registro'];
        $dni = $row['dni'];
        $telefono1 = $row['telefono1'];
        $telefono2 = $row['telefono2'];
        $estado_civil = $row['estado_civil'];
        $correo = $row['correo'];
    }
    $stmt->close();
}

if (isset($_POST['update'])) {
    $id_empleado = $_POST['id_empleado'];
    $nombres = $_POST['nombres'];
    $apellidos = $_POST['apellidos'];
    $fecha_registro = $_POST['fecha_registro'];
    $dni = $_POST['dni'];
    $telefono1 = $_POST['telefono1'];
    $telefono2 = $_POST['telefono2'];
    $estado_civil = $_POST['estado_civil'];
    $correo = $_POST['correo'];

    $stmt = $conexion->prepare("UPDATE empleado SET nombres = ?, apellidos = ?, fecha_registro = ?, dni = ?, telefono1 = ?, telefono2 = ?, estado_civil = ?, correo = ? WHERE id_empleado = ?");
    $stmt->bind_param("ssssssssi", $nombres, $apellidos, $fecha_registro, $dni, $telefono1, $telefono2, $estado_civil, $correo, $id_empleado);
    $stmt->execute();
    $stmt->close();

    header("Location: ../inicio.php?target=empleado.php");
    exit();
}

$conexion->close();
?>

