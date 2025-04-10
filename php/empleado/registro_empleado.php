<?php
include("../conexion_bd.php");

if (!empty($_POST["btn_registrarEmp"])) {
    if (
        !empty($_POST["nombres"]) && 
        !empty($_POST["apellido_paterno"]) && 
        !empty($_POST["apellido_materno"]) && 
        !empty($_POST["fecha_registro"]) && 
        !empty($_POST["dni"]) && 
        !empty($_POST["telefono1"]) && 
        !empty($_POST["estado_civil"]) && 
        !empty($_POST["correo"])
    ) {
        $nombres = $_POST['nombres'];
        $apellido_paterno = $_POST['apellido_paterno'];
        $apellido_materno = $_POST['apellido_materno'];
        $fecha_registro = $_POST['fecha_registro'];
        $dni = $_POST['dni'];
        $telefono1 = $_POST['telefono1'];
        $telefono2 = isset($_POST['telefono2']) ? $_POST['telefono2'] : ''; 
        $estado_civil = $_POST['estado_civil'];
        $correo = $_POST['correo'];

        $check_sql = $conexion->prepare("SELECT dni FROM empleado WHERE dni = ?");
        $check_sql->bind_param("s", $dni);
        $check_sql->execute();
        $check_sql->store_result();

        if ($check_sql->num_rows > 0) {
            echo( "<script>alert('El DNI ingresado ya está registrado en nuestro sistema. Por favor, verifique los datos o intente con otro DNI.');</script>");
            echo( "<script>window.location.href='../inicio.php?target=empleado.php';</script>");
        } else {
            
            $sql = $conexion->prepare("INSERT INTO empleado
                (nombres, apellido_paterno, apellido_materno, fecha_registro, dni, telefono1, telefono2, estado_civil, correo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

            if ($sql) {
                // Vincular parámetros
                $sql->bind_param("sssssssss", $nombres, $apellido_paterno, $apellido_materno, $fecha_registro, $dni, $telefono1, $telefono2, $estado_civil, $correo);
                $sql->execute();
                $sql->close();
                header("Location: ../inicio.php?target=empleado.php");
                exit();
            }

        }

        $check_sql->close();
    }
}

$conexion->close();
?>