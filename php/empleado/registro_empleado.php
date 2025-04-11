<?php
include("../conexion_bd.php");

if (!empty($_POST["btn_registrarEmp"])) {
    if (
        !empty($_POST["nombres"]) && 
        !empty($_POST["apellidos"]) && 
        !empty($_POST["fecha_registro"]) && 
        !empty($_POST["dni"]) && 
        !empty($_POST["telefono1"]) && 
        !empty($_POST["estado_civil"]) && 
        !empty($_POST["correo"])
    ) {
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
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
            exit();
        } else {
            
            $sql = $conexion->prepare("INSERT INTO empleado
                (nombres, apellidos, fecha_registro, dni, telefono1, telefono2, estado_civil, correo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

            if ($sql) {
                // Vincular parámetros
                $sql->bind_param("ssssssss", $nombres, $apellidos, $fecha_registro, $dni, $telefono1, $telefono2, $estado_civil, $correo);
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