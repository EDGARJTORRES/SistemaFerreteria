    
    <link rel="stylesheet" href="../css/empleado.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <div class="container">
        <div class="container mt-0 mb-0">
            <div class="form-row">
                <div class="form-group col-md-7">
                </div>
                <div class="form-group col-md-3">
                    <a class="btn btn-primary mb-0" data-toggle="modal" data-target="#myModal">
                        <i class="fas fa-user-plus"></i> Agregar Proveedor
                    </a>
                </div>
                <div class="form-group col-md-2 ">
                    <a href="proveedor/exportar_proveedor.php" class="btn btn-success mb-0">
                      <i class="fas fa-file-excel"></i> Exp. a Excel
                    </a>
                 </div>
                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="titulo1 mb-0 mt-0">
                                        <i class="fas fa-user-tie"></i> Gestión de Proveedores
                                    </h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="proveedor/registro_proveedor.php" method="POST" id="form">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="nombre">Nombre</label>
                                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="ruc">RUC</label>
                                                <input type="text" class="form-control" id="ruc" name="ruc" required 
                                                    maxlength="11" pattern="\d{11}" title="Debe ingresar exactamente 11 dígitos" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,11);">
                                                <small id="rucError" style="color: red; display: none;">El RUC ya está registrado.</small>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="direccion">Dirección</label>
                                                <input type="text" class="form-control" id="direccion" name="direccion" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="telefono">Teléfono</label>
                                                <input type="text" class="form-control" id="telefono" name="telefono" required 
                                                    maxlength="9" pattern="\d{9}" title="Debe ingresar exactamente 9 dígitos" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,9);">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="email">Correo Electrónico</label>
                                                <input type="email" class="form-control" id="email" name="email" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                    <label for="fecha_registro">Fecha de Registro</label>
                                                    <input type="date" class="form-control" id="fecha_registro" name="fecha_registro" required>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="sitio_web">Sitio Web</label>
                                                <input type="url" class="form-control" id="sitio_web" name="sitio_web" placeholder="www.empresa.com" required>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="comentarios">Comentarios</label>
                                                <textarea class="form-control" id="comentarios" name="comentarios" rows="2" placeholder="Ingrese sus comentarios aquí" required></textarea>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group offset-md-2 col-md-4">
                                                <button id="submit-button" type="submit" class="btn btn-primary" name="btn_registrarProveedor" 
                                                    value="registrar proveedor" style="display: flex; align-items: center; gap: 10px;">
                                                    <i class="fa-solid fa-user-plus"></i> Registrar
                                                </button>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <button type="reset" style="display: flex; align-items: center; gap: 10px;" 
                                                    class="btn btn-secondary" value="cancelar proveedor">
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
               <h4 class="titulo mb-4"><i class="fas fa-clipboard-list" style="color: #17a2b8;"></i>Lista de Proveedores</h4>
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
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Ruc</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Direccion</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Telefono</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Correo Electrónico</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Fecha de Registro</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Sitio Web</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Comentarios</th>
                            <th class="sort white-space-nowrap align-middle desc " scope="col">Acc.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include("conexion_bd.php");
                        $resultsPerPage = 6;
                        $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                        $currentPage = max($currentPage, 1); // Asegurarse de que la página no sea menor a 1
                        $startLimit = ($currentPage - 1) * $resultsPerPage;
                        $searchQuery = "";
                        if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                            $searchQuery = mysqli_real_escape_string($conexion, $_GET['buscar']);
                        }
                        $query = "CALL OrdenarProveedorPorFecha()";
                        $result = mysqli_query($conexion, $query);
                        $proveedores = [];
                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $proveedores[] = $row;
                            }
                            mysqli_free_result($result);
                            mysqli_next_result($conexion);
                        }
                        if (!empty($searchQuery)) {
                            $proveedores = array_filter($proveedores, function($proveedor) use ($searchQuery) {
                                $busqueda = strtolower($searchQuery);
                                return strpos(strtolower($proveedor['nombre']), $busqueda) !== false ||
                                    strpos(strtolower($proveedor['ruc']), $busqueda) !== false ||
                                    strpos(strtolower($proveedor['direccion']), $busqueda) !== false ||
                                    strpos(strtolower($proveedor['telefono']), $busqueda) !== false ||
                                    strpos(strtolower($proveedor['email']), $busqueda) !== false;
                            });
                        }
                        $totalRecords = count($proveedores);
                        $totalPages = max(ceil($totalRecords / $resultsPerPage), 1);
                        $proveedoresPagina = array_slice($proveedores, $startLimit, $resultsPerPage);
                        if (count($proveedoresPagina) > 0) {
                            foreach ($proveedoresPagina as $row) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['ruc']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['direccion']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['telefono']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['fecha_registro']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['sitio_web']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['comentarios']) . "</td>";
                                echo "<td>
                                        <a href='proveedor/editar_proveedor.php?id=" . urlencode($row['id_proveedor']) . "' class='btn btn-warning btn-sm'>
                                            <i class='fas fa-edit'></i>
                                        </a> 
                                        <a href='proveedor/eliminar_proveedor.php?id=" . urlencode($row['id_proveedor']) . "' class='btn btn-danger btn-sm'>
                                            <i class='fas fa-trash'></i>
                                        </a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='10' class='text-center'>No se encontraron resultados</td></tr>";
                        }
                        ?>
                    </tbody>

                </table>
            </div>
<br>
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php if ($currentPage == 1) echo 'disabled'; ?>">
                        <a class="page-link" href="?page=<?php echo max($currentPage - 1, 1); ?>&buscar=<?php echo urlencode($searchQuery); ?>">Anterior</a>
                    </li>
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        echo '<li class="page-item ' . ($i == $currentPage ? 'active' : '') . '">
                                <a class="page-link" href="?page=' . $i . '&buscar=' . urlencode($searchQuery) . '">' . $i . '</a>
                            </li>';
                    }
                    ?>
                    <li class="page-item <?php if ($currentPage == $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="?page=<?php echo min($currentPage + 1, $totalPages); ?>&buscar=<?php echo urlencode($searchQuery); ?>">Siguiente</a>
                    </li>
                </ul>
            </nav>
        </div>
    <div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
