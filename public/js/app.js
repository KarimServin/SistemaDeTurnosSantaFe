/**
 * Aplicación principal de JavaScript para el sistema de turnos
 */

// Clase para manejar la gestión de turnos
class TurnoApp {
    constructor() {
        this.apiUrl = '/api/turnos';
        this.inicializar();
    }

    inicializar() {
        // Establecer fecha mínima a hoy
        const fechaInput = document.getElementById('fecha');
        if (fechaInput) {
            fechaInput.min = new Date().toISOString().split('T')[0];
        }

        // Cargar turnos al cargar la página
        this.cargarTurnos();

        // Configurar evento del formulario
        const formulario = document.getElementById('formulario-turno');
        if (formulario) {
            formulario.addEventListener('submit', (e) => this.manejarEnvioFormulario(e));
        }
    }

    manejarEnvioFormulario(e) {
        e.preventDefault();
        
        const datosFormulario = new FormData(e.target);
        const datos = {};
        datosFormulario.forEach((valor, clave) => {
            if (valor) datos[clave] = valor;
        });

        const turnoId = document.getElementById('turno-id').value;
        
        if (turnoId) {
            datos.id = turnoId;
            this.actualizarTurno(datos);
        } else {
            this.crearTurno(datos);
        }
    }

    crearTurno(datos) {
        datos.accion = 'crear';
        this.hacerPeticion('POST', this.apiUrl, datos)
            .then(resultado => {
                if (resultado.exito) {
                    Utilidades.mostrarComprobante(datos, resultado.id);
                    this.limpiarFormulario();
                    this.cargarTurnos();
                } else {
                    Utilidades.mostrarMensaje(resultado.mensaje || 'Error al crear el turno', 'error');
                    recargarCaptcha();
                }
            })
            .catch(error => {
                Utilidades.mostrarMensaje('Error de conexión', 'error');
                console.error('Error:', error);
                recargarCaptcha();
            });
    }

    actualizarTurno(datos) {
        datos.accion = 'actualizar';
        this.hacerPeticion('POST', this.apiUrl, datos)
            .then(resultado => {
                if (resultado.exito) {
                    Utilidades.mostrarMensaje('Turno actualizado exitosamente', 'exito');
                    this.limpiarFormulario();
                    this.cargarTurnos();
                    mostrarSeccion('consultar');
                } else {
                    Utilidades.mostrarMensaje(resultado.mensaje || 'Error al actualizar el turno', 'error');
                }
            })
            .catch(error => {
                Utilidades.mostrarMensaje('Error de conexión', 'error');
                console.error('Error:', error);
            });
    }

    cargarTurnos() {
        const filtros = this.obtenerFiltros();
        const url = this.construirUrlConFiltros(filtros);

        fetch(url, { method: 'GET', headers: { 'Content-Type': 'application/json' } })
            .then(respuesta => {
                if(respuesta.status === 403) return null; // Ignorar en modo público
                return respuesta.json();
            })
            .then(resultado => {
                if(!resultado) return;
                if (resultado.exito) {
                    this.mostrarTurnos(resultado.datos);
                } else {
                    Utilidades.mostrarMensaje('Error al cargar los turnos', 'error');
                }
            })
            .catch(error => {
                // Silenciar error en vista pública
            });
    }

    mostrarTurnos(turnos) {
        const cuerpoTabla = document.getElementById('cuerpo-tabla');
        
        if (!cuerpoTabla) return;
        
        if (turnos.length === 0) {
            cuerpoTabla.innerHTML = '<tr><td colspan="9" style="text-align: center;">No hay turnos registrados</td></tr>';
            return;
        }

        cuerpoTabla.innerHTML = turnos.map(turno => this.generarFilaTabla(turno)).join('');
    }

    generarFilaTabla(turno) {
        return `
            <tr>
                <td>${turno.id}</td>
                <td>${turno.dni}</td>
                <td>${turno.nombre}</td>
                <td>${turno.email}</td>
                <td>${turno.telefono}</td>
                <td>${turno.fecha}</td>
                <td>${turno.hora}</td>
                <td>${this.generarBotonesAcciones(turno.id)}</td>
            </tr>
        `;
    }

