<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $conn->prepare("UPDATE inventario SET activo = FALSE, fecha_eliminacion = NOW() WHERE id_pieza = ?");
        $stmt->execute([$id]);
        
        $_SESSION['mensaje'] = "Pieza eliminada del inventario correctamente";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al eliminar pieza: " . $e->getMessage();
    }
}

header("Location: index.php?module=inventario&action=view");
exit();