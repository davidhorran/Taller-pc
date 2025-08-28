<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $conn->prepare("UPDATE reparaciones SET activo = FALSE, fecha_eliminacion = NOW() WHERE id_reparacion = ?");
        $stmt->execute([$id]);
        
        $_SESSION['mensaje'] = "Reparación eliminada correctamente";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al eliminar reparación: " . $e->getMessage();
    }
}

header("Location: index.php?module=reparaciones&action=view");
exit();