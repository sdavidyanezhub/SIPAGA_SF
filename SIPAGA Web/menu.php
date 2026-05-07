<?php
// 1. FUNDAMENTAL: Asegurar que la sesión esté activa para leer el rol
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Capturar el rol directamente de la sesión
$id_rol = $_SESSION['id_rol'] ?? null;

$pagina_actual = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="css/style.css">
<link rel="icon" type="image/jpeg" href="img/logo.jpg">

<?php if ($pagina_actual == 'menu.php'): ?>

<div class="menu-full-container">
    <div class="menu-header-center">
        <h2 style="color: white; font-weight: 800; margin: 0; font-size: 2.5rem;">
            SÍ<span style="color: var(--naranja-sipaga);">PAGA</span>
        </h2>
        <p style="color: rgba(255,255,255,0.6); margin-top: 10px;">Panel de Control</p>
    </div>
    
    <div class="menu-grid-horizontal">
        <a href="dashboard.php" class="menu-card-item">
            <i class="fas fa-house-user"></i>
            <span>Pantalla inicial</span>
        </a>

        <?php if(in_array($id_rol, [1, 4, 5])): ?>
            <a href="ventas.php" class="menu-card-item">
                <i class="fas fa-cash-register"></i>
                <span>Ventas</span>
            </a>
            <a href="devoluciones.php" class="menu-card-item">
                <i class="fas fa-exchange-alt"></i>
                <span>Devoluciones</span>
            </a>
            <a href="devolucion_agencia.php" class="menu-card-item">
                <i class="fas fa-warehouse"></i>
                <span>Devolución Agencia</span>
            </a>
        <?php endif; ?>

        <?php if(in_array($id_rol, [1, 2, 3, 4])): ?>
            <a href="recaudos.php" class="menu-card-item">
                <i class="fas fa-hand-holding-dollar"></i>
                <span>Gestión de Recaudos</span>
            </a>
        <?php endif; ?>

        <a href="tickets.php" class="menu-card-item">
            <i class="fas fa-clipboard-list"></i>
            <span>Solicitudes</span>
        </a>

        <?php if($id_rol == 1): ?>
            <a href="estadisticas.php" class="menu-card-item card-highlight">
                <i class="fas fa-chart-line"></i>
                <span>Estadísticas</span>
            </a>
            <a href="directorio.php" class="menu-card-item">
                <i class="fas fa-address-book"></i>
                <span>Directorio</span>
            </a>
            <a href="rrhh.php" class="menu-card-item">
                <i class="fas fa-users-cog"></i>
                <span>RRHH</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="menu-footer-center">
        <a href="logout.php" class="btn-logout-minimal">
            <i class="fas fa-power-off"></i> FINALIZAR SESIÓN
        </a>
    </div>
</div>

<?php else: ?>
    <nav class="nav-minimalista">
        <a href="menu.php" class="btn-volver-panel">
            <i class="fas fa-chevron-left"></i> Volver al Panel
        </a>
        <div class="logo-mini">
            <span style="color: white; font-weight: 800;">SÍ<span style="color: var(--naranja-sipaga);">PAGA</span></span>
        </div>
    </nav>
<?php endif; ?>