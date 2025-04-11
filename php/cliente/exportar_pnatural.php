<?php
include("../conexion_bd.php");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ListaPNatural.xls");
header("Pragma: no-cache");
header("Expires: 0");

$resultado = mysqli_query($conexion, "SELECT * FROM cliente_natural");

echo "<h1>Lista de Persona Natural</h1>";
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>DNI</th>
      </tr>";

// Iterar sobre los resultados y generar las filas de la tabla
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>{$fila['id_cliente_natural']}</td>";
    echo "<td>{$fila['nombres']}</td>";
    echo "<td>{$fila['apellidos']}</td>";
    echo "<td>{$fila['dni']}</td>";
    echo "</tr>";
}

echo "</table>";

// Cerrar la conexión a la base de datos
mysqli_close($conexion);
?>
