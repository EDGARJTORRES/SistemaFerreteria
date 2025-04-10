<?php
include("../conexion_bd.php");

if (isset($_POST["dni"])) {
    $dni = $_POST["dni"];
    $consulta = $conexion->query("SELECT * FROM empleado WHERE dni = '$dni'");
    
    if ($consulta->num_rows > 0) {
        echo 'existe'; 
    } else {
        echo 'libre'; 
    }
}
?>
