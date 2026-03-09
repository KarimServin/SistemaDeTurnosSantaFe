<?php
/**
 * Vista principal de turnos
 */

// Incluir helpers
require_once APP_PATH . '/core/ViewHelper.php';

// Iniciar buffer de salida para capturar el contenido
ob_start();
?>

<h1>📅 <?php echo APP_NAME; ?></h1>

<div id="mensaje"></div>

<div class="tabs-navegacion">
    <button id="tab-emitir" class="boton boton-primario active" onclick="mostrarSeccion('emitir')">Emitir Turno</button>
    <button id="tab-consultar" class="boton" onclick="mostrarSeccion('consultar')">Consultar Turnos</button>
</div>

<div id="seccion-emitir" class="seccion-ui">
    <?php include APP_PATH . '/views/partials/formulario-turno.php'; ?>
</div>

<div id="seccion-consultar" class="seccion-ui" style="display: none;">
    <?php include APP_PATH . '/views/partials/filtros-turnos.php'; ?>
    
    <?php include APP_PATH . '/views/partials/tabla-turnos.php'; ?>
</div>

<?php
// Capturar el contenido
$contenido = ob_get_clean();

// Cargar el layout
include APP_PATH . '/views/layouts/base.php';
?>