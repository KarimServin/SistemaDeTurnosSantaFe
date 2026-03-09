<?php
declare(strict_types=1);

namespace App\Application\DTOs;

class CrearTurnoDTO
{
    public function __construct(
        public readonly string $dni,
        public readonly string $nombre,
        public readonly string $email,
        public readonly string $telefono,
        public readonly string $fecha,
        public readonly string $hora
    ) {}
}
