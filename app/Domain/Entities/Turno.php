<?php
declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\EstadoTurno;
use App\Domain\Exceptions\DomainException;
use DateTimeImmutable;

class Turno
{
    private ?int $id;
    private string $dni;
    private string $nombre;
    private Email $email;
    private string $telefono;
    private DateTimeImmutable $fecha;
    private string $hora; 
    private ?DateTimeImmutable $creadoEn;
    private ?DateTimeImmutable $actualizadoEn;

    public function __construct(
        ?int $id,
        string $dni,
        string $nombre,
        Email $email,
        string $telefono,
        DateTimeImmutable $fecha,
        string $hora,
        ?DateTimeImmutable $creadoEn = null,
        ?DateTimeImmutable $actualizadoEn = null
    ) {
        $dniLimpio = str_replace(['.', '-', ' '], '', $dni);
        if (empty(trim($dniLimpio))) {
            throw new DomainException("El DNI es requerido");
        }
        if (empty(trim($nombre))) {
            throw new DomainException("El nombre es requerido");
        }
        if (empty(trim($telefono))) {
            throw new DomainException("El teléfono es requerido");
        }

        $this->id = $id;
        $this->dni = $dniLimpio;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->fecha = $fecha;
        $this->hora = $hora;
        $this->creadoEn = $creadoEn;
        $this->actualizadoEn = $actualizadoEn;
    }

    public function reprogramar(DateTimeImmutable $nuevaFecha, string $nuevaHora): void
    {
        $this->fecha = $nuevaFecha;
        $this->hora = $nuevaHora;
    }

    // Getters

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDni(): string
    {
        return $this->dni;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }

    public function getFecha(): DateTimeImmutable
    {
        return $this->fecha;
    }

    public function getHora(): string
    {
        return $this->hora;
    }

    public function getCreadoEn(): ?DateTimeImmutable
    {
        return $this->creadoEn;
    }

    public function getActualizadoEn(): ?DateTimeImmutable
    {
        return $this->actualizadoEn;
    }
}
