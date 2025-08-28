<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

// 1. Capturar búsqueda (si existe)
$busqueda = $_GET['busqueda'] ?? '';

// 2. Consulta con filtro (segura con prepared statements)
$query = "SELECT * FROM clientes WHERE activo = TRUE";

if (!empty($busqueda)) {
    $query .= " AND (nombre LIKE :busqueda OR telefono LIKE :busqueda OR email LIKE :busqueda)";
}

$query .= " ORDER BY nombre ASC";

$stmt = $conn->prepare($query);

if (!empty($busqueda)) {
    $paramBusqueda = "%$busqueda%";
    $stmt->bindParam(':busqueda', $paramBusqueda);
}

$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Listado de Clientes</h3>
                    <a href="index.php?module=clientes&action=crud" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Cliente
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- ========== BARRA DE BÚSQUEDA ========== -->
                    <form method="GET" class="mb-4">
                        <input type="hidden" name="module" value="clientes">
                        <input type="hidden" name="action" value="view">
                        <div class="input-group">
                            <input type="text" class="form-control" 
                                   name="busqueda" 
                                   placeholder="Buscar por nombre, teléfono o email"
                                   value="<?= htmlspecialchars($busqueda) ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <?php if (!empty($busqueda)): ?>
                                <a href="index.php?module=clientes&action=view" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Limpiar
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                    <!-- ========== FIN BUSCADOR ========== -->

                    <?php if (count($clientes) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Teléfono</th>
                                        <th>Email</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($clientes as $cliente): ?>
                                    <tr>
                                        <td><?= $cliente['id_cliente'] ?></td>
                                        <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                                        <td><?= htmlspecialchars($cliente['telefono']) ?></td>
                                        <td><?= htmlspecialchars($cliente['email']) ?></td>
                                        <td>
                                            <a href="index.php?module=clientes&action=crud&id=<?= $cliente['id_cliente'] ?>" 
                                               class="btn btn-sm btn-warning" title="Editar">
                                               <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmarEliminacion(<?= $cliente['id_cliente'] ?>)" 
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
                            <?= empty($busqueda) ? 'No hay clientes registrados' : 'No se encontraron resultados' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmarEliminacion(id) {
    if (confirm('¿Estás seguro de eliminar este cliente? (Borrado lógico)')) {
        window.location.href = `index.php?module=clientes&action=delete&id=${id}`;
    }
}
</script>