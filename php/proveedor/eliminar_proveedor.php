<?php
include("../conexion_bd.php"); 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_proveedor = $_GET['id'];
    $sql = $conexion->prepare("DELETE FROM proveedor WHERE id_proveedor = ?");
    $sql->bind_param("i", $id_proveedor);
    if ($sql->execute()) {
        header("Location: ../inicio.php?target=proveedor.php");
        exit();
    } else {
        echo "Error al eliminar el proveedor. Intente nuevamente.";
    }
    $sql->close();
} else {
    echo "ID inválido o no proporcionado.";
}
$conexion->close();
?>
