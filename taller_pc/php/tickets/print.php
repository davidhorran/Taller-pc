<?php
require_once BASE_PATH . '/php/conexion.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("SELECT t.*, r.descripcion, r.costo, e.tipo_pc, e.marca, e.problema, c.nombre as cliente_nombre, c.telefono, c.email 
                           FROM tickets t 
                           INNER JOIN reparaciones r ON t.id_reparacion = r.id_reparacion 
                           INNER JOIN equipos e ON r.id_equipo = e.id_equipo 
                           INNER JOIN clientes c ON e.id_cliente = c.id_cliente 
                           WHERE t.id_ticket = ?");
    $stmt->execute([$id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$ticket) {
    die("Ticket no encontrado");
}

// Datos para el QR
$qrData = urlencode("Ticket: {$ticket['codigo_unico']}\nCliente: {$ticket['cliente_nombre']}\nEquipo: {$ticket['tipo_pc']} {$ticket['marca']}\nCosto: $".number_format($ticket['costo'], 2)."\nFecha: ".date('d/m/Y', strtotime($ticket['fecha_entrega'])));
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . $qrData;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?= $ticket['codigo_unico'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .ticket { border: 2px solid #000; padding: 20px; max-width: 400px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .info { margin-bottom: 15px; }
        .footer { margin-top: 20px; text-align: center; font-size: 12px; border-top: 1px dashed #000; padding-top: 10px; }
        .qr-container { text-align: center; margin: 15px 0; }
        .section { margin-bottom: 10px; padding: 8px; background-color: #f9f9f9; border-radius: 5px; }
    </style>
</head>
<body onload="window.print()">
    <div class="ticket">
        <div class="header">
            <h2>🏢 Taller de Reparaciones PC</h2>
            <h3>🎫 Ticket de Entrega</h3>
            <p><strong>Código:</strong> <span style="font-size: 1.2em; font-weight: bold;"><?= $ticket['codigo_unico'] ?></span></p>
        </div>
        
        <div class="qr-container">
            <img src="<?= $qrUrl ?>" alt="Código QR del Ticket" width="150" height="150">
            <p><small>Escanear para ver detalles</small></p>
        </div>
        
        <div class="section">
            <h4>👤 Datos del Cliente</h4>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($ticket['cliente_nombre']) ?></p>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($ticket['telefono']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($ticket['email']) ?></p>
        </div>
        
        <div class="section">
            <h4>💻 Datos del Equipo</h4>
            <p><strong>Tipo:</strong> <?= htmlspecialchars($ticket['tipo_pc']) ?></p>
            <p><strong>Marca:</strong> <?= htmlspecialchars($ticket['marca']) ?></p>
            <p><strong>Problema reportado:</strong><br><?= htmlspecialchars($ticket['problema']) ?></p>
        </div>
        
        <div class="section">
            <h4>🔧 Reparación Realizada</h4>
            <p><?= htmlspecialchars($ticket['descripcion']) ?></p>
        </div>
        
        <div class="section">
            <h4>💰 Información de Pago</h4>
            <p><strong>Costo total:</strong> <span style="font-size: 1.2em; font-weight: bold;">$<?= number_format($ticket['costo'], 2) ?></span></p>
            <p><strong>Fecha de entrega:</strong> <?= date('d/m/Y', strtotime($ticket['fecha_entrega'])) ?></p>
            <p><strong>Fecha de impresión:</strong> <?= date('d/m/Y H:i') ?></p>
        </div>
        
        <div class="footer">
            <p>✅ Equipo reparado y probado</p>
            <p>📞 Tel: 555-123-4567 | ✉️ taller@pc.com</p>
            <p>🕒 Horario: Lunes a Viernes 9:00 - 18:00</p>
            <p><small>Conserve este ticket para cualquier garantía</small></p>
        </div>
    </div>
</body>
</html>