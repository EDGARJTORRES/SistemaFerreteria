<?php
session_start(); // ¡Importante!

include("conexion_bd.php");

if (!empty($_POST["btningresar"])) {
    if (empty($_POST["usuario"]) || empty($_POST["password"])) {
        echo '<div class="alert alert-danger">Los campos están vacíos</div>';
    } else {
        $usuario = $_POST["usuario"];
        $password = $_POST["password"];
        
        $sql = $conexion->query("SELECT * FROM usuario WHERE usuario='$usuario' AND password='$password'");
        
        if ($datos = $sql->fetch_object()) {
            // Guardamos id_usuario en la sesión
            $_SESSION["id_usuario"] = $datos->id_usuario;

            if ($datos->id_cargo == 1) { 
                header("Location: php/inicio.php");
            } elseif ($datos->id_cargo == 2) { 
                header("Location: php/inicio2.php");
            } else {
                echo '<div class="alert alert-danger">Acceso Denegado</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Acceso Denegado</div>';
        }
    }
}
?>
