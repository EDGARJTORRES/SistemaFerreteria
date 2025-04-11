<?php
include("../conexion_bd.php");

if (!empty($_POST["btn_registrarProveedor"])) {
    if (
        !empty($_POST["nombre"]) && 
        !empty($_POST["ruc"]) && 
        !empty($_POST["direccion"]) &&   
        !empty($_POST["telefono"]) &&
        !empty($_POST["email"]) &&
        !empty($_POST["fecha_registro"]) && 
        !empty($_POST["sitio_web"]) && 
        !empty($_POST["comentarios"])
    ) {
        $nombre = $_POST['nombre'];
        $ruc = $_POST['ruc'];
        $direccion = $_POST['direccion'];
        $telefono= $_POST['telefono'];
        $email = $_POST['email'];
        $fecha_registro = $_POST['fecha_registro'];
        $sitio_web = $_POST['sitio_web'];
        $comentarios = $_POST['comentarios'];

        $check_sql = $conexion->prepare("SELECT ruc FROM proveedor WHERE ruc = ?");
        $check_sql->bind_param("s", $ruc);
        $check_sql->execute();
        $check_sql->store_result();

        if ($check_sql->num_rows > 0) {
            echo( "<script>alert('El RUC ingresado ya está registrado en nuestro sistema. Por favor, verifique los datos o intente con otro RUC.');</script>");
            exit();
        } else {
            
            $sql = $conexion->prepare("INSERT INTO proveedor
                (nombre,ruc,direccion,telefono,email, fecha_registro, sitio_web, comentarios) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($sql) {
                $sql->bind_param("ssssssss", $nombre, $ruc, $direccion, $telefono, $email, $fecha_registro, $sitio_web, $comentarios);
                $sql->execute();
                $sql->close();
                header("Location: ../inicio.php?target=proveedor.php");
                exit();
            }

        }

        $check_sql->close();
    }
}

$conexion->close();
?>