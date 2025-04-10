<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Ferretería</title>
    <link rel="icon" href="../img/icono_pagina.png" type="image/x-icon">  
    <link rel="stylesheet" href="../css/menu.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="sidebar ">
        <img src="../img/fondo2.png" alt="Ferretería" class="fondo-menu">
            <a href="#" class="active" data-target="inicio"><i class="fas fa-home"></i> Inicio</a>
            <a href="#" data-target="empleado.php"><i class="fas fa-users"></i> Trabajadores</a>
            <a href="#" data-target="cliente.php"><i class="fas fa-user-friends"></i> Clientes</a>
            <a href="#" data-target="producto.php"><i class="fas fa-boxes"></i> Productos</a>
            <a href="#" data-target="proveedor.php"><i class="fas fa-truck"></i> Proveedores</a>
            <a href="#" data-target="venta.php"><i class="fas fa-shopping-cart"></i> Ventas</a>
            <a href="#" data-target="perfil.php"><i class="fas fa-edit"></i> Editar Perfil</a>
            <a href="#" data-target="reporte.php"><i class="fas fa-chart-line"></i> Reportes</a>
            <a href="#" data-target="usuario.php"><i class="fas fa-users-cog"></i> Gest. Usuario</a>
            <a href="#" data-target="ayuda.php"><i class="fas fa-question-circle"></i> Ayuda</a>
            <a href="#" data-target="salir"><i class="fas fa-sign-out-alt"></i> Salir</a>
    </div>
    <div class="content" style="position: relative; height: 100vh; overflow-y: auto; padding: 20px;">
    <?php
            if (isset($_GET['target']) && file_exists($_GET['target'])) {
                include($_GET['target']);
            } else {
        ?>
        <div class="container text-left mt-3 p-4 rounded" 
            style="background-color: white; 
                    border-radius: 8px;
                    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                    font-size: 0.875rem;
                    border-right: 4px solid #ef8a31;">
            <h2 class="mb-4" style="color: #004085; padding-bottom: 15px;">
                <i class="fas fa-tools" style="color: #17a2b8;"></i> Bienvenido a Ferretería Fortaleza
            </h2>
            <p class="lead" style="color: #343a40; padding-bottom: 15px;">
                Optimiza la gestión de tu ferretería utilizando las funcionalidades disponibles en el sistema.
            </p>
            <hr style="border-top: 2px solid #ef8a31; margin-bottom: 20px;">
            <ul class="list-unstyled" style="color: #6c757d; padding-left: 20px;">
                <li class="lead" style="margin-bottom: 15px;">
                    <i class="fas fa-user-tie mr-2" style="color: #28a745; padding: 4px;"></i> Registrar y administrar empleados
                </li>
                <li class="lead" style="margin-bottom: 15px;">
                    <i class="fas fa-truck-loading mr-2" style="color: #ffc107; padding: 4px;"></i> Gestionar proveedores y productos
                </li>
                <li class="lead" style="margin-bottom: 15px;">
                    <i class="fas fa-search mr-2" style="color: #17a2b8; padding: 4px;"></i> Realizar búsquedas y consultas rápidas
                </li>
                <li class="lead" style="margin-bottom: 15px;">
                    <i class="fas fa-database mr-2" style="color: #6f42c1; padding: 4px;"></i> Visualiza y manten la base de datos actualizada
                </li>
            </ul>
            <p class="mt-4 lead" style="color: #20c997; font-weight: bold; padding-top: 10px;">
                📌 ¡Comienza seleccionando una opción en el menú de la izquierda!
            </p>
        </div>
        <?php
    }
    ?>
</div>



    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
    document.querySelectorAll('.sidebar a').forEach(link => {
    link.addEventListener('click', function(event) {
        event.preventDefault();
        const target = this.getAttribute('data-target');
        document.querySelectorAll('.sidebar a').forEach(link => link.classList.remove('active'));
        this.classList.add('active');
        
        if (target === 'inicio') {
            document.querySelector('.content').innerHTML = `
                    <div class="container text-left  mt-3 p-4 rounded" 
                        style="background-color: white; 
                                padding: 30px;
                                border-radius: 8px;
                                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                                font-size: 0.875rem;
                                border-right: 4px solid #ef8a31;">
                        <h2 class="mb-4" style="color: #004085; padding-bottom: 15px;">
                            <i class="fas fa-tools" style="color: #17a2b8;"></i> Bienvenido a Ferretería Fortaleza
                        </h2>
                        <p class="lead" style="color: #343a40; padding-bottom: 15px;">
                            Optimiza la gestión de tu ferretería utilizando las funcionalidades disponibles en el sistema.
                        </p>
                        <hr style="border-top: 2px solid #ef8a31; margin-bottom: 20px;">
                        <ul class="list-unstyled" style="color: #6c757d; padding-left: 20px;">
                            <li class="lead" style="margin-bottom: 15px;"><i class="fas fa-user-tie mr-2" style="color: #28a745; padding: 4px;"></i> Registrar y administrar empleados</li>
                            <li class="lead" style="margin-bottom: 15px;"><i class="fas fa-truck-loading mr-2" style="color: #ffc107; padding: 4px;"></i> Gestionar proveedores y productos</li>
                            <li  class="lead"style="margin-bottom: 15px;"><i class="fas fa-search mr-2" style="color: #17a2b8; padding: 4px;"></i> Realizar búsquedas y consultas rápidas</li>
                            <li  class="lead"style="margin-bottom: 15px;"><i class="fas fa-database mr-2" style="color: #6f42c1; padding: 4px;"></i> Visualiza y manten  la base de datos actualizada</li>
                        </ul>
                        <p class="mt-4 lead" style="color: #20c997; font-weight: bold; padding-top: 10px;">
                            📌 ¡Comienza seleccionando una opción en el menú de la izquierda!
                        </p>
                    </div>
            `;
        } else if (target === 'salir') {
         // Redirige al usuario a login.php para cerrar sesión
        window.location.href = '../login.php'; // Aquí asegúrate de usar la ruta correcta.
          }else {
            loadContent(target);
        }
    });
});

function loadContent(target) {
    const contentDiv = document.querySelector('.content');
    $.ajax({
        url: target,
        method: 'GET',
        success: function(data) {
            contentDiv.innerHTML = data;
        },
        error: function() {
            contentDiv.innerHTML = '<p>Error al cargar el contenido.</p>';
        }
    });
}

    </script>
</body>
</html>