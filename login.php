<!DOCTYPE html>
<html>
    <head>
  <meta charset="UTF-8">
  <title>Ferreteria Fortaleza S.A</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="img/icono_pagina.png" type="image/x-icon">  
  <link rel="stylesheet" href="css/index.css">
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</head>
    <body>
  <div class="login-container">
    <div class="image-section" style="width: 100%;">
      <img src="img/fondo4.jpg">
    </div>
    <div class="form-section">
      <form action="" method="post" id="form">
        <div class="image-icono">
            <img src="img/login2.png" alt="Login Image">
        </div>
          <br>
        <div id="form-body">
          <div id="welcome-lines">
              <div id="welcome-line-1">¡Bienvenido!</div><br>
            <div id="welcome-line-2">Ingresa tus datos para Iniciar sesión.</div>
          </div>
        <br>
        <?php 
            include("php/conexion_bd.php"); 
            include("php/controlador.php"); 
        ?>
            <div class="form-group">
               <label for="correo">Correo Electronico</label>
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                  </div> 
                 <input type="text" class="form-control" id="usuario" name="usuario" >
              </div>
            </div>
            <div class="form-group">
                  <label for="contraseña">Contraseña</label>
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                      </div>
                      <input class="form-control" type="password" id="input" name="password">
                  </div>
                  <div class="form-check text-center" style="margin-top: 10px;">
                      <div class="text-left">
                          <input class="form-check-input" type="checkbox" id="showPasswordCheckbox">
                          <label class="form-check-label" for="showPasswordCheckbox" >
                          Mostrar Contraseña</label>
                      </div>
                  </div>
              </div>
          </div>
          <div class="submit-button">
            <button id="submit-button" type="submit" class="btn" name="btningresar" value="iniciar sesion">Ingresar</button>
          </div>
        </div>
      </form>
    </div>
  </div>
        <script>
          $(document).ready(function() {
              $('#showPasswordCheckbox').change(function() {
                  const passwordField = $('#input');
                  if ($(this).is(':checked')) {
                      passwordField.attr('type', 'text');
                  } else {
                      passwordField.attr('type', 'password');
                  }
              });
          });
      </script>
</body>
</html>

