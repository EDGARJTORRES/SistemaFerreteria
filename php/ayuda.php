<!DOCTYPE html>
<html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda al Usuario</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/empleado.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9fa;
        }
        .titulo {
            color: #004085;
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: rgb(247, 249, 250);
            padding: 10px 15px;
            border-left: 5px solid #17a2b8;
            border-radius: 6px;
        }
        .help-content {
            margin: 30px;
            padding: 20px;
            text-align: justify;
        }
        .modal-header {
            background-color: #17a2b8;
            color: white;
        }
        .modal-body {
            padding: 20px;
        }
        .flash-messages{
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
            width: auto;
        }
    </style>
</head>

<body>
<div class="container mt-3">
       <div class="form-container">
        <div class="titulo mb-4">
            <i class="fas fa-question-circle" style="color: #17a2b8;"></i> 
            <h4>Ayuda al Usuario</h4>
        </div>
        <div class="form-row">
           <div class="form-group col-md-3">
                <button class="btn btn-info" id="btnAyuda" data-toggle="modal" data-target="#helpModal">
                    <i class="fas fa-info-circle"></i> Ver Instrucciones
                </button>
           </div>    
           <div class="form-group col-md-3"> 
                <button class="btn btn-danger" id="btnSoporte" data-toggle="modal" data-target="#supportModal">
                    <i class="fas fa-headset"></i> Contactar Soporte
                </button>
         </div>
        <div class="form-row">     
            <div class="form-group col-md-4 help-content">
                <h5>¿Cómo usar el sistema?</h5>
                <p class="lead" style="color: #343a40; padding-bottom: 15px;">
                Este sistema te permite gestionar las ventas de productos, actualizar el stock, generar reportes, y mucho más. Haz clic en el botón de "Ver Instrucciones" para obtener más detalles.
                </p>
            </div>

            <div class="form-group col-md-7 contenedor-img">
                <img src="../img/fondosoporte.jpg" alt="Ayuda" class="img-fluid" style=" width: 100%; height: auto;">
            </div>
        
       </div>
</div>

    <!-- Modal de ayuda -->
    <div class="modal fade" id="helpModal" tabindex="-1" role="dialog" aria-labelledby="helpModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="helpModalLabel"><i class="fas fa-question-circle"></i> Instrucciones</h5>
                </div>
                <div class="modal-body">
                    <h6>1. Iniciar sesión</h6>
                    <p>Primero, debes iniciar sesión en el sistema con tus credenciales de usuario. Si no tienes una cuenta, contacta con el administrador.</p>
                    <h6>2. Seleccionar productos</h6>
                    <p>En la sección de ventas, selecciona los productos que deseas vender y añade la cantidad correspondiente.</p>
                    <h6>3. Confirmar venta</h6>
                    <p>Una vez que hayas seleccionado los productos, puedes proceder a confirmar la venta, lo que actualizará el stock automáticamente.</p>
                    <h6>4. Generar reportes</h6>
                    <p>En la sección de reportes, podrás visualizar las ventas realizadas, el stock restante, y otros detalles importantes.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    
<!-- Modal de contacto con soporte -->
<div class="modal fade" id="supportModal" tabindex="-1" role="dialog" aria-labelledby="supportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="supportModalLabel"><i class="fas fa-headset"></i> Contactar Soporte</h5>
            </div>
            <div class="modal-body">
                <h6>Si necesitas asistencia, por favor completa el siguiente formulario y nuestro equipo de soporte se pondrá en contacto contigo.</h6>
                <form id="supportForm" method="POST" action="/send_email">
                    <div class="form-group">
                        <label for="supportName">Nombre</label>
                        <input type="text" class="form-control" id="supportName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="supportEmail">Correo Electrónico</label>
                        <input type="email" class="form-control" id="supportEmail" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="supportMessage">Mensaje</label>
                        <textarea class="form-control" id="supportMessage" name="message" rows="2" required></textarea>
                    </div>
                    <div class="modal-footer d-flex">
                        <button type="submit" class="btn btn-danger">Enviar Mensaje</button>
                        <button type="button" class="btn btn-secondary ml-auto" data-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
            <div id="flash-messages" class="flash-messages"></div>
        </div>
    </div>
</div>

    <!-- Bootstrap 4 JS & Popper.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.10.2/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Funcionalidad jQuery para abrir el modal -->
    <script>
        $(document).ready(function() {
            $('#btnAyuda').click(function() {
                $('#helpModal').modal('show');
            });
        });
    </script>

</body>

</html>
