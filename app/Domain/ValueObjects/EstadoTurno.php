<?php
namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\DomainException;

class EstadoTurno
{
    public const PENDIENTE = 'pendiente';
    public const CONFIRMADO = 'confirmado';
    public const CANCELADO = 'cancelado';
    public const COMPLETADO = 'completado';

    private const ESTADOS_VALIDOS = [
        self::PENDIENTE,
        self::CONFIRMADO,
        self::CANCELADO,
        self::COMPLETADO
    ];

    private string $value;

    public function __construct(string $value)
    {
        if (!in_array($value, self::ESTADOS_VALIDOS, true)) {
            throw new DomainException("El estado de turno proporcionado no es válido: {$value}");
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function esCancelado(): bool
    {
        return $this->value === self::CANCELADO;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
