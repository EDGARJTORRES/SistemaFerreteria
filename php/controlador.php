<?php
session_start();
include("conexion_bd.php");

if (!empty($_POST["btningresar"])) {
    if (empty($_POST["usuario"]) || empty($_POST["password"])) {
        echo '<div class="alert alert-danger">Los campos están vacíos</div>';
    } else {
        $usuario = $_POST["usuario"];
        $password = $_POST["password"];

        $sql = $conexion->query("SELECT * FROM usuario WHERE usuario='$usuario' AND password='$password'");

        if ($datos = $sql->fetch_object()) {
            $_SESSION["id_usuario"] = $datos->id_usuario;

            if ($datos->id_cargo == 1) {
                echo "<script>window.location.href = 'php/loader.html?destino=inicio.php';</script>";
            } elseif ($datos->id_cargo == 2) {
                echo "<script>window.location.href = 'php/loader.html?destino=inicio2.php';</script>";
            } else {
                echo '<div class="alert alert-danger">Acceso Denegado</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Acceso Denegado</div>';
        }
    }
}
?>
