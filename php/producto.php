    
    <link rel="stylesheet" href="../css/empleado.css">
    <title>Registro de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
     integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
   <div class="container">
        <div class="container mt-0 mb-0">
            <div class="form-row">
                <div class="form-group col-md-7">
                </div>
                <div class="form-group col-md-3">
                    <a class="btn btn-primary mb-0" data-toggle="modal" data-target="#myModal">
                        <i class="fas fa-user-plus"></i> Agregar Producto
                    </a>
                </div>
                <div class="form-group col-md-2 ">
                    <a href="producto/exportar_producto.php" class="btn btn-success mb-0">
                      <i class="fas fa-file-excel"></i> Exp. a Excel
                    </a>
                 </div>
                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="titulo1 mb-0 mt-0">
                                        <i class="fas fa-user-tie"></i> Gestión de Productos
                                    </h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="producto/registro_producto.php" method="POST" id="form">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="nombre">Nombre</label>
                                                <input type="text" class="form-control" id="nombre" name="nombre" required 
                                                    pattern="[A-Za-záéíóúÁÉÍÓÚÑñ\s]+" title="Solo se permiten letras y espacios">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="categoria">Categoría</label>
                                                <input type="text" class="form-control" id="categoria" name="categoria" required 
                                                    pattern="[A-Za-záéíóúÁÉÍÓÚÑñ\s]+" title="Solo se permiten letras y espacios">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="marca">Marca</label>
                                                <input type="text" class="form-control" id="marca" name="marca" required 
                                                    pattern="[A-Za-záéíóúÁÉÍÓÚÑñ\s]+" title="Solo se permiten letras y espacios">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="precio">Precio (S/.)</label>
                                                <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="cantidad">Stock</label>
                                                <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="fecha_registro">Fecha de Registro</label>
                                                <input type="date" class="form-control" id="fecha_registro" name="fecha_registro" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="descripcion">Descripción</label>
                                                <textarea class="form-control" id="descripcion" name="descripcion" rows="1" required></textarea>
                                            </div> 
                                            <div class="form-group col-md-6">
                                                <label for="id_proveedor">Proveedor</label>
                                                <select class="form-control" id="id_proveedor" name="id_proveedor" required>
                                                    <option value="">Seleccione un proveedor</option>
                                                    <?php
                                                    include("conexion_bd.php");
                                                    $query = "SELECT id_proveedor, nombre FROM proveedor";
                                                    $proveedores = $conexion->query($query);
                                                    while ($row = $proveedores->fetch_assoc()) {
                                                        echo "<option value='{$row['id_proveedor']}'>{$row['nombre']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group offset-md-2 col-md-4">
                                                <button id="submit-button" type="submit" class="btn btn-primary" name="btn_registrarProd" 
                                                    value="registrar empleado" style="display: flex; align-items: center; gap: 10px;">
                                                    <i class="fa-solid fa-user-plus"></i> Registrar
                                                </button>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <button type="reset" style="display: flex; align-items: center; gap: 10px;" 
                                                    class="btn btn-secondary" value="cancelar empleados">
                                                    <i class="fa-solid fa-times-circle"></i>Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                     </div>
                </div>
            </div>    
        </div>    
        <div class="container mt-0 mb-0">
            <div class="form-container">
            <form action="" method="GET">
               <h4 class="titulo mb-4"><i class="fas fa-clipboard-list" style="color: #17a2b8;"></i>Lista de Productos</h4>
                <div class="form-row">
                    <div class="form-group col-md-10">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input 
                                    type="text"
                                    class="form-control" 
                                    id="buscar" 
                                    name="buscar" 
                                    placeholder="Ingrese nombre, apellido o DNI">
                            </div>
                    </div>
                    <div class="form-group col-md-2">
                        <button type="submit" class="btn btn-primary"> Buscar
                        </button>
                    </div>
                </div>

            </form>
            <div class="table-table-responsive mx-n1 px-1 scrollbar">
                <table class="table fs-9 mb-0 border-top border-translucent table-hover">
                    <thead>
                        <tr>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Nombre</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Categoría</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Marca</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Precio (S/.)</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Stock</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Fecha de Registro</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Descripción</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Proveedor</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Acc.</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    include("conexion_bd.php");

                    $resultsPerPage = 6;  // Número de resultados por página
                    $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                    $currentPage = max($currentPage, 1); // Asegurarse de que la página no sea menor a 1
                    $startLimit = ($currentPage - 1) * $resultsPerPage;

                    // Búsqueda
                    $searchQuery = "";
                    if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                        $searchQuery = mysqli_real_escape_string($conexion, $_GET['buscar']);
                    }

                    $query = "CALL OrdenarProductoPorFecha($resultsPerPage, $startLimit)";
                    $result = mysqli_query($conexion, $query);
                    $productos = [];

                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $productos[] = $row;
                        }
                        mysqli_free_result($result);
                        mysqli_next_result($conexion);  // Liberar el resultado del procedimiento almacenado
                    }

                    // Filtrar productos si hay búsqueda
                    if (!empty($searchQuery)) {
                        $productos = array_filter($productos, function($producto) use ($searchQuery) {
                            $busqueda = strtolower($searchQuery);
                            return strpos(strtolower($producto['nombre']), $busqueda) !== false ||
                                strpos(strtolower($producto['categoria']), $busqueda) !== false ||
                                strpos(strtolower($producto['marca']), $busqueda) !== false ||
                                strpos(strtolower($producto['proveedor']), $busqueda) !== false;
                        });
                    }

                    // Paginación
                    $totalRecords = count($productos);
                    $totalPages = max(ceil($totalRecords / $resultsPerPage), 1);
                    $productosPagina = array_slice($productos, $startLimit, $resultsPerPage);

                    // Mostrar resultados
                    if (count($productosPagina) > 0) {
                        foreach ($productosPagina as $row) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['categoria']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['marca']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['precio']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['cantidad']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['fecha_registro']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['proveedor']) . "</td>";
                            echo "<td>
                                    <a href='producto/editar_producto.php?id=" . urlencode($row['id_producto']) . "' class='btn btn-warning btn-sm'>
                                        <i class='fas fa-edit'></i>
                                    </a> 
                                    <a href='producto/eliminar_producto.php?id=" . urlencode($row['id_producto']) . "' class='btn btn-danger btn-sm'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='10' class='text-center'>No se encontraron resultados</td></tr>";
                    }

                    echo "</div>";
                    ?>

                    </tbody>
                </table>
            </div>

             <br>
            <nav>
                <ul class="pagination justify-content-center">
                    <!-- Botón "Anterior" -->
                    <li class="page-item <?php if ($currentPage == 1) echo 'disabled'; ?>">
                        <a class="page-link" href="?page=<?php echo max($currentPage - 1, 1); ?>&buscar=<?php echo urlencode($searchQuery); ?>">Anterior</a>
                    </li>

                    <!-- Páginas -->
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">
                                <a class="page-link" href="?page=' . $i . '&buscar=' . urlencode($searchQuery) . '">' . $i . '</a>
                            </li>';
                    }
                    ?>

                    <!-- Botón "Siguiente" -->
                    <li class="page-item <?php if ($currentPage == $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="?page=<?php echo min($currentPage + 1, $totalPages); ?>&buscar=<?php echo urlencode($searchQuery); ?>">Siguiente</a>
                    </li>
                </ul>
            </nav>
        </div>
    <div>
    
    <script>
        // Verificación en tiempo real del DNI
        document.getElementById('dni').addEventListener('input', function() {
            const dni = this.value.trim();
            const errorMessage = document.getElementById('dniError');

            if (dni) {
                // Llamar a PHP para verificar si el DNI ya está registrado
                fetch(`empleado/check_dni.php?dni=${dni}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            errorMessage.style.display = 'block';
                        } else {
                            errorMessage.style.display = 'none';
                        }
                    });
            } else {
                errorMessage.style.display = 'none';
            }
        });
    </script>
    <script>
            $('#form').submit(function(event) {
            event.preventDefault(); // Prevenir el envío por defecto
            $.ajax({
                type: 'POST',
                url: 'empleado/registro_empleado.php',
                data: $(this).serialize(),
                success: function(response) {
                    $('#myModal').modal('hide'); // Cierra el modal
                    // Aquí puedes agregar el código para mostrar un mensaje de éxito
                },
                error: function() {
                    alert('Error al enviar el formulario.');
                }
            });
        });
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
 integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>