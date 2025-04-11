    
    <link rel="stylesheet" href="../css/empleado.css">
    <title>Registro de Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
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
                        <i class="fas fa-user-plus"></i> Agregar Trabajador
                    </a>
                </div>
                <div class="form-group col-md-2 ">
                    <a href="empleado/exportar_empleado.php" class="btn btn-success mb-0">
                      <i class="fas fa-file-excel"></i> Exp. a Excel
                    </a>
                 </div>
                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="titulo1 mb-0 mt-0">
                                        <i class="fas fa-user-tie"></i> Gestión de Trabajadores
                                    </h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="empleado/registro_empleado.php" method="POST" id="form">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="nombres">Nombres</label>
                                                <input type="text" class="form-control" id="nombres" name="nombres" required pattern="[A-Za-zÁ-ÿ\s]+" title="Solo se permiten letras y espacios">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="apellidos">Apellidos</label>
                                                <input type="text" class="form-control" id="apellidos" name="apellidos" required pattern="[A-Za-zÁ-ÿ\s]+" title="Solo se permiten letras y espacios">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="fecha_registro">Fecha de Registro</label>
                                                <input type="date" class="form-control" id="fecha_registro" name="fecha_registro" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="dni">DNI</label>
                                                <input type="text" class="form-control" id="dni" name="dni" required 
                                                    maxlength="8" pattern="\d{8}" title="Debe ingresar exactamente 8 dígitos" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);">
                                                <span id="dni-msg" style="color: red; font-size: 14px;"></span>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="telefono1">Teléfono 1</label>
                                                <input type="text" class="form-control" id="telefono1" name="telefono1" required 
                                                    maxlength="9" pattern="\d{9}" title="Debe ingresar exactamente 9 dígitos" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,9);">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="telefono2">Teléfono 2</label>
                                                <input type="text" class="form-control" id="telefono2" name="telefono2" 
                                                    maxlength="9" pattern="\d{9}" title="Debe ingresar exactamente 9 dígitos" 
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,9);">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="estado_civil">Estado Civil</label>
                                                <select class="form-control" id="estado_civil" name="estado_civil" required>
                                                    <option value="">Selecciona E. Civil</option>
                                                    <option value="soltero">Soltero</option>
                                                    <option value="casado">Casado</option>
                                                    <option value="divorciado">Divorciado</option>
                                                    <option value="viudo">Viudo</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="correo">Correo Electrónico</label>
                                                <input type="email" class="form-control" id="correo" name="correo" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group offset-md-2 col-md-4">
                                                <button id="submit-button" type="submit" class="btn btn-primary" name="btn_registrarEmp" 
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
               <h4 class="titulo mb-4"><i class="fas fa-clipboard-list" style="color: #17a2b8;"></i>Lista de Trabajadores</h4>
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
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Nombres</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Apellidos</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Fecha de Registro</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">DNI</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Teléfono 1</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Teléfono 2</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Estado Civil</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Correo Electrónico</th>
                            <th class="sort white-space-nowrap align-middle desc" scope="col">Acc.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include("conexion_bd.php");
                        $resultsPerPage = 6;
                        $currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
                        $currentPage = max($currentPage, 1); // asegurarse de que la página no sea menor a 1
                        $startLimit = ($currentPage - 1) * $resultsPerPage;
                        $searchQuery = "";
                        if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                            $searchQuery = mysqli_real_escape_string($conexion, $_GET['buscar']);
                        }
                        $query = "CALL OrdenarEmpleadoPorFecha()";
                        $result = mysqli_query($conexion, $query);
                        $empleados = [];
                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $empleados[] = $row;
                            }
                            mysqli_free_result($result);
                            mysqli_next_result($conexion);
                        }
                        if (!empty($searchQuery)) {
                            $empleados = array_filter($empleados, function($empleado) use ($searchQuery) {
                                $busqueda = strtolower($searchQuery);
                                return strpos(strtolower($empleado['nombres']), $busqueda) !== false ||
                                    strpos(strtolower($empleado['apellidos']), $busqueda) !== false ||
                                    strpos(strtolower($empleado['dni']), $busqueda) !== false;
                            });
                        }
                        $totalRecords = count($empleados);
                        $totalPages = max(ceil($totalRecords / $resultsPerPage), 1);
                        $empleadosPagina = array_slice($empleados, $startLimit, $resultsPerPage);
                        if (count($empleadosPagina) > 0) {
                            foreach ($empleadosPagina as $row) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['nombres']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['apellidos']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['fecha_registro']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['dni']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['telefono1']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['telefono2']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['estado_civil']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['correo']) . "</td>";
                                echo "<td>
                                         <button class='btn btn-warning btn-sm me-1' data-bs-toggle='modal' data-bs-target='#modalEditarEmpleado" . $row['id_empleado'] . "'>
                                            <i class='fas fa-edit'></i>
                                        </button>
                                        <a href='empleado/eliminar_empleado.php?id=" . urlencode($row['id_empleado']) . "' class='btn btn-danger btn-sm'>
                                            <i class='fas fa-trash'></i>
                                        </a>
                                    </td>";
                                echo "</tr>";
                                 echo '
                                    <div class="modal fade" id="modalEditarEmpleado' . $row['id_empleado'] . '" tabindex="-1" aria-labelledby="modalLabel' . $row['id_empleado'] . '" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form method="POST" action="empleado/editar_empleado.php">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title titulo1" id="modalLabel' . $row['id_empleado'] . '"><i class="fas fa-user-tie"></i>Editar Empleado</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                </div>
                                                <div class="modal-body">
                                                <input type="hidden" name="id_empleado" value="' . $row['id_empleado'] . '">
                                                <div class="form-row">
                                                    <div class="form-group col-md-6">
                                                        <div class="mb-3">
                                                            <label>Nombres</label>
                                                            <input type="text" name="nombres" class="form-control" value="' . $row['nombres'] . '">
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <div class="mb-3">
                                                            <label>Apellidos</label>
                                                            <input type="text" name="apellidos" class="form-control" value="' . $row['apellidos'] . '">
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <div class="mb-3">
                                                            <label>Fecha de Registro</label>
                                                            <input type="date" name="fecha_registro" class="form-control" value="' . $row['fecha_registro'] . '">
                                                        </div> 
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <div class="mb-3">
                                                            <label>DNI</label>
                                                            <input type="text" name="dni" class="form-control" value="' . $row['dni'] . '">
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">
                                                        <div class="mb-3">
                                                            <label>Teléfono 1</label>
                                                            <input type="text" name="telefono1" class="form-control" value="' . $row['telefono1'] . '">
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">   
                                                        <div class="mb-3">
                                                            <label>Teléfono 2</label>
                                                            <input type="text" name="telefono2" class="form-control" value="' . $row['telefono2'] . '">
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">    
                                                        <div class="mb-3">
                                                            <label>Estado Civil</label>
                                                            <select name="estado_civil" class="form-control">
                                                                <option value="soltero" ' . ($row['estado_civil'] == 'soltero' ? 'selected' : '') . '>Soltero</option>
                                                                <option value="casado" ' . ($row['estado_civil'] == 'casado' ? 'selected' : '') . '>Casado</option>
                                                                <option value="divorciado" ' . ($row['estado_civil'] == 'divorciado' ? 'selected' : '') . '>Divorciado</option>
                                                                <option value="viudo" ' . ($row['estado_civil'] == 'viudo' ? 'selected' : '') . '>Viudo</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-6">    
                                                        <div class="mb-3">
                                                            <label>Correo Electrónico</label>
                                                            <input type="email" name="correo" class="form-control" value="' . $row['correo'] . '">
                                                        </div>
                                                     </div>              
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" name="update" class="btn btn-primary">Guardar Cambios</button>
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>';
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
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script>
$(document).ready(function() {
    // Validar el DNI en tiempo real
    $('#dni').on('input', function() {
        var dni = $(this).val();

        if (dni.length === 8) { 
            $.ajax({
                url: 'empleado/verificar_dni.php',  // Verificar el DNI
                method: 'POST',
                data: { dni: dni },
                success: function(response) {
                    if (response === 'existe') {
                        $('#dni-msg').text('Este DNI ya está registrado');
                        $('#dni').css('border-color', 'red'); 
                    } else {
                        $('#dni-msg').text('');
                        $('#dni').css('border-color', ''); 
                    }
                }
            });
        } else {
            $('#dni-msg').text('');
            $('#dni').css('border-color', ''); 
        }
    });
    $('#form').on('submit', function(e) {
        e.preventDefault(); 

        var dni = $('#dni').val();
        $.ajax({
            url: 'empleado/verificar_dni.php', 
            method: 'POST',
            data: { dni: dni },
            success: function(response) {
                if (response === 'existe') {
                    alert('El DNI ya está registrado. No se puede guardar.');
                } else {
                    $.ajax({
                        url: 'empleado/registro_empleado.php', 
                        method: 'POST',
                        data: $('#form').serialize(), 
                        success: function(result) {
                            alert('Empleado registrado exitosamente');
                            $('#myModal').modal('hide'); 
                        },
                        error: function() {
                            alert('Hubo un error al registrar al empleado');
                        }
                    });
                }
            }
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
