<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;
$cliente = null;

// Si hay ID, es edición - obtener datos del cliente
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    
    try {
        if ($id) {
            // Actualizar cliente existente
            $stmt = $conn->prepare("UPDATE clientes SET nombre = ?, telefono = ?, email = ? WHERE id_cliente = ?");
            $stmt->execute([$nombre, $telefono, $email, $id]);
            $mensaje = "Cliente actualizado correctamente";
        } else {
            // Crear nuevo cliente
            $stmt = $conn->prepare("INSERT INTO clientes (nombre, telefono, email, activo) VALUES (?, ?, ?, TRUE)");
            $stmt->execute([$nombre, $telefono, $email]);
            $mensaje = "Cliente creado correctamente";
        }
        
        // Redirigir al listado
        header("Location: index.php?module=clientes&action=view");
        exit();
    } catch (PDOException $e) {
        $error = "Error al guardar: " . $e->getMessage();
    }
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h3><?= $id ? 'Editar Cliente' : 'Nuevo Cliente' ?></h3>
                </div>
                
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?= htmlspecialchars($cliente['nombre'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" 
                                   value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($cliente['email'] ?? '') ?>">
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?module=clientes&action=view" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times"></i> Cancelar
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