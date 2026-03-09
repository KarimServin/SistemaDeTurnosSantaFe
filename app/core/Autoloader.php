<?php
/**
 * Clase Autoloader - Carga automática de clases PSR-4 (básico)
 */

class Autoloader {
    
    public function registrar() {
        spl_autoload_register([$this, 'cargarClase']);
    }

    private function cargarClase($nombreClase) {
        $prefix = 'App\\';
        $base_dir = APP_PATH . '/';

        $len = strlen($prefix);
        if (strncmp($prefix, $nombreClase, $len) !== 0) {
            // No usa el prefijo 'App\', intentar carga legacy
            $directorios_legacy = [
                CORE_PATH,
                MODELS_PATH,
                CONTROLLERS_PATH,
                APP_PATH . '/repositories',
                APP_PATH . '/core'
            ];
            foreach ($directorios_legacy as $directorio) {
                $rutaArchivo = $directorio . '/' . $nombreClase . '.php';
                if (file_exists($rutaArchivo)) {
                    require_once $rutaArchivo;
                    return;
                }
            }
            return;
        }

        // Obtener la clase relativa
        $relative_class = substr($nombreClase, $len);

        // Reemplazar los separadores de namespace por separadores de directorio
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        // Si el archivo existe, requerirlo
        if (file_exists($file)) {
            require_once $file;
        }
    }
}
