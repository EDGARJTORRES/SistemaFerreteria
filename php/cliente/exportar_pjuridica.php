<?php
include("../conexion_bd.php");
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ListPJuridica.xls");
header("Pragma: no-cache");
header("Expires: 0");

$resultado = mysqli_query($conexion, "SELECT * FROM cliente_juridica");

echo "<h1>Lista de Clientes Juridicos</h1>";
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>RUC</th>
        <th>Razon Social</th>
      </tr>";
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>{$fila['id_cliente_juridica']}</td>";
    echo "<td>{$fila['ruc']}</td>";
    echo "<td>{$fila['razon_social']}</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conexion);
?>
