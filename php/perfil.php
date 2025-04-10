<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Perfil</title>
    <link rel="stylesheet" href="../css/vistaperfil.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <style>
     .titulo {
      color: #004085;
      display: flex;
      align-items: center;
      gap: 10px;
      background-color:rgb(247, 249, 250);
      padding: 10px 15px;
      border-left: 5px solid  #17a2b8;
      border-radius: 6px;
    }
    
    </style>
</head>
<body>
    <div class="container mt-3">
            <div class="form-container row">
                <div class="col-md-2 text-center">
                    <div class="contener-imgPerfil">
                        <img src="../img/iconoPerfilUser.png" class="img-fluid rounded-circle" alt="Perfil">
                    </div>
                </div>
             <div class="col-md-10 ">
                    <?php
                    session_start();
                    include("conexion_bd.php");

                    $id_usuario = $_SESSION["id_usuario"];

                    $stmt = $conexion->prepare("CALL sp_obtener_usuario_con_cargo(?)");
                    $stmt->bind_param("i", $id_usuario);
                    $stmt->execute();
                    $resultado = $stmt->get_result();

                    if ($resultado->num_rows > 0) {
                        $row = $resultado->fetch_assoc();
                        echo '
                        <h4 class="titulo mb-4"><i class="fas fa-info-circle me-2" style="color: #17a2b8;"></i> Información de Usuario</h4>
                        <hr class="w-100" style="border: 1px solid #17a2b8;">
                        <div class="row">
                            <div class="col-md-4 mb-0">
                                <div class="info-box">
                                    <h4 class="mb-4"><i class="fas fa-user-circle me-2" style="margin-right: 10px;"></i>Nombre:</h4>
                                    <p class="lead" style="color: #343a40;">' . htmlspecialchars($row["usuario"]) . '</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-0">
                                <div class="info-box">
                                    <h4 class="mb-4">
                                        <i class="fas fa-user-shield me-2" style="margin-right: 10px;"></i>Cargo:
                                    </h4>
                                <p class="lead" style="color: #343a40;">' . htmlspecialchars($row["nombre_cargo"]) . '</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-0">
                                <div class="info-box">
                                    <h4 class="mb-4">
                                        <i class="fas fa-calendar-day me-2" style="margin-right: 10px;"></i>Fecha de Registro:
                                    </h4>
                                <p class="lead" style="color: #343a40;">' . htmlspecialchars($row["fecha_registro"]) . '</p>
                                </div>
                            </div>
                        </div>';
                    } else {
                        echo "<p>No se encontró el usuario.</p>";
                    }

                    $stmt->close();
                    $conexion->close();
                    ?>
                                    </div>

            </div>
        </div>
    <div class="container mt-3">
       <div class="form-container row ">
            <div class="col-lg-6 text-center">
                <div class="contener-imgeditar">
                    <img src="../img/3657984.jpg" class="img-fluid rounded" alt="Editar Imagen">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="editarinfo-perfil">
                    <div class="titulo-iditarinfo-perfil mb-4">
                        <h3>Revisa y actualiza tus datos de inicio de sesión</h3>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" class="form-control" id="nuevoUsuario" placeholder="Nuevo Nombre de Usuario">
                        </div>
                    </div>

                    <div class="titulo-actualizarcontra mt-4">
                        <h2 class="h4">Actualiza tu Contraseña</h2>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                            <input type="password" class="form-control" id="nuevaContraseña" placeholder="Nueva Contraseña">
                        </div>
                        <button 
                            class="btn mt-4" 
                            style="background-color: rgb(30, 216, 216); border: none; color: white;" 
                            type="submit">
                            Actualizar
                        </button>
                    </div>
                </div>
            </div>
    </div>
</div>
    <!-- JS de Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