    generarBotonesAcciones(id) {
        return `
            <div class="acciones">
                <button class="boton boton-primario boton-pequeno" onclick="turnoApp.editarTurno(${id})">Editar</button>
                <button class="boton boton-peligro boton-pequeno" onclick="turnoApp.eliminarTurno(${id})">Eliminar</button>
            </div>
        `;
    }

    editarTurno(id) {
        this.hacerPeticion('GET', `${this.apiUrl}?id=${id}`)
            .then(resultado => {
                if (resultado.exito) {
                    this.cargarTurnoEnFormulario(resultado.datos);
                    mostrarSeccion('emitir');
                    document.querySelector('.contenedor-formulario').scrollIntoView({ behavior: 'smooth' });
                } else {
                    Utilidades.mostrarMensaje('Error al cargar el turno', 'error');
                }
            })
            .catch(error => {
                Utilidades.mostrarMensaje('Error de conexión', 'error');
                console.error('Error:', error);
            });
    }

    cargarTurnoEnFormulario(turno) {
        document.getElementById('turno-id').value = turno.id;
        document.getElementById('dni').value = turno.dni;
        document.getElementById('nombre').value = turno.nombre;
        document.getElementById('email').value = turno.email;
        document.getElementById('telefono').value = turno.telefono;
        document.getElementById('fecha').value = turno.fecha;
        document.getElementById('hora').value = turno.hora;
        document.getElementById('boton-cancelar').style.display = 'inline-block';
        document.getElementById('titulo-formulario').textContent = 'Editar Turno';
    }

    eliminarTurno(id) {
        if (!confirm('¿Está seguro de que desea eliminar este turno?')) {
            return;
        }

        this.hacerPeticion('POST', this.apiUrl, { accion: 'eliminar', id: id })
            .then(resultado => {
                if (resultado.exito) {
                    Utilidades.mostrarMensaje('Turno eliminado exitosamente', 'exito');
                    this.cargarTurnos();
                } else {
                    Utilidades.mostrarMensaje(resultado.mensaje || 'Error al eliminar el turno', 'error');
                }
            })
            .catch(error => {
                Utilidades.mostrarMensaje('Error de conexión', 'error');
                console.error('Error:', error);
            });
    }

    limpiarFormulario() {
        const formulario = document.getElementById('formulario-turno');
        if (formulario) {
            formulario.reset();
            document.getElementById('turno-id').value = '';
            document.getElementById('boton-cancelar').style.display = 'none';
            document.getElementById('titulo-formulario').textContent = 'Nuevo Turno';
            recargarCaptcha();
        }
    }

    cancelarEdicion() {
        this.limpiarFormulario();
    }

    limpiarFiltros() {
        document.getElementById('filtro-fecha').value = '';
        document.getElementById('filtro-estado').value = '';
        document.getElementById('filtro-email').value = '';
        this.cargarTurnos();
    }

    obtenerFiltros() {
        return {
            fecha: document.getElementById('filtro-fecha')?.value || '',
            estado: document.getElementById('filtro-estado')?.value || '',
            email: document.getElementById('filtro-email')?.value || ''
        };
    }

    construirUrlConFiltros(filtros) {
        let url = this.apiUrl;
        const parametros = [];

        if (filtros.fecha) parametros.push(`fecha=${filtros.fecha}`);
        if (filtros.estado) parametros.push(`estado=${filtros.estado}`);
        if (filtros.email) parametros.push(`email=${filtros.email}`);

        if (parametros.length > 0) {
            url += '?' + parametros.join('&');
        }

        return url;
    }

