<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

// Búsqueda
$busqueda = $_GET['busqueda'] ?? '';

$query = "SELECT e.*, c.nombre as cliente_nombre 
          FROM equipos e 
          LEFT JOIN clientes c ON e.id_cliente = c.id_cliente 
          WHERE e.activo = TRUE";

if (!empty($busqueda)) {
    $query .= " AND (e.tipo_pc LIKE :busqueda OR e.marca LIKE :busqueda OR e.problema LIKE :busqueda OR c.nombre LIKE :busqueda)";
}

$query .= " ORDER BY e.fecha_ingreso DESC";

$stmt = $conn->prepare($query);

if (!empty($busqueda)) {
    $paramBusqueda = "%$busqueda%";
    $stmt->bindParam(':busqueda', $paramBusqueda);
}

$stmt->execute();
$equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Gestión de Equipos</h3>
                    <a href="index.php?module=equipos&action=crud" class="btn btn-primary">
                        <i class="fas fa-laptop-medical"></i> Nuevo Equipo
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Buscador -->
                    <form method="GET" class="mb-4">
                        <input type="hidden" name="module" value="equipos">
                        <input type="hidden" name="action" value="view">
                        <div class="input-group">
                            <input type="text" class="form-control" name="busqueda" 
                                   placeholder="Buscar por tipo, marca, problema o cliente"
                                   value="<?= htmlspecialchars($busqueda) ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($busqueda)): ?>
                                <a href="index.php?module=equipos&action=view" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <?php if (count($equipos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Cliente</th>
                                        <th>Tipo PC</th>
                                        <th>Marca</th>
                                        <th>Problema</th>
                                        <th>Fecha Ingreso</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($equipos as $equipo): ?>
                                    <tr>
                                        <td><?= $equipo['id_equipo'] ?></td>
                                        <td><?= htmlspecialchars($equipo['cliente_nombre'] ?? 'Sin cliente') ?></td>
                                        <td><?= htmlspecialchars($equipo['tipo_pc']) ?></td>
                                        <td><?= htmlspecialchars($equipo['marca']) ?></td>
                                        <td><?= htmlspecialchars(substr($equipo['problema'], 0, 50)) ?>...</td>
                                        <td><?= $equipo['fecha_ingreso'] ?></td>
                                        <td>
                                            <a href="index.php?module=equipos&action=crud&id=<?= $equipo['id_equipo'] ?>" 
                                               class="btn btn-sm btn-warning" title="Editar">
                                               <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmarEliminacion(<?= $equipo['id_equipo'] ?>)" 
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
                            <?= empty($busqueda) ? 'No hay equipos registrados' : 'No se encontraron resultados' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Estás seguro de eliminar este equipo? (Borrado lógico)')) {
        window.location.href = `index.php?module=equipos&action=delete&id=${id}`;
    }
}
</script>