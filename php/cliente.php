
    <link rel="stylesheet" href="../css/empleado.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <div class="container">
        <div class="container mt-0 mb-0">
            <div class="form-row">
                <div class="form-group col-md-6 mb-0">
                </div>
                <div class="form-group col-md-3  mb-0">
                    <a href="cliente/exportar_pnatural.php" class="btn btn-success">
                      <i class="fas fa-file-excel"></i> Exp. Persona Natural
                    </a>
                 </div>
                <div class="form-group col-md-3  mb-0">
                    <a href="cliente/exportar_pjuridica.php" class="btn btn-success">
                      <i class="fas fa-file-excel"></i> Exp. Persona Juridica
                    </a>
                </div>
            </div>    
        </div> 
        <div class="container mt-3">
            <div class="form-container">
            <h4 class="titulo mb-4"><i class="fas fa-clipboard-list" style="color: #17a2b8;"></i>Lista de Cliente</h4>
             <div class="form-row">
                <div class="form-group col-md-6 mb-0">
                    <form action="" method="GET">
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
                                        placeholder="Ingrese nombre, apellido o DNI">
                                </div>
                        </div>
                        <div class="form-group col-md-2">
                            <button type="submit" class="btn btn-primary"> Buscar
                            </button>
                        </div>
                        </div>
                    </form>
                </div>
                <div class="form-group col-md-6 mb-0">
                    <form action="" method="GET">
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
                                        placeholder="Ingrese razon social o RUC">
                                </div>
                        </div>
                        <div class="form-group col-md-2">
                            <button type="submit" class="btn btn-primary"> Buscar
                            </button>
                        </div>
                        </div>
                    </form>
                </div>
                <div class="form-group col-md-6 mb-0">
                    <div class="table-table-responsive mx-n1 px-1 scrollbar">
                        <table class="table fs-9 mb-0 border-top border-translucent table-hover">
                            <thead>
                                <tr>
                                    <th>Nombres</th>
                                    <th>Apellidos</th>
                                    <th>DNI</th>
                                    <th>Acc.</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            include("conexion_bd.php");
                            $searchQuery = "";
                            if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                                $searchQuery = mysqli_real_escape_string($conexion, $_GET['buscar']);
                            }
                            if ($searchQuery) {
                                $query = "SELECT * FROM cliente_natural WHERE 
                                            nombres LIKE '%$searchQuery%' OR 
                                            apellidos LIKE '%$searchQuery%' OR 
                                            dni LIKE '%$searchQuery%'";
                            } else {
                                $query = "SELECT * FROM cliente_natural";
                            }

                            $result = mysqli_query($conexion, $query);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $row['nombres'] . "</td>";
                                    echo "<td>" . $row['apellidos'] . "</td>";
                                    echo "<td>" . $row['dni'] . "</td>";
                                    echo "<td>
                                        <a href='proveedor/editar_proveedor.php?id=" . urlencode($row['id_cliente_natural']) . "' class='btn btn-warning btn-sm me-3'>
                                            <i class='fas fa-edit'></i>
                                        </a> 
                                        <a href='proveedor/eliminar_proveedor.php?id=" . urlencode($row['id_cliente_natural']) . "' class='btn btn-danger btn-sm'>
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
                </div>
                <div class="form-group col-md-6 mb-0">
                <div class="table-table-responsive mx-n1 px-1 scrollbar">
                        <table class="table fs-9 mb-0 border-top border-translucent table-hover">
                            <thead>
                                <tr>
                                    <th>Razon Social</th>
                                    <th>Ruc</th>
                                    <th>Representante</th>
                                    <th>Acc.</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            include("conexion_bd.php");
                            $searchQuery = "";
                            if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                                $searchQuery = mysqli_real_escape_string($conexion, $_GET['buscar']);
                            }
                            if ($searchQuery) {
                                $query = "SELECT * FROM cliente_juridica WHERE 
                                           razon_social LIKE '%$searchQuery%' OR 
                                            ruc LIKE '%$searchQuery%'";
                            } else {
                                $query = "SELECT * FROM cliente_juridica";
                            }

                            $result = mysqli_query($conexion, $query);

                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>" . $row['razon_social'] . "</td>";
                                    echo "<td>" . $row['ruc'] . "</td>";
                                    echo "<td>" . $row['representante'] . "</td>";
                                    echo "<td>
                                        <a href='proveedor/editar_proveedor.php?id=" . urlencode($row['id_cliente_juridica']) . "' class='btn btn-warning btn-sm me-2'>
                                            <i class='fas fa-edit'></i>
                                        </a> 
                                        <a href='proveedor/eliminar_proveedor.php?id=" . urlencode($row['id_cliente_juridica']) . "' class='btn btn-danger btn-sm'>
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
                </div>
              </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>