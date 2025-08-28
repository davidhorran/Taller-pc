<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

// Búsqueda
$busqueda = $_GET['busqueda'] ?? '';
$estado = $_GET['estado'] ?? '';

$query = "SELECT r.*, e.tipo_pc, e.marca, c.nombre as cliente_nombre 
          FROM reparaciones r 
          INNER JOIN equipos e ON r.id_equipo = e.id_equipo 
          INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
          WHERE r.activo = TRUE";

if (!empty($busqueda)) {
    $query .= " AND (e.tipo_pc LIKE :busqueda OR e.marca LIKE :busqueda OR c.nombre LIKE :busqueda OR r.descripcion LIKE :busqueda)";
}

if (!empty($estado) && in_array($estado, ['En espera', 'En reparación', 'Terminado'])) {
    $query .= " AND r.estado = :estado";
}

$query .= " ORDER BY r.id_reparacion DESC";

$stmt = $conn->prepare($query);

if (!empty($busqueda)) {
    $paramBusqueda = "%$busqueda%";
    $stmt->bindParam(':busqueda', $paramBusqueda);
}

if (!empty($estado)) {
    $stmt->bindParam(':estado', $estado);
}

$stmt->execute();
$reparaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contadores por estado
$contadores = [
    'Total' => count($reparaciones),
    'En espera' => 0,
    'En reparación' => 0,
    'Terminado' => 0
];

foreach ($reparaciones as $rep) {
    $contadores[$rep['estado']]++;
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">Gestión de Reparaciones</h3>
                        <small class="text-muted">
                            Total: <?= $contadores['Total'] ?> | 
                            Espera: <span class="badge bg-secondary"><?= $contadores['En espera'] ?></span> | 
                            Reparación: <span class="badge bg-warning"><?= $contadores['En reparación'] ?></span> | 
                            Terminado: <span class="badge bg-success"><?= $contadores['Terminado'] ?></span>
                        </small>
                    </div>
                    <a href="index.php?module=reparaciones&action=crud" class="btn btn-primary">
                        <i class="fas fa-tools"></i> Nueva Reparación
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Filtros -->
                    <form method="GET" class="mb-4">
                        <input type="hidden" name="module" value="reparaciones">
                        <input type="hidden" name="action" value="view">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="busqueda" 
                                       placeholder="Buscar por equipo, cliente o descripción"
                                       value="<?= htmlspecialchars($busqueda) ?>">
                            </div>
                            <div class="col-md-4">
                                <select name="estado" class="form-select">
                                    <option value="">Todos los estados</option>
                                    <option value="En espera" <?= $estado == 'En espera' ? 'selected' : '' ?>>En espera</option>
                                    <option value="En reparación" <?= $estado == 'En reparación' ? 'selected' : '' ?>>En reparación</option>
                                    <option value="Terminado" <?= $estado == 'Terminado' ? 'selected' : '' ?>>Terminado</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </form>

                    <?php if (count($reparaciones) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Equipo</th>
                                        <th>Descripción</th>
                                        <th>Costo</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reparaciones as $reparacion): ?>
                                    <tr>
                                        <td><?= $reparacion['id_reparacion'] ?></td>
                                        <td><?= htmlspecialchars($reparacion['cliente_nombre']) ?></td>
                                        <td><?= htmlspecialchars($reparacion['tipo_pc']) ?> (<?= htmlspecialchars($reparacion['marca']) ?>)</td>
                                        <td><?= htmlspecialchars(substr($reparacion['descripcion'], 0, 50)) ?>...</td>
                                        <td>$<?= number_format($reparacion['costo'], 2) ?></td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $reparacion['estado'] == 'Terminado' ? 'success' : 
                                                ($reparacion['estado'] == 'En reparación' ? 'warning' : 'secondary')
                                            ?>">
                                                <?= $reparacion['estado'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="index.php?module=reparaciones&action=crud&id=<?= $reparacion['id_reparacion'] ?>" 
                                               class="btn btn-sm btn-warning" title="Editar">
                                               <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmarEliminacion(<?= $reparacion['id_reparacion'] ?>)" 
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
                            <?= empty($busqueda) && empty($estado) ? 'No hay reparaciones registradas' : 'No se encontraron resultados' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Estás seguro de eliminar esta reparación?')) {
        window.location.href = `index.php?module=reparaciones&action=delete&id=${id}`;
    }
}
</script>