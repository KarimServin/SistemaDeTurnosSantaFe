<?php
declare(strict_types=1);

namespace Tests\Unit\Domain;

use PHPUnit\Framework\TestCase;
use App\Domain\Entities\Turno;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\EstadoTurno;
use App\Domain\Exceptions\DomainException;
use DateTimeImmutable;

class TurnoTest extends TestCase
{
    private function crearTurnoValido(): Turno
    {
        return new Turno(
            1,
            'Juan Perez',
            new Email('juan@ejemplo.com'),
            '12345678',
            new DateTimeImmutable('2026-03-10'),
            '10:00',
            'Consulta Médica',
            new EstadoTurno(EstadoTurno::PENDIENTE)
        );
    }

    public function testPuedeCrearTurnoValido(): void
    {
        $turno = $this->crearTurnoValido();
        $this->assertEquals('Juan Perez', $turno->getNombre());
        $this->assertEquals(EstadoTurno::PENDIENTE, $turno->getEstado()->getValue());
    }

    public function testLanzaExcepcionSiNombreEstaVacio(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage("El nombre es requerido");

        new Turno(
            1,
            '  ', // Vacío
            new Email('juan@ejemplo.com'),
            '12345678',
            new DateTimeImmutable('2026-03-10'),
            '10:00',
            'Consulta',
            new EstadoTurno(EstadoTurno::PENDIENTE)
        );
    }

    public function testPuedeCancelarTurnoPendiente(): void
    {
        $turno = $this->crearTurnoValido();
        $turno->cancelar();
        $this->assertEquals(EstadoTurno::CANCELADO, $turno->getEstado()->getValue());
    }

    public function testNoPuedeCancelarTurnoCompletado(): void
    {
        $turno = new Turno(
            1, 'Juan Perez', new Email('juan@ejemplo.com'), '12345678',
            new DateTimeImmutable('2026-03-10'), '10:00', 'Consulta',
            new EstadoTurno(EstadoTurno::COMPLETADO)
        );

        $this->expectException(DomainException::class);
        $turno->cancelar();
    }

    public function testPuedeReprogramarTurno(): void
    {
        $turno = $this->crearTurnoValido();
        $nuevaFecha = new DateTimeImmutable('2026-03-15');
        
        $turno->reprogramar($nuevaFecha, '15:30');

        $this->assertEquals('2026-03-15', $turno->getFecha()->format('Y-m-d'));
        $this->assertEquals('15:30', $turno->getHora());
        $this->assertEquals(EstadoTurno::PENDIENTE, $turno->getEstado()->getValue());
    }
}