    hacerPeticion(metodo, url, datos = null) {
        const opciones = {
            method: metodo,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (datos && metodo === 'POST') {
            opciones.body = JSON.stringify(datos);
        }

        return fetch(url, opciones)
            .then(respuesta => respuesta.json());
    }
}

// Clase de utilidades
class Utilidades {
    static mostrarMensaje(mensaje, tipo, html = false) {
        const mensajeDiv = document.getElementById('mensaje');
        if (!mensajeDiv) return;

        mensajeDiv.className = `alerta alerta-${tipo}`;
        if(html) {
            mensajeDiv.innerHTML = mensaje;
        } else {
            mensajeDiv.textContent = mensaje;
        }
        mensajeDiv.style.display = 'block';

        if(tipo === 'error') {
            setTimeout(() => { mensajeDiv.style.display = 'none'; }, 5000);
        }
    }

    static mostrarComprobante(datos, id) {
        const html = `
            <h3>¡Turno Confirmado Exitosamente!</h3>
            <p>Se ha reservado un turno para el paciente.</p>
            <ul style="text-align:left; margin-bottom: 20px;">
                <li><strong>DNI:</strong> ${datos.dni}</li>
                <li><strong>Nombre:</strong> ${datos.nombre}</li>
                <li><strong>Fecha:</strong> ${datos.fecha}</li>
                <li><strong>Hora:</strong> ${datos.hora}</li>
            </ul>
            <div style="display:flex; gap:10px;">
                <button class="boton boton-primario" onclick="window.print()">Imprimir Recibo</button>
                <button class="boton boton-primario" onclick="TurnoApp.descargarRecibo('${datos.dni}', '${datos.nombre}', '${datos.fecha}', '${datos.hora}')">Descargar TXT</button>
                <button class="boton" onclick="document.getElementById('mensaje').style.display='none'">Cerrar</button>
            </div>
        `;
        this.mostrarMensaje(html, 'exito', true);
    }
}

TurnoApp.descargarRecibo = function(dni, nombre, fecha, hora) {
    const texto = `Comprobante de Turno\n----------------------\nDNI: ${dni}\nNombre: ${nombre}\nFecha: ${fecha}\nHora: ${hora}`;
    const blob = new Blob([texto], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Turno_${dni}_${fecha}.txt`;
    a.click();
    window.URL.revokeObjectURL(url);
};

TurnoApp.loginAdmin = function() {
    const usuario = document.getElementById('admin-user').value;
    const password = document.getElementById('admin-pass').value;

    fetch('/api/auth/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ usuario, password })
    })
    .then(respuesta => respuesta.json())
    .then(resultado => {
        if (resultado.exito) {
            window.location.reload();
        } else {
            alert(resultado.mensaje || 'Datos incorrectos');
        }
    })
    .catch(error => {
        alert('Error de conexión');
    });
};

// Funciones globales para compatibilidad con onclick
function cancelarEdicion() {
    turnoApp.cancelarEdicion();
}

function limpiarFiltros() {
    turnoApp.limpiarFiltros();
}

function cargarTurnos() {
    turnoApp.cargarTurnos();
}

function recargarCaptcha() {
    const img = document.getElementById('imagen-captcha');
    if (img) {
        img.src = '/api/captcha?rand=' + Math.random();
    }
    const inputCaptcha = document.getElementById('captcha');
    if (inputCaptcha) {
        inputCaptcha.value = '';
    }
}

function mostrarSeccion(seccion) {
    // Esconder ambas
    document.getElementById('seccion-emitir').style.display = 'none';
    document.getElementById('seccion-consultar').style.display = 'none';
    
    // Quitar active a todos los botones
    document.getElementById('tab-emitir').className = 'boton';
    document.getElementById('tab-consultar').className = 'boton';
    
    // Activar la seleccionada
    document.getElementById(`seccion-${seccion}`).style.display = 'block';
    
    // Agregar clases primary a botón activo
    const btnActivo = document.getElementById(`tab-${seccion}`);
    btnActivo.className = 'boton boton-primario active';
}

// Inicializar la aplicación cuando el DOM esté listo
let turnoApp;
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        turnoApp = new TurnoApp();
    });
} else {
    turnoApp = new TurnoApp();
}
