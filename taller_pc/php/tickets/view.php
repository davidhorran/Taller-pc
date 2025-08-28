<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

// Búsqueda
$busqueda = $_GET['busqueda'] ?? '';

$query = "SELECT t.*, r.descripcion, e.tipo_pc, e.marca, c.nombre as cliente_nombre 
          FROM tickets t 
          INNER JOIN reparaciones r ON t.id_reparacion = r.id_reparacion 
          INNER JOIN equipos e ON r.id_equipo = e.id_equipo 
          INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
          WHERE t.activo = TRUE";

if (!empty($busqueda)) {
    $query .= " AND (t.codigo_unico LIKE :busqueda OR c.nombre LIKE :busqueda OR e.tipo_pc LIKE :busqueda)";
}

$query .= " ORDER BY t.id_ticket DESC";

$stmt = $conn->prepare($query);

if (!empty($busqueda)) {
    $paramBusqueda = "%$busqueda%";
    $stmt->bindParam(':busqueda', $paramBusqueda);
}

$stmt->execute();
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Gestión de Tickets</h3>
                    <a href="index.php?module=tickets&action=crud" class="btn btn-primary">
                        <i class="fas fa-ticket-alt"></i> Nuevo Ticket
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Buscador -->
                    <form method="GET" class="mb-4">
                        <input type="hidden" name="module" value="tickets">
                        <input type="hidden" name="action" value="view">
                        <div class="input-group">
                            <input type="text" class="form-control" name="busqueda" 
                                   placeholder="Buscar por código, cliente o equipo"
                                   value="<?= htmlspecialchars($busqueda) ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($busqueda)): ?>
                                <a href="index.php?module=tickets&action=view" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <?php if (count($tickets) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Código</th>
                                        <th>Cliente</th>
                                        <th>Equipo</th>
                                        <th>Descripción Reparación</th>
                                        <th>Fecha Entrega</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tickets as $ticket): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary"><?= $ticket['codigo_unico'] ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($ticket['cliente_nombre']) ?></td>
                                        <td><?= htmlspecialchars($ticket['tipo_pc']) ?> (<?= htmlspecialchars($ticket['marca']) ?>)</td>
                                        <td><?= htmlspecialchars(substr($ticket['descripcion'], 0, 60)) ?>...</td>
                                        <td>
                                            <?= $ticket['fecha_entrega'] ? date('d/m/Y', strtotime($ticket['fecha_entrega'])) : 'Pendiente' ?>
                                        </td>
                                        <td>
                                            <a href="index.php?module=tickets&action=crud&id=<?= $ticket['id_ticket'] ?>" 
                                               class="btn btn-sm btn-warning" title="Editar">
                                               <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmarEliminacion(<?= $ticket['id_ticket'] ?>)" 
                                               class="btn btn-sm btn-danger" title="Eliminar">
                                               <i class="fas fa-trash-alt"></i>
                                            </button>
                                            <button onclick="imprimirTicket(<?= $ticket['id_ticket'] ?>)" 
                                               class="btn btn-sm btn-info" title="Imprimir">
                                               <i class="fas fa-print"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <?= empty($busqueda) ? 'No hay tickets registrados' : 'No se encontraron resultados' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Estás seguro de eliminar este ticket?')) {
        window.location.href = `index.php?module=tickets&action=delete&id=${id}`;
    }
}

function imprimirTicket(id) {
    window.open(`index.php?module=tickets&action=print&id=${id}`, '_blank');
}
</script>