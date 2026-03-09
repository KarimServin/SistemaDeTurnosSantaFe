<?php
/**
 * Punto de entrada de la aplicación
 */

// Cargar configuración
require_once dirname(__DIR__) . '/app/config/config.php';

// Cargar autoloader
require_once APP_PATH . '/core/Autoloader.php';

// Registrar autoloader
$autoloader = new Autoloader();
$autoloader->registrar();

// Iniciar sesión para el Captcha
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use App\Presentation\Controllers\TurnoController;

// Obtener la URI de la petición
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');
if (empty($uri)) {
    $uri = '/';
}

// Obtener el método HTTP
$metodo = $_SERVER['REQUEST_METHOD'];

// Crear instancia del controlador
$controlador = new TurnoController();

// Configurar rutas de assets
if (strpos($uri, '/public/') === 0 || $uri === '/public') {
    // Servir archivos estáticos mapeando /public/ a la carpeta public real
    $rutaReal = BASE_PATH . $uri;
} elseif (preg_match('/\.(css|js|png|jpg|jpeg|gif|svg)$/', $uri)) {
    $rutaReal = PUBLIC_PATH . $uri;
} else {
    $rutaReal = '';
}

if (!empty($rutaReal) && file_exists($rutaReal) && is_file($rutaReal)) {
        $extension = pathinfo($rutaReal, PATHINFO_EXTENSION);
        $tiposMime = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml'
        ];
        
        $tipoMime = $tiposMime[$extension] ?? 'application/octet-stream';
        header('Content-Type: ' . $tipoMime);
        readfile($rutaReal);
        exit;
}

// Enrutamiento simple basado en URI y método
if ($uri === '/' && $metodo === 'GET') {
    // Vista principal
    $controlador->index();
} elseif ($uri === '/api/auth/login' && $metodo === 'POST') {
    // Login Falso Admin
    $datos = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    if (($datos['usuario'] ?? '') === 'admin' && ($datos['password'] ?? '') === '1234') {
        $_SESSION['admin_logged_in'] = true;
        echo json_encode(['exito' => true, 'mensaje' => 'Bienvenido empleado']);
    } else {
        http_response_code(401);
        echo json_encode(['exito' => false, 'mensaje' => 'Credenciales inválidas']);
    }
} elseif ($uri === '/api/auth/logout' && $metodo === 'GET') {
    // Cerrar sesión
    unset($_SESSION['admin_logged_in']);
    header('Location: /');
    exit;
} elseif ($uri === '/api/captcha' && $metodo === 'GET') {
    // Generar imagen de Captcha
    $captchaService = new \App\Infrastructure\Security\CaptchaService();
    $captchaService->generarImagen();
} elseif ($uri === '/api/turnos' && $metodo === 'GET') {
    // Seguridad Nivel 5: Sólo empleados pueden listar los turnos
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        http_response_code(403);
        echo json_encode(['exito' => false, 'mensaje' => 'Acceso restringido sólo para Empleados Públicos']);
        exit;
    }

    // Obtener todos los turnos o uno por ID
    if (isset($_GET['id'])) {
        $controlador->obtenerPorId();
    } else {
        $controlador->obtenerTodos();
    }
} elseif ($uri === '/api/turnos' && $metodo === 'POST') {
    // Distinguir entre crear, actualizar y eliminar usando el parámetro 'accion'
    $datos = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $accion = $datos['accion'] ?? '';
    
    if ($accion === 'crear' || empty($accion)) {
        $controlador->crear();
    } else {
        // Acciones que requieren permisos (editar, eliminar)
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            http_response_code(403);
            echo json_encode(['exito' => false, 'mensaje' => 'Acceso restringido sólo para Empleados Públicos']);
            exit;
        }

        if ($accion === 'eliminar') {
            $controlador->eliminar();
        } elseif ($accion === 'actualizar' || isset($datos['id'])) {
            $controlador->actualizar();
        } else {
            // Por defecto, intentar crear
            $controlador->crear();
        }
    }
} else {
    // Ruta no encontrada
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['exito' => false, 'mensaje' => 'Ruta no encontrada'], JSON_UNESCAPED_UNICODE);
}
?>
