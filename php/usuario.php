
    <link rel="stylesheet" href="../css/empleado.css">
    <title>Registro de Usuarios</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <div class="container mt-3">
        <div class="form-container">
            <form action="usuario/registro-usuario.php" method="POST" id="form">
                <h4 class="titulo mb-4" ><i class="fas fa-user-tie" style="color: #17a2b8;"></i>Gestión de Usuarios</h4>
                <br>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="nombres">Nombre completo</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="usuario">Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="password">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="id_cargo">Cargo</label>
                        <select class="form-control" id="id_cargo" name="id_cargo" required>
                            <option value="">Selecciona un cargo</option>
                            <?php
                            include("conexion_bd.php");
                            $query = "SELECT id_cargo, nombre_cargo FROM cargo";
                            $result = mysqli_query($conexion, $query);

                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='" . $row['id_cargo'] . "'>" . htmlspecialchars($row['nombre_cargo']) . "</option>";
                                }
                            } else {
                                echo "<option value=''>Error al cargar cargos</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="fecha_registro">Fecha de Registro</label>
                        <input type="date" class="form-control" id="fecha_registro" name="fecha_registro" required>
                    </div>
                    <div class="form-group col-md-2  text-center">
                        <button id="submit-button" type="submit" class="btn btn-primary" name="btn_registrarEmp" value="registrar empleado">Registrar</button>
                    </div> 
                    <div class="form-group col-md-2  text-center">
                         <button type="reset" class="btn btn-secondary" value="cancelar empleados">Cancelar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container mt-3">
        <div class="form-container">
        <form action="" method="GET">
           <h4 class="titulo mb-4"><i class="fas fa-clipboard-list" style="color: #17a2b8;"></i>Lista de Usuarios</h4>
            <div class="form-row">
            <div class="form-group col-md-8">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                        <input 
                            type="text"
                            class="form-control" 
                            id="buscar" 
                            name="buscar" 
                            placeholder="Ingrese nombre de usuario">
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
                    <th class="sort white-space-nowrap align-middle desc " scope="col">Nombres</th>
                    <th class="sort white-space-nowrap align-middle desc " scope="col">Usuario</th>
                    <th class="sort white-space-nowrap align-middle desc " scope="col">Contraseña</th> 
                    <th class="sort white-space-nowrap align-middle desc " scope="col">Cargo</th>
                    <th class="sort white-space-nowrap align-middle desc " scope="col">Fecha de Registro</th>
                    <th class="sort white-space-nowrap align-middle desc " scope="col">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php
            include("conexion_bd.php");

            $searchQuery = "";
            if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                $searchQuery = mysqli_real_escape_string($conexion, $_GET['buscar']);
            }

            // Usar una consulta preparada para mayor seguridad
            if ($searchQuery) {
                $query = "SELECT * FROM usuario WHERE usuario LIKE ?";
                $stmt = $conexion->prepare($query);
                $searchTerm = "%" . $searchQuery . "%";
                $stmt->bind_param("s", $searchTerm);
            } else {
                $query = "SELECT * FROM usuario";
                $stmt = $conexion->prepare($query);
            }

            $stmt->execute();
            $result = $stmt->get_result();

            // Verificar si la consulta devuelve resultados
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $cargo = ($row['id_cargo'] == 1) ? "Admin" : "Vendedor";
                    $fecha_registro = date('d-m-Y', strtotime($row['fecha_registro'])); 
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['nombres']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['usuario']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['password']) . "</td>";
                    echo "<td>" . htmlspecialchars($cargo) . "</td>";
                    echo "<td>" . htmlspecialchars($fecha_registro) . "</td>";
                    echo "<td>
                            <a href='usuario/editar-usuario.php?id=" . $row['id_usuario'] . "' class='btn btn-warning btn-sm'>
                                <i class='fas fa-edit'></i>
                            </a> 
                            <a href='usuario/eliminar-usuario.php?id=" . $row['id_usuario'] . "' class='btn btn-danger btn-sm'>
                                <i class='fas fa-trash'></i>
                            </a>
                        </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='10' class='text-center'>No se encontraron resultados</td></tr>";
            }

            // Cerrar la conexión preparada
            $stmt->close();
            ?>
            </tbody>
              </table>
        </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>