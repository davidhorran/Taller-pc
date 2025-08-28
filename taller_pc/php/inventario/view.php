<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

// Búsqueda
$busqueda = $_GET['busqueda'] ?? '';

$query = "SELECT * FROM inventario WHERE activo = TRUE";

if (!empty($busqueda)) {
    $query .= " AND (nombre LIKE :busqueda OR proveedor LIKE :busqueda)";
}

$query .= " ORDER BY nombre ASC";

$stmt = $conn->prepare($query);

if (!empty($busqueda)) {
    $paramBusqueda = "%$busqueda%";
    $stmt->bindParam(':busqueda', $paramBusqueda);
}

$stmt->execute();
$piezas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcular valor total del inventario
$valor_total = 0;
foreach ($piezas as $pieza) {
    $valor_total += $pieza['cantidad'] * $pieza['precio_compra'];
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">Gestión de Inventario</h3>
                        <small class="text-muted">Valor total: $<?= number_format($valor_total, 2) ?></small>
                    </div>
                    <a href="index.php?module=inventario&action=crud" class="btn btn-primary">
                        <i class="fas fa-box-open"></i> Nueva Pieza
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Buscador -->
                    <form method="GET" class="mb-4">
                        <input type="hidden" name="module" value="inventario">
                        <input type="hidden" name="action" value="view">
                        <div class="input-group">
                            <input type="text" class="form-control" name="busqueda" 
                                   placeholder="Buscar por nombre o proveedor"
                                   value="<?= htmlspecialchars($busqueda) ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($busqueda)): ?>
                                <a href="index.php?module=inventario&action=view" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <?php if (count($piezas) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Cantidad</th>
                                        <th>Precio Compra</th>
                                        <th>Valor Total</th>
                                        <th>Proveedor</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($piezas as $pieza): ?>
                                    <tr>
                                        <td><?= $pieza['id_pieza'] ?></td>
                                        <td><?= htmlspecialchars($pieza['nombre']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $pieza['cantidad'] > 5 ? 'success' : ($pieza['cantidad'] > 0 ? 'warning' : 'danger') ?>">
                                                <?= $pieza['cantidad'] ?>
                                            </span>
                                        </td>
                                        <td>$<?= number_format($pieza['precio_compra'], 2) ?></td>
                                        <td>$<?= number_format($pieza['cantidad'] * $pieza['precio_compra'], 2) ?></td>
                                        <td><?= htmlspecialchars($pieza['proveedor'] ?? 'N/A') ?></td>
                                        <td>
                                            <a href="index.php?module=inventario&action=crud&id=<?= $pieza['id_pieza'] ?>" 
                                               class="btn btn-sm btn-warning" title="Editar">
                                               <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmarEliminacion(<?= $pieza['id_pieza'] ?>)" 
                                               class="btn btn-sm btn-danger" title="Eliminar">
                                               <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <?= empty($busqueda) ? 'No hay piezas en el inventario' : 'No se encontraron resultados' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Estás seguro de eliminar esta pieza del inventario?')) {
        window.location.href = `index.php?module=inventario&action=delete&id=${id}`;
    }
}
</script>