<?php
function mostrarMenu() {
    $current = $_GET['module'] ?? 'clientes';
    
    echo '<nav style="background:#343a40; padding:10px; display:flex; align-items:center; justify-content: space-between;">
        <!-- Logo + Nombre -->
        <div style="display:flex; align-items:center;">
            <img src="assets/images/logo.png" alt="Logo" height="40" style="margin-right:15px;">
            <span style="color:white; font-weight:bold; font-size:1.2rem;">Taller PC</span>
        </div>
        
        <!-- Opciones de menú -->
        <div>
            <a href="?module=clientes&action=view" 
               style="color:'.($current=='clientes'?'white':'#adb5bd').'; margin:0 10px; text-decoration:none; font-weight:500;">
               <i class="fas fa-users"></i> Clientes
            </a>
            <a href="?module=equipos&action=view" 
               style="color:'.($current=='equipos'?'white':'#adb5bd').'; margin:0 10px; text-decoration:none; font-weight:500;">
               <i class="fas fa-laptop"></i> Equipos
            </a>
            <a href="?module=inventario&action=view" 
               style="color:'.($current=='inventario'?'white':'#adb5bd').'; margin:0 10px; text-decoration:none; font-weight:500;">
               <i class="fas fa-boxes"></i> Inventario
            </a>
            <a href="?module=reparaciones&action=view" 
               style="color:'.($current=='reparaciones'?'white':'#adb5bd').'; margin:0 10px; text-decoration:none; font-weight:500;">
               <i class="fas fa-tools"></i> Reparaciones
            </a>
            <a href="?module=tickets&action=view" 
               style="color:'.($current=='tickets'?'white':'#adb5bd').'; margin:0 10px; text-decoration:none; font-weight:500;">
               <i class="fas fa-ticket-alt"></i> Tickets
            </a>
        </div>
    </nav>';
}
?>