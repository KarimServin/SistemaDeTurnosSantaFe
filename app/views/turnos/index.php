<?php
/**
 * Vista principal de turnos
 */

// Incluir helpers
require_once APP_PATH . '/core/ViewHelper.php';

// Verificar sesión
$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Iniciar buffer de salida para capturar el contenido
ob_start();
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 style="margin: 0;">📅 <?php echo APP_NAME; ?></h1>
    <?php if ($isAdmin): ?>
        <a href="/api/auth/logout" class="boton boton-peligro">Cerrar Sesión (Empleado)</a>
    <?php else: ?>
        <button onclick="document.getElementById('modal-login').style.display='flex'" class="boton">Soy Empleado</button>
    <?php endif; ?>
</div>

<div id="mensaje"></div>

<?php if ($isAdmin): ?>
<div class="tabs-navegacion">
    <button id="tab-emitir" class="boton boton-primario active" onclick="mostrarSeccion('emitir')">Emitir Turno</button>
    <button id="tab-consultar" class="boton" onclick="mostrarSeccion('consultar')">Consultar Turnos</button>
</div>
<?php endif; ?>

<div id="seccion-emitir" class="seccion-ui">
    <?php include APP_PATH . '/views/partials/formulario-turno.php'; ?>
</div>

<!-- Modal Login Admin -->
<div id="modal-login" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center; z-index: 1000;">
   <div style="background:white; padding:30px; border-radius:8px; width:300px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
       <h3 style="margin-top:0;">Acceso Empleados</h3>
       <input type="text" id="admin-user" placeholder="Usuario" style="width:100%; margin-bottom:10px; padding:8px; box-sizing: border-box;">
       <input type="password" id="admin-pass" placeholder="Contraseña" style="width:100%; margin-bottom:15px; padding:8px; box-sizing: border-box;">
       <button onclick="TurnoApp.loginAdmin()" class="boton boton-primario" style="width:100%;">Ingresar Seguros</button>
       <button onclick="document.getElementById('modal-login').style.display='none'" class="boton" style="width:100%; margin-top:10px;">Cancelar</button>
   </div>
</div>

<?php if ($isAdmin): ?>
<div id="seccion-consultar" class="seccion-ui" style="display: none;">
    <?php include APP_PATH . '/views/partials/filtros-turnos.php'; ?>
    
    <?php include APP_PATH . '/views/partials/tabla-turnos.php'; ?>
</div>
<?php endif; ?>

<?php
// Capturar el contenido
$contenido = ob_get_clean();

// Cargar el layout
include APP_PATH . '/views/layouts/base.php';
?>