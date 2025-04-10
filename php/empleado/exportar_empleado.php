<?php
include("../conexion_bd.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=empleados_exportados.xls");
header("Pragma: no-cache");
header("Expires: 0");

$resultado = mysqli_query($conexion, "SELECT * FROM empleado");

echo "<h1>Lista de Empleados</h1>";
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellido Paterno</th>
        <th>Apellido Materno</th>
        <th>Fecha Registro</th>
        <th>DNI</th>
        <th>Telefono 1</th>
        <th>Telefono 2</th>
        <th>Estado Civil</th>
        <th>Correo</th>
      </tr>";

while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>{$fila['id_empleado']}</td>";
    echo "<td>{$fila['nombres']}</td>";
    echo "<td>{$fila['apellido_paterno']}</td>";
    echo "<td>{$fila['apellido_materno']}</td>";
    echo "<td>{$fila['fecha_registro']}</td>";
    echo "<td>{$fila['dni']}</td>";
    echo "<td>{$fila['telefono1']}</td>";
    echo "<td>{$fila['telefono2']}</td>";
    echo "<td>{$fila['estado_civil']}</td>";
    echo "<td>{$fila['correo']}</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conexion);
?>
