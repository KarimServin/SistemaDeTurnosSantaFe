<?php
declare(strict_types=1);

namespace App\Application\UseCases;

use App\Domain\Repositories\TurnoRepositoryInterface;
use App\Domain\Exceptions\DomainException;

class CancelarTurnoUseCase
{
    private TurnoRepositoryInterface $repository;

    public function __construct(TurnoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): bool
    {
        $turno = $this->repository->obtenerPorId($id);

        if (!$turno) {
            throw new DomainException("El turno no existe.");
        }

        $turno->cancelar();

        return $this->repository->actualizar($turno);
    }
}
