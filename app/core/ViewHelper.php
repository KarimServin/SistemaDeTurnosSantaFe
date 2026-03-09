<?php
/**
 * Helper para vistas - Funciones auxiliares para renderizar elementos comunes
 */

class ViewHelper {
    
    /**
     * Generar un mensaje de alerta
     */
    public static function alerta($mensaje, $tipo = 'info') {
        $clase = 'alerta alerta-' . $tipo;
        return "<div class='{$clase}'>{$mensaje}</div>";
    }

    /**
     * Generar un botón
     */
    public static function boton($texto, $tipo = 'primario', $onclick = '', $atributos = '') {
        $onclickAttr = $onclick ? "onclick='{$onclick}'" : '';
        $clasesFinales = "boton boton-{$tipo}";
        $atributosFinales = trim("class='{$clasesFinales}' {$onclickAttr} {$atributos}");
        return "<button {$atributosFinales}>{$texto}</button>";
    }

    /**
     * Generar un campo de formulario
     */
    public static function campoFormulario($tipo, $nombre, $etiqueta, $valor = '', $requerido = false, $opciones = []) {
        $html = "<div class='grupo-formulario'>";
        $html .= "<label for='{$nombre}'>{$etiqueta}" . ($requerido ? ' *' : '') . "</label>";
        
        $atributosExtraUrl = '';
        if (isset($opciones['atributos']) && is_array($opciones['atributos'])) {
            foreach ($opciones['atributos'] as $attr => $val) {
                $atributosExtraUrl .= " {$attr}='{$val}'";
            }
        }

        $html5Lang = $requerido ? "required title='Complete este campo' oninvalid=\"this.setCustomValidity('Complete este campo')\" oninput=\"this.setCustomValidity('')\"" : "";

        switch ($tipo) {
            case 'text':
            case 'email':
            case 'tel':
            case 'date':
            case 'time':
                $html .= "<input type='{$tipo}' id='{$nombre}' name='{$nombre}' value='{$valor}' {$html5Lang} {$atributosExtraUrl}>";
                break;
                
            case 'textarea':
                $html .= "<textarea id='{$nombre}' name='{$nombre}' {$html5Lang} {$atributosExtraUrl}>{$valor}</textarea>";
                break;
                
            case 'select':
                $html .= "<select id='{$nombre}' name='{$nombre}'>";
                if (isset($opciones['opciones']) && is_array($opciones['opciones'])) {
                    foreach ($opciones['opciones'] as $valorOpcion => $textoOpcion) {
                        $selected = ($valor == $valorOpcion) ? 'selected' : '';
                        $html .= "<option value='{$valorOpcion}' {$selected}>{$textoOpcion}</option>";
                    }
                }
                $html .= "</select>";
                break;
        }
        
        $html .= "</div>";
        return $html;
    }

    /**
     * Generar badge de estado
     */
    public static function badgeEstado($estado) {
        $textos = [
            'pendiente' => 'Pendiente',
            'confirmado' => 'Confirmado',
            'cancelado' => 'Cancelado',
            'completado' => 'Completado'
        ];
        
        $texto = $textos[$estado] ?? $estado;
        return "<span class='estado estado-{$estado}'>{$texto}</span>";
    }

    /**
     * Generar URL de asset
     */
    public static function asset($ruta) {
        $rutaLimpia = ltrim($ruta, '/');
        $rutaFisica = PUBLIC_PATH . '/' . $rutaLimpia;
        $v = file_exists($rutaFisica) ? filemtime($rutaFisica) : time();
        
        // Asumimos que el document root es la carpeta 'public'
        return '/' . $rutaLimpia . '?v=' . $v;
    }

    /**
     * Escapar HTML
     */
    public static function e($texto) {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}
?>
