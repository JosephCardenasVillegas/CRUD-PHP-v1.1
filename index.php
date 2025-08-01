<?php include 'database.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>



<body>


<div class="container mt-5">
    <h1>Lista de Productos</h1>
    
    <!-- Barra de Búsqueda -->
    <form method="GET" action="" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o descripción" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <!-- Tabla de productos (código existente) -->
    <table class="table">
        <!-- ... -->
    </table>
</div>


    <div class="container mt-5">
        <h1>Lista de Productos</h1>
        <a href="create.php" class="btn btn-primary mb-3">Nuevo Producto</a>
        
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM productos";
                $result = $conn->query($sql);
                
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['nombre']}</td>
                            <td>\${$row['precio']}</td>
                            <td>{$row['stock']}</td>
                            <td>
                                <a href='edit.php?id={$row['id']}' class='btn btn-warning'>Editar</a>
                                <a href='delete.php?id={$row['id']}' class='btn btn-danger' onclick='return confirm(\"¿Eliminar?\")'>Eliminar</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>





<?php
include 'database.php';

// Obtener término de búsqueda (sanitizado)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Consulta base
if (!empty($search)) {
    // 👇 Prepared Statement para búsqueda
    $stmt = $conn->prepare("SELECT * FROM productos WHERE nombre LIKE ? OR descripcion LIKE ?");
    $search_term = "%" . $search . "%";  // Agrega wildcards para búsqueda parcial
    $stmt->bind_param("ss", $search_term, $search_term); // "ss" = dos strings
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Si no hay búsqueda, traer todos los registros
    $result = $conn->query("SELECT * FROM productos");
}

// Mostrar resultados en la tabla
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>\${$row['precio']}</td>
                <td>{$row['stock']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn btn-warning'>Editar</a>
                    <a href='delete.php?id={$row['id']}' class='btn btn-danger' onclick='return confirm(\"¿Eliminar?\")'>Eliminar</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No se encontraron resultados.</td></tr>";
}
?>

</body>
</html>