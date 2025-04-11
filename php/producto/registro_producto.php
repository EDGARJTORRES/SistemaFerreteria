<?php
include("../conexion_bd.php");

if (!empty($_POST["btn_registrarProd"])) {
    if (
        !empty($_POST["nombre"]) &&
        !empty($_POST["categoria"]) &&
        !empty($_POST["marca"]) &&
        !empty($_POST["precio"]) &&
        !empty($_POST["cantidad"]) &&
        !empty($_POST["fecha_registro"]) &&
        !empty($_POST["descripcion"]) &&
        !empty($_POST["id_proveedor"])
    ) {
        $nombre = $_POST['nombre'];
        $categoria = $_POST['categoria'];
        $marca = $_POST['marca'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];
        $fecha_registro = $_POST['fecha_registro'];
        $descripcion = $_POST['descripcion'];
        $id_proveedor = $_POST['id_proveedor'];
        $sql = $conexion->prepare("INSERT INTO producto 
            (nombre, categoria, marca, precio, cantidad, fecha_registro, descripcion, id_proveedor) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        if ($sql) {
            $sql->bind_param("ssssssss", $nombre, $categoria, $marca, $precio, $cantidad, $fecha_registro, $descripcion, $id_proveedor);
            $sql->execute();
            $sql->close();
            header("Location: ../inicio.php?target=producto.php");
            exit();
        }
    }
}

$conexion->close();
?>
