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
        $check_sql = $conexion->prepare("SELECT nombre FROM producto WHERE nombre = ? AND marca = ?");
        $check_sql->bind_param("ss", $nombre, $marca);
        $check_sql->execute();
        $check_sql->store_result();
        if ($check_sql->num_rows > 0) {
        } else {
            $sql = $conexion->prepare("INSERT INTO producto 
                (nombre, categoria, marca, precio, cantidad, fecha_registro, descripcion, id_proveedor) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($sql) {
                $sql->bind_param("sssdisss", $nombre, $categoria, $marca, $precio, $cantidad, $fecha_registro, $descripcion, $id_proveedor);
                $sql->execute();
                $sql->close();
                header("Location: ../inicio.php?target=producto.php");
                exit();
            }
        }
        $check_sql->close();
    }
}

$conexion->close();
?>
