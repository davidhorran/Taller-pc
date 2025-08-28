<?php
define('BASE_PATH', __DIR__);
// index.php
require_once 'php/conexion.php';
require_once 'php/menu.php';

session_start();

// Configuración básica
define('BASE_URL', '/taller_pc/');
define('DEFAULT_MODULE', 'clientes');
define('DEFAULT_ACTION', 'view');

// Obtener módulo y acción de la URL
$module = isset($_GET['module']) ? $_GET['module'] : DEFAULT_MODULE;
$action = isset($_GET['action']) ? $_GET['action'] : DEFAULT_ACTION;

// Lista de módulos permitidos
$allowedModules = ['clientes', 'equipos', 'inventario', 'reparaciones', 'tickets'];

// Validar módulo
if (!in_array($module, $allowedModules)) {
    $module = DEFAULT_MODULE;
    $action = DEFAULT_ACTION;
}

// Construir ruta al archivo
$filePath = "php/$module/$action.php";

// Incluir cabecera HTML
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller de PC - <?php echo ucfirst($module); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { padding-top: 60px; }
        .navbar { margin-bottom: 20px; }
    </style>
</head>
<body>
    <?php mostrarMenu(); ?>
    <div class="container">
        <?php
        // Verificar si el archivo existe
        if (file_exists($filePath)) {
            require_once $filePath;
        } else {
            header("HTTP/1.0 404 Not Found");
            echo "<div class='alert alert-danger'>La página que buscas no existe.</div>";
        }
        ?>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>