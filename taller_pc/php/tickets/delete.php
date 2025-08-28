<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $conn->prepare("UPDATE tickets SET activo = FALSE, fecha_eliminacion = NOW() WHERE id_ticket = ?");
        $stmt->execute([$id]);
        
        $_SESSION['mensaje'] = "Ticket eliminado correctamente";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al eliminar ticket: " . $e->getMessage();
    }
}

header("Location: index.php?module=tickets&action=view");
exit();