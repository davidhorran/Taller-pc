<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;
$equipo = null;

// Obtener datos del equipo si es edición
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM equipos WHERE id_equipo = ?");
    $stmt->execute([$id]);
    $equipo = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Obtener clientes para el dropdown
$clientes = $conn->query("SELECT id_cliente, nombre FROM clientes WHERE activo = TRUE ORDER BY nombre")->fetchAll();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cliente = $_POST['id_cliente'] ?: null;
    $tipo_pc = $_POST['tipo_pc'];
    $marca = $_POST['marca'];
    $problema = $_POST['problema'];
    
    try {
        if ($id) {
            // Actualizar
            $stmt = $conn->prepare("UPDATE equipos SET id_cliente = ?, tipo_pc = ?, marca = ?, problema = ? WHERE id_equipo = ?");
            $stmt->execute([$id_cliente, $tipo_pc, $marca, $problema, $id]);
            $mensaje = "Equipo actualizado correctamente";
        } else {
            // Crear nuevo
            $stmt = $conn->prepare("INSERT INTO equipos (id_cliente, tipo_pc, marca, problema, fecha_ingreso, activo) VALUES (?, ?, ?, ?, CURDATE(), TRUE)");
            $stmt->execute([$id_cliente, $tipo_pc, $marca, $problema]);
            $mensaje = "Equipo registrado correctamente";
        }
        
        header("Location: index.php?module=equipos&action=view");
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
                    <h3><?= $id ? 'Editar Equipo' : 'Registrar Nuevo Equipo' ?></h3>
                </div>
                
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Cliente (opcional)</label>
                            <select name="id_cliente" class="form-select">
                                <option value="">-- Seleccionar cliente --</option>
                                <?php foreach ($clientes as $cliente): ?>
                                <option value="<?= $cliente['id_cliente'] ?>" 
                                    <?= ($equipo['id_cliente'] ?? '') == $cliente['id_cliente'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cliente['nombre']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de PC *</label>
                            <input type="text" class="form-control" name="tipo_pc" 
                                   value="<?= htmlspecialchars($equipo['tipo_pc'] ?? '') ?>" 
                                   placeholder="Ej: Laptop, Desktop, All-in-One" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Marca</label>
                            <input type="text" class="form-control" name="marca" 
                                   value="<?= htmlspecialchars($equipo['marca'] ?? '') ?>" 
                                   placeholder="Ej: HP, Dell, Lenovo">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Problema/Descripción *</label>
                            <textarea class="form-control" name="problema" rows="4" required
                                      placeholder="Describa el problema o servicio requerido"><?= htmlspecialchars($equipo['problema'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?module=equipos&action=view" class="btn btn-secondary">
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