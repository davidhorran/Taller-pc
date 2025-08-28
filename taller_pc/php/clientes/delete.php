<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // Borrado lógico (no eliminación física)
        $stmt = $conn->prepare("UPDATE clientes SET activo = FALSE, fecha_eliminacion = NOW() WHERE id_cliente = ?");
        $stmt->execute([$id]);
        
        $_SESSION['mensaje'] = "Cliente eliminado correctamente (borrado lógico)";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al eliminar cliente: " . $e->getMessage();
    }
}

header("Location: index.php?module=clientes&action=view");
exit();