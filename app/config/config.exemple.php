<?php
/**
 * Configuración de la aplicación
 */

// Configuración de la base de datos (Completar con tus datos locales)
define('DB_HOST', 'tu_host_aqui');
define('DB_NAME', 'tu_base_de_datos');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Turnos');
define('APP_URL', 'http://localhost');

// Zona horaria
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Rutas de la aplicación
define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('VIEWS_PATH', APP_PATH . '/views');
define('CONTROLLERS_PATH', APP_PATH . '/Presentation/Controllers');
define('CORE_PATH', APP_PATH . '/core');
// Legacy paths por compatibilidad temporal
define('MODELS_PATH', APP_PATH . '/models');

// Opcional: Strict Error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');
