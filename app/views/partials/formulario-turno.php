<div class="contenedor-formulario">
    <h2 id="titulo-formulario">Nuevo Turno</h2>
    <form id="formulario-turno">
        <input type="hidden" id="turno-id" name="id">
        
        <div class="fila-formulario">
            <?php echo ViewHelper::campoFormulario('text', 'dni', 'DNI', '', true, ['atributos' => ['placeholder' => 'Ej: 34567890', 'pattern' => '[0-9\.\-]+', 'title' => 'Ingrese un DNI válido']]); ?>
            <?php echo ViewHelper::campoFormulario('text', 'nombre', 'Nombre completo', '', true); ?>
            <?php echo ViewHelper::campoFormulario('email', 'email', 'Correo electrónico', '', true); ?>
        </div>

        <div class="fila-formulario">
            <?php echo ViewHelper::campoFormulario('tel', 'telefono', 'Teléfono / Celular', '', true); ?>
            <?php echo ViewHelper::campoFormulario('date', 'fecha', 'Fecha solicitada', '', true, ['atributos' => ['min' => date('Y-m-d')]]); ?>
            <?php echo ViewHelper::campoFormulario('time', 'hora', 'Hora (08:00 a 13:00 hs)', '', true, ['atributos' => ['min' => '08:00', 'max' => '13:00']]); ?>
        </div>
        
        <div class="fila-formulario">
            <div class="grupo-formulario captcha-container" style="display: flex; flex-direction: row; align-items: flex-end; gap: 10px;">
                <img src="/api/captcha" id="imagen-captcha" alt="CAPTCHA" style="border: 1px solid #ccc; border-radius: 4px; height: 40px; cursor: pointer;" onclick="recargarCaptcha()" title="Haz clic para cambiar la imagen">
                <?php echo ViewHelper::campoFormulario('text', 'captcha', 'Escriba el código de la imagen*', '', true); ?>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="boton boton-primario">Guardar Turno</button>
            <button type="button" class="boton boton-peligro" id="boton-cancelar" style="display: none;" onclick="cancelarEdicion()">Cancelar</button>
        </div>
    </form>
</div>
