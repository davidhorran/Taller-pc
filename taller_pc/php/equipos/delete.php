<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $conn->prepare("UPDATE equipos SET activo = FALSE, fecha_eliminacion = NOW() WHERE id_equipo = ?");
        $stmt->execute([$id]);
        
        $_SESSION['mensaje'] = "Equipo eliminado correctamente";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al eliminar equipo: " . $e->getMessage();
    }
}

header("Location: index.php?module=equipos&action=view");
exit();