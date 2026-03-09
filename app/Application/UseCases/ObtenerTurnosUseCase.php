<?php
declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Repositories\TurnoRepositoryInterface;

class ObtenerTurnosUseCase
{
    private TurnoRepositoryInterface $repository;

    public function __construct(TurnoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(array $filtros = []): array
    {
        return $this->repository->obtenerTodos($filtros);
    }
}
