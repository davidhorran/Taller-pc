<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;
$ticket = null;

// Obtener datos del ticket si es edición
if ($id) {
    $stmt = $conn->prepare("SELECT t.*, r.descripcion, r.costo, e.tipo_pc, e.marca, c.nombre as cliente_nombre 
                           FROM tickets t 
                           INNER JOIN reparaciones r ON t.id_reparacion = r.id_reparacion 
                           INNER JOIN equipos e ON r.id_equipo = e.id_equipo 
                           INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
                           WHERE t.id_ticket = ?");
    $stmt->execute([$id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Obtener reparaciones terminadas para el dropdown
$reparaciones = $conn->query("SELECT r.id_reparacion, r.descripcion, r.costo, e.tipo_pc, e.marca, c.nombre as cliente_nombre 
                             FROM reparaciones r 
                             INNER JOIN equipos e ON r.id_equipo = e.id_equipo 
                             INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
                             WHERE r.estado = 'Terminado' AND r.activo = TRUE 
                             ORDER BY r.id_reparacion DESC")->fetchAll();

// Generar código único automático si es nuevo ticket
$codigo_unico = '';
if (!$id) {
    $codigo_unico = 'TK' . strtoupper(uniqid());
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reparacion = $_POST['id_reparacion'];
    $fecha_entrega = $_POST['fecha_entrega'];
    $codigo_unico = $_POST['codigo_unico'];
    
    try {
        if ($id) {
            // Actualizar
            $stmt = $conn->prepare("UPDATE tickets SET id_reparacion = ?, fecha_entrega = ? WHERE id_ticket = ?");
            $stmt->execute([$id_reparacion, $fecha_entrega, $id]);
            $mensaje = "Ticket actualizado correctamente";
        } else {
            // Crear nuevo
            $stmt = $conn->prepare("INSERT INTO tickets (id_reparacion, codigo_unico, fecha_entrega, activo) VALUES (?, ?, ?, TRUE)");
            $stmt->execute([$id_reparacion, $codigo_unico, $fecha_entrega]);
            $mensaje = "Ticket creado correctamente";
        }
        
        header("Location: index.php?module=tickets&action=view");
        exit();
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3><?= $id ? 'Editar Ticket' : 'Nuevo Ticket' ?></h3>
                </div>
                
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Reparación *</label>
                            <select name="id_reparacion" class="form-select" required>
                                <option value="">-- Seleccionar reparación terminada --</option>
                                <?php foreach ($reparaciones as $reparacion): ?>
                                <option value="<?= $reparacion['id_reparacion'] ?>" 
                                    <?= ($ticket['id_reparacion'] ?? '') == $reparacion['id_reparacion'] ? 'selected' : '' ?>
                                    data-costo="<?= $reparacion['costo'] ?>">
                                    <?= htmlspecialchars($reparacion['cliente_nombre']) ?> - 
                                    <?= htmlspecialchars($reparacion['tipo_pc']) ?> - 
                                    $<?= number_format($reparacion['costo'], 2) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Solo se muestran reparaciones con estado "Terminado"</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Código Único</label>
                            <input type="text" class="form-control" name="codigo_unico" 
                                   value="<?= $ticket['codigo_unico'] ?? $codigo_unico ?>" 
                                   readonly style="background-color: #f8f9fa;">
                            <small class="text-muted">Código generado automáticamente</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Fecha de Entrega *</label>
                            <input type="date" class="form-control" name="fecha_entrega" 
                                   value="<?= $ticket['fecha_entrega'] ?? date('Y-m-d') ?>" required>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?module=tickets&action=view" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?= $id ? 'Actualizar' : 'Generar Ticket' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>