<?php
declare(strict_types=1);

namespace Tests\Integration\Infrastructure;

use PHPUnit\Framework\TestCase;
use App\Infrastructure\Database\BaseDeDatos;
use App\Infrastructure\Persistence\TurnoRepositoryMySQL;
use App\Domain\Entities\Turno;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\EstadoTurno;
use DateTimeImmutable;

class TurnoRepositoryMySQLTest extends TestCase
{
    private TurnoRepositoryMySQL $repository;
    private static \PDO $db;

    public static function setUpBeforeClass(): void
    {
        // Se ejecuta contra la base local "sistema_turnos"
        self::$db = BaseDeDatos::obtenerInstancia()->obtenerConexion();
        
        // Limpiamos los turnos para la prueba o corremos en transacciones
        self::$db->beginTransaction();
    }

    public static function tearDownAfterClass(): void
    {
        // Revertimos cambios para no afectar data real
        self::$db->rollBack();
    }

    protected function setUp(): void
    {
        $this->repository = new TurnoRepositoryMySQL(self::$db);
    }

    public function testPuedeCrearYObtenerTurno(): void
    {
        $fecha = new DateTimeImmutable('2028-10-15');
        
        $turno = new Turno(
            null,
            'Test Usuario',
            new Email('test@ejemplo.com'),
            '123123',
            $fecha,
            '10:30',
            'Cardiología',
            new EstadoTurno(EstadoTurno::PENDIENTE)
        );

        $id = $this->repository->crear($turno);
        
        $this->assertGreaterThan(0, $id);

        $turnoRecuperado = $this->repository->obtenerPorId($id);

        $this->assertNotNull($turnoRecuperado);
        $this->assertEquals('Test Usuario', $turnoRecuperado->getNombre());
        $this->assertEquals('test@ejemplo.com', $turnoRecuperado->getEmail()->getValue());
        
        // MySQL time type returns with seconds (HH:MM:SS)
        $horaBD = $turnoRecuperado->getHora();
        if (strlen($horaBD) > 5) {
            $horaBD = substr($horaBD, 0, 5); // get HH:MM
        }
        $this->assertEquals('10:30', $horaBD);
    }

    public function testVerificarHorarioDisponible(): void
    {
        $fecha = new DateTimeImmutable('2026-04-01');
        
        $turno = new Turno(null, 'A', new Email('a@a.com'), '1', $fecha, '09:00', 'X', new EstadoTurno(EstadoTurno::PENDIENTE));
        $this->repository->crear($turno);

        // Ya hay turno a las 09:00
        $disponible = $this->repository->horarioDisponible($fecha, '09:00');
        $this->assertFalse($disponible);

        // Libre a las 10:00
        $disponible2 = $this->repository->horarioDisponible($fecha, '10:00');
        $this->assertTrue($disponible2);
    }
}
