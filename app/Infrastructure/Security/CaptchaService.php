<?php
declare(strict_types=1);

namespace App\Infrastructure\Security;

class CaptchaService
{
    public function generarImagen(): void
    {
        // Limpiar el buffer
        if (ob_get_length()) {
            ob_clean();
        }
        
        // Crear código alfanumérico
        $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $codigo = '';
        for ($i = 0; $i < 5; $i++) {
            $codigo .= $caracteres[rand(0, strlen($caracteres) - 1)];
        }

        // Guardar en sesión
        $_SESSION['captcha'] = strtoupper($codigo);

        // Generar un SVG Nativo (No requiere librería GD)
        $ancho = 120;
        $alto = 40;
        
        $svg = '<?xml version="1.0" encoding="utf-8"?>';
        $svg .= '<svg width="'.$ancho.'" height="'.$alto.'" viewBox="0 0 '.$ancho.' '.$alto.'" xmlns="http://www.w3.org/2000/svg">';
        
        // Fondo azul institucional
        $svg .= '<rect width="'.$ancho.'" height="'.$alto.'" fill="#0a58ca" />';

        // Líneas de ruido (naranjas)
        for ($i = 0; $i < 8; $i++) {
            $x1 = rand(0, $ancho); $y1 = rand(0, $alto);
            $x2 = rand(0, $ancho); $y2 = rand(0, $alto);
            $grosor = rand(1, 3);
            $svg .= '<line x1="'.$x1.'" y1="'.$y1.'" x2="'.$x2.'" y2="'.$y2.'" stroke="#f39200" stroke-width="'.$grosor.'" opacity="0.8"/>';
        }

        // Círculos de ruido
        for ($i = 0; $i < 20; $i++) {
            $cx = rand(0, $ancho); $cy = rand(0, $alto);
            $r = rand(1, 3);
            $svg .= '<circle cx="'.$cx.'" cy="'.$cy.'" r="'.$r.'" fill="#ffffff" opacity="0.3"/>';
        }

        // Imprimir texto con rotaciones aleatorias por letra
        $x = 15;
        for ($i = 0; $i < 5; $i++) {
            $y = rand(24, 32); // Posición vertical aleatoria
            $rotacion = rand(-25, 25); // Inclinación aleatoria
            $svg .= '<text x="'.$x.'" y="'.$y.'" font-family="monospace" font-size="24" font-weight="bold" fill="#ffffff" transform="rotate('.$rotacion.' '.$x.' '.$y.')">'.$codigo[$i].'</text>';
            $x += 20; // Avance horizontal
        }

        $svg .= '</svg>';

        // Enviar encabezados SVG
        header('Content-Type: image/svg+xml; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT'); // Fecha en el pasado para evitar caché agresivo de SVG

        echo $svg;
        exit;
    }

    public function validar(string $codigoAingresar): bool
    {
        if (empty($_SESSION['captcha'])) {
            return false;
        }
        
        $valido = strtoupper(trim($codigoAingresar)) === $_SESSION['captcha'];
        unset($_SESSION['captcha']);
        
        return $valido;
    }
}
