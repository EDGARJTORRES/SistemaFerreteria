<?php
include("../conexion_bd.php");
if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];
    $conexion->begin_transaction();
    try {
        $delete_ventas_query = "DELETE FROM ventas WHERE id_producto = ?";
        $stmt_ventas = $conexion->prepare($delete_ventas_query);
        $stmt_ventas->bind_param("i", $id_producto);
        $stmt_ventas->execute();
        $delete_producto_query = "DELETE FROM producto WHERE id_producto = ?";
        $stmt_producto = $conexion->prepare($delete_producto_query);
        $stmt_producto->bind_param("i", $id_producto);
        $stmt_producto->execute();
        $conexion->commit();
        echo "Producto y ventas eliminados correctamente.";
        header("Location: ../inicio.php?target=producto.php");
        exit();
    } catch (Exception $e) {
        $conexion->rollback();
        echo "Error al eliminar el producto y las ventas: " . $e->getMessage();
    }
} else {
    echo "ID de producto no proporcionado.";
    exit();
}
?>
