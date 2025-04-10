<?php
include("conexion_bd.php");

// Procesar la venta si se ha enviado el formulario
if (isset($_POST['btn_vender']) && isset($_POST['productos']) && is_array($_POST['productos'])) {
    foreach ($_POST['productos'] as $producto_id => $cantidad_vendida) {
        $producto_id = (int)$producto_id;
        $cantidad_vendida = (int)$cantidad_vendida;

        $query = "SELECT * FROM producto WHERE id_producto = $producto_id";
        $result = mysqli_query($conexion, $query);
        $producto = mysqli_fetch_assoc($result);

        if ($producto && $producto['cantidad'] >= $cantidad_vendida) {
            $nuevo_stock = $producto['cantidad'] - $cantidad_vendida;
            $precio_total = $producto['precio'] * $cantidad_vendida;

            $update_query = "UPDATE producto SET cantidad = $nuevo_stock WHERE id_producto = $producto_id";
            mysqli_query($conexion, $update_query);

            $fecha_venta = $_POST['fecha_venta'] ?? date('Y-m-d H:i:s');
            $insert_venta_query = "INSERT INTO ventas (id_producto, cantidad, precio_total, fecha_venta) 
                                   VALUES ($producto_id, $cantidad_vendida, $precio_total, '$fecha_venta')";
            mysqli_query($conexion, $insert_venta_query);
        } else {
            echo '<div class="alert alert-danger">No hay suficiente stock para el producto.</div>';
        }
    }

    header("Location: venta.php?success=1");
    exit();
}

// Obtener productos usando el procedimiento almacenado
$productos_query = "CALL sp_ordenarProductosPorNombre()";
$productos_result = mysqli_query($conexion, $productos_query);

