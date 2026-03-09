<?php
declare(strict_types=1);

namespace App\Infrastructure\Security;

class RateLimiter
{
    private string $archivo;
    private int $limiteDiario;

    public function __construct(int $limiteDiario = 10)
    {
        $this->limiteDiario = $limiteDiario;
        // Carpeta storage temporal en app/storage
        $directorio = dirname(__DIR__, 2) . '/storage';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }
        $this->archivo = $directorio . '/rate_limit.json';
    }

    /**
     * Verifica si la IP puede realizar la acción. Si puede, incrementa el contador.
     */
    public function intentar(string $ip): bool
    {
        $datos = $this->leerDatos();
        $hoy = date('Y-m-d');

        // Inicializar o resetear si es de un día anterior
        if (!isset($datos[$ip]) || $datos[$ip]['fecha'] !== $hoy) {
            $datos[$ip] = [
                'fecha' => $hoy,
                'cantidad' => 0
            ];
        }

        // Bloquear si supera el límite
        if ($datos[$ip]['cantidad'] >= $this->limiteDiario) {
            return false;
        }

        // Sumar intento y guardar
        $datos[$ip]['cantidad']++;
        $this->guardarDatos($datos);

        return true;
    }

    private function leerDatos(): array
    {
        if (!file_exists($this->archivo)) {
            return [];
        }
        $contenido = file_get_contents($this->archivo);
        return json_decode($contenido, true) ?: [];
    }

    private function guardarDatos(array $datos): void
    {
        file_put_contents($this->archivo, json_encode($datos));
    }
}
