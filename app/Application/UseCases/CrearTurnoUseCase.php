<?php
declare(strict_types=1);

namespace App\Application\UseCases;

use App\Application\DTOs\CrearTurnoDTO;
use App\Domain\Entities\Turno;
use App\Domain\ValueObjects\Email;
use App\Domain\Repositories\TurnoRepositoryInterface;
use App\Domain\Exceptions\DomainException;
use DateTimeImmutable;

class CrearTurnoUseCase
{
    private TurnoRepositoryInterface $repository;

    public function __construct(TurnoRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(CrearTurnoDTO $dto): int
    {
        $fecha = new DateTimeImmutable($dto->fecha);

        if (!$this->repository->horarioDisponible($fecha, $dto->hora)) {
            throw new DomainException("El horario seleccionado no está disponible.");
        }

        $turno = new Turno(
            null,
            $dto->dni,
            $dto->nombre,
            new Email($dto->email),
            $dto->telefono,
            $fecha,
            $dto->hora
        );

        return $this->repository->crear($turno);
    }
}