$productos = [];
if ($productos_result) {
    while ($row = mysqli_fetch_assoc($productos_result)) {
        $productos[] = $row;
    }
    mysqli_next_result($conexion); // Liberar el resultado
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta</title>
    <link rel="stylesheet" href="../css/empleado.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <style>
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
    </style>
</head>
<body>
<div class="container">
    <div class="form-container mt-3">
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert alert-success">Venta realizada con éxito. Se ha generado la boleta.</div>
        <?php endif; ?>
        <form action="venta.php" method="POST" id="form-venta">
            <h4 class="titulo mb-4"><i class="fas fa-shopping-cart" style="color: #17a2b8;"></i>Realizar Venta</h4>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="tipo_cliente">Tipo de Cliente</label>
                    <select class="form-control" id="tipo_cliente" name="tipo_cliente" required>
                        <option value="" disabled selected>Seleccione tipo</option>
                        <option value="natural">Persona Natural</option>
                        <option value="juridica">Persona Jurídica</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="fecha_venta">Fecha de venta</label>
                    <input type="date" class="form-control" id="fecha_venta" name="fecha_venta" required>
                </div>
            </div>

            <!-- Persona Natural -->
            <div class="form-row" id="campos_natural" style="display: none;">
                <div class="form-group col-md-4">
                    <label for="nombre_cliente">Nombres</label>
                    <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente">
                </div>
                <div class="form-group col-md-4">
                    <label for="apellido_cliente">Apellidos</label>
                    <input type="text" class="form-control" id="apellido_cliente" name="apellido_cliente">
                </div>
                <div class="form-group col-md-4">
                    <label for="dni_cliente">DNI</label>
                    <input type="text" class="form-control" id="dni_cliente" name="dni_cliente" maxlength="8">
                </div>
            </div>

            <!-- Persona Jurídica -->
            <div class="form-row" id="campos_juridica" style="display: none;">
                <div class="form-group col-md-6">
                    <label for="razon_social">Razón Social</label>
                    <input type="text" class="form-control" id="razon_social" name="razon_social">
                </div>
                <div class="form-group col-md-6">
                    <label for="ruc">RUC</label>
                    <input type="text" class="form-control" id="ruc" name="ruc" maxlength="11">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-7">
                    <label for="id_producto">Producto</label>
                    <select class="form-control" id="id_producto" name="id_producto">
                        <option value="">Seleccione un producto</option>
                        <?php foreach ($productos as $producto) {
                            $sin_stock = $producto['cantidad'] <= 0;
                        ?>
                        <option value="<?php echo $producto['id_producto']; ?>" data-precio="<?php echo $producto['precio']; ?>" <?php echo $sin_stock ? 'disabled' : ''; ?>>
                            <?php echo $producto['nombre']; ?> - Marca: <?php echo $producto['marca']; ?> - Precio: S/ <?php echo number_format($producto['precio'], 2); ?> - Stock: <?php echo $producto['cantidad']; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="cantidad">Cantidad</label>
                    <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" max="100">
                </div>
                <div class="form-group col-md-2 text-center">
                    <label style="color:rgb(255, 255, 255);">......</label>
                    <button type="button" id="agregarProducto" class="btn btn-primary">Agr. Producto</button>
                </div>
            </div>

            <hr style="border-top: 2px solid #ef8a31; margin-bottom: 20px;">
            <h4 class="titulo mb-4"><i class="fas fa-plus-square" style="color: #17a2b8;"></i> <i class="fas fa-box" style="color: #17a2b8;"></i>Productos Agregados</h4>
            <table id="tablaProductos" class="table table-hover table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <div class="form-group">
                <h4>Total: <span id="totalVenta">S/ 0.00</span></h4>
            </div>
            <button type="submit" class="btn btn-success" name="btn_vender" id="btn_vender">Finalizar Venta</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    $('#tipo_cliente').on('change', function () {
        const tipo = $(this).val();
        $('#campos_natural, #campos_juridica').hide();
        if (tipo === 'natural') $('#campos_natural').show();
        else if (tipo === 'juridica') $('#campos_juridica').show();
    });

    let productosAgregados = [];
    let totalVenta = 0;

    $('#agregarProducto').click(function () {
        const productoId = $('#id_producto').val();
        const cantidad = parseInt($('#cantidad').val());
        const precioUnitario = parseFloat($("#id_producto option:selected").data('precio'));
        const nombreProducto = $("#id_producto option:selected").text();

        const stockMatch = nombreProducto.match(/Stock: (\d+)/);
        const stockDisponible = stockMatch ? parseInt(stockMatch[1]) : 0;

        if (!productoId || cantidad <= 0) {
            alert("Seleccione un producto válido y cantidad mayor a 0.");
            return;
        }

        if (cantidad > stockDisponible) {
            alert("No hay suficiente stock disponible.");
            return;
        }

        const yaExiste = productosAgregados.some(p => p.id == productoId);
        if (yaExiste) {
            alert("Este producto ya fue agregado. Elimínalo para cambiar la cantidad.");
            return;
        }

        const total = cantidad * precioUnitario;
        productosAgregados.push({ id: productoId, cantidad });

        const fila = `
            <tr>
                <td>${nombreProducto}</td>
                <td>${cantidad}</td>
                <td>S/ ${precioUnitario.toFixed(2)}</td>
                <td>S/ ${total.toFixed(2)}</td>
                <td><button type="button" class="btn btn-danger btn-sm eliminar-producto" data-id="${productoId}" data-total="${total}">Eliminar</button></td>
            </tr>
        `;
        $('#tablaProductos tbody').append(fila);
        totalVenta += total;
        $('#totalVenta').text(`S/ ${totalVenta.toFixed(2)}`);
        $('#id_producto').val('');
        $('#cantidad').val('');
    });

    $(document).on('click', '.eliminar-producto', function () {
        const id = $(this).data('id');
        const total = $(this).data('total');
        productosAgregados = productosAgregados.filter(p => p.id != id);
        totalVenta -= total;
        $('#totalVenta').text(`S/ ${totalVenta.toFixed(2)}`);
        $(this).closest('tr').remove();
    });

    $('#form-venta').on('submit', function (e) {
        if (productosAgregados.length === 0) {
            alert('Debe agregar al menos un producto.');
            e.preventDefault();
            return false;
        }

        productosAgregados.forEach(producto => {
            $('<input>').attr({
                type: 'hidden',
                name: `productos[${producto.id}]`,
                value: producto.cantidad
            }).appendTo(this);
        });
    });
});
</script>
</body>
</html>
