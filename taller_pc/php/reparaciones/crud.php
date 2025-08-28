<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;
$reparacion = null;

// Obtener datos de la reparación si es edición
if ($id) {
    $stmt = $conn->prepare("SELECT r.*, e.tipo_pc, e.marca, c.nombre as cliente_nombre 
                           FROM reparaciones r 
                           INNER JOIN equipos e ON r.id_equipo = e.id_equipo 
                           INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
                           WHERE r.id_reparacion = ?");
    $stmt->execute([$id]);
    $reparacion = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Obtener equipos para el dropdown
$equipos = $conn->query("SELECT e.id_equipo, e.tipo_pc, e.marca, c.nombre as cliente_nombre 
                        FROM equipos e 
                        INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
                        WHERE e.activo = TRUE 
                        ORDER BY c.nombre, e.tipo_pc")->fetchAll();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_equipo = $_POST['id_equipo'];
    $descripcion = $_POST['descripcion'];
    $costo = $_POST['costo'];
    $estado = $_POST['estado'];
    
    try {
        if ($id) {
            // Actualizar
            $stmt = $conn->prepare("UPDATE reparaciones SET id_equipo = ?, descripcion = ?, costo = ?, estado = ? WHERE id_reparacion = ?");
            $stmt->execute([$id_equipo, $descripcion, $costo, $estado, $id]);
            $mensaje = "Reparación actualizada correctamente";
        } else {
            // Crear nueva
            $stmt = $conn->prepare("INSERT INTO reparaciones (id_equipo, descripcion, costo, estado, activo) VALUES (?, ?, ?, ?, TRUE)");
            $stmt->execute([$id_equipo, $descripcion, $costo, $estado]);
            $mensaje = "Reparación registrada correctamente";
        }
        
        header("Location: index.php?module=reparaciones&action=view");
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
                    <h3><?= $id ? 'Editar Reparación' : 'Nueva Reparación' ?></h3>
                </div>
                
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Equipo a Reparar *</label>
                            <select name="id_equipo" class="form-select" required>
                                <option value="">-- Seleccionar equipo --</option>
                                <?php foreach ($equipos as $equipo): ?>
                                <option value="<?= $equipo['id_equipo'] ?>" 
                                    <?= ($reparacion['id_equipo'] ?? '') == $equipo['id_equipo'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($equipo['cliente_nombre']) ?> - 
                                    <?= htmlspecialchars($equipo['tipo_pc']) ?> (<?= htmlspecialchars($equipo['marca']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Descripción del Problema/Reparación *</label>
                            <textarea class="form-control" name="descripcion" rows="4" required
                                      placeholder="Describa el problema y la reparación a realizar"><?= htmlspecialchars($reparacion['descripcion'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Costo Estimado *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" name="costo" 
                                               step="0.01" min="0" 
                                               value="<?= $reparacion['costo'] ?? 0 ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Estado *</label>
                                    <select name="estado" class="form-select" required>
                                        <option value="En espera" <?= ($reparacion['estado'] ?? '') == 'En espera' ? 'selected' : '' ?>>En espera</option>
                                        <option value="En reparación" <?= ($reparacion['estado'] ?? '') == 'En reparación' ? 'selected' : '' ?>>En reparación</option>
                                        <option value="Terminado" <?= ($reparacion['estado'] ?? '') == 'Terminado' ? 'selected' : '' ?>>Terminado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?module=reparaciones&action=view" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?= $id ? 'Actualizar' : 'Guardar' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>