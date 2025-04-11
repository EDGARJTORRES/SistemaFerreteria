<?php
include("../conexion_bd.php"); 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_empleado = $_GET['id'];
    $sql = $conexion->prepare("DELETE FROM empleado WHERE id_empleado = ?");
    $sql->bind_param("i", $id_empleado);
    if ($sql->execute()) {
        header("Location: ../inicio.php?target=empleado.php");
        exit();
    } else {
        echo "Error al eliminar el empleado. Intente nuevamente.";
    }
    $sql->close();
} else {
    echo "ID inválido o no proporcionado.";
}
$conexion->close();
?>
