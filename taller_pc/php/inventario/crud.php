<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;
$pieza = null;

// Obtener datos de la pieza si es edición
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM inventario WHERE id_pieza = ?");
    $stmt->execute([$id]);
    $pieza = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $precio_compra = $_POST['precio_compra'];
    $proveedor = $_POST['proveedor'];
    
    try {
        if ($id) {
            // Actualizar
            $stmt = $conn->prepare("UPDATE inventario SET nombre = ?, cantidad = ?, precio_compra = ?, proveedor = ? WHERE id_pieza = ?");
            $stmt->execute([$nombre, $cantidad, $precio_compra, $proveedor, $id]);
            $mensaje = "Pieza actualizada correctamente";
        } else {
            // Crear nueva
            $stmt = $conn->prepare("INSERT INTO inventario (nombre, cantidad, precio_compra, proveedor, activo) VALUES (?, ?, ?, ?, TRUE)");
            $stmt->execute([$nombre, $cantidad, $precio_compra, $proveedor]);
            $mensaje = "Pieza agregada al inventario correctamente";
        }
        
        header("Location: index.php?module=inventario&action=view");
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
                    <h3><?= $id ? 'Editar Pieza' : 'Agregar Nueva Pieza' ?></h3>
                </div>
                
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre de la Pieza *</label>
                            <input type="text" class="form-control" name="nombre" 
                                   value="<?= htmlspecialchars($pieza['nombre'] ?? '') ?>" 
                                   placeholder="Ej: RAM 8GB DDR4, Disco SSD 500GB" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Cantidad *</label>
                                    <input type="number" class="form-control" name="cantidad" min="0"
                                           value="<?= $pieza['cantidad'] ?? 0 ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Precio de Compra *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" name="precio_compra" 
                                               step="0.01" min="0" 
                                               value="<?= $pieza['precio_compra'] ?? 0 ?>" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Proveedor</label>
                            <input type="text" class="form-control" name="proveedor" 
                                   value="<?= htmlspecialchars($pieza['proveedor'] ?? '') ?>" 
                                   placeholder="Ej: Distribuidora Tec, Mayoreo Components">
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php?module=inventario&action=view" class="btn btn-secondary">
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