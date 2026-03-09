<?php
declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\Turno;
use DateTimeImmutable;

interface TurnoRepositoryInterface
{
    public function crear(Turno $turno): int;
    public function actualizar(Turno $turno): bool;
    public function obtenerPorId(int $id): ?Turno;
    
    /**
     * @return Turno[]
     */
    public function obtenerTodos(array $filtros = []): array;
    
    public function eliminar(int $id): bool;
    public function horarioDisponible(DateTimeImmutable $fecha, string $hora, ?int $excluirId = null): bool;
}
