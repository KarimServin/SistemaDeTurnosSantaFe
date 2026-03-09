<?php
/**
 * Clase base Controller - Todos los controladores deben extender de esta clase
 */

abstract class ControladorBase {
    
    /**
     * Cargar una vista
     */
    protected function cargarVista($nombreVista, $datos = []) {
        // Hacer disponibles las variables en el scope de la vista
        extract($datos);
        
        // Incluir ViewHelper si no está ya cargado
        if (!class_exists('ViewHelper')) {
            require_once APP_PATH . '/core/ViewHelper.php';
        }
        
        $rutaVista = VIEWS_PATH . '/' . $nombreVista . '.php';
        
        if (file_exists($rutaVista)) {
            require_once $rutaVista;
        } else {
            die("Vista no encontrada: $nombreVista");
        }
    }

    /**
     * Incluir un partial
     */
    protected function incluirPartial($nombrePartial, $datos = []) {
        extract($datos);
        $rutaPartial = VIEWS_PATH . '/partials/' . $nombrePartial . '.php';
        
        if (file_exists($rutaPartial)) {
            require_once $rutaPartial;
        }
    }

    /**
     * Enviar respuesta JSON
     */
    protected function respuestaJson($datos, $codigoHttp = 200) {
        http_response_code($codigoHttp);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Obtener datos del cuerpo de la petición
     */
    protected function obtenerDatosPeticion() {
        $datos = json_decode(file_get_contents('php://input'), true);
        return $datos ?: $_POST;
    }

    /**
     * Validar campos requeridos
     */
    protected function validarCampos($datos, $camposRequeridos) {
        $faltantes = [];
        
        foreach ($camposRequeridos as $campo) {
            if (empty($datos[$campo])) {
                $faltantes[] = $campo;
            }
        }
        
        return $faltantes;
    }
}
?>
