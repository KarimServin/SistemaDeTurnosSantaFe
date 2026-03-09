<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entities\Turno;
use App\Domain\ValueObjects\Email;
use App\Domain\Repositories\TurnoRepositoryInterface;
use PDO;
use DateTimeImmutable;

class TurnoRepositoryMySQL implements TurnoRepositoryInterface
{
    private PDO $db;
    private string $tabla = 'turnos';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function crear(Turno $turno): int
    {
        $sql = "INSERT INTO {$this->tabla} (dni, nombre, email, telefono, fecha, hora) 
                VALUES (:dni, :nombre, :email, :telefono, :fecha, :hora)";
        
        $sentencia = $this->db->prepare($sql);
        $sentencia->execute([
            ':dni'      => $turno->getDni(),
            ':nombre'   => $turno->getNombre(),
            ':email'    => $turno->getEmail()->getValue(),
            ':telefono' => $turno->getTelefono(),
            ':fecha'    => $turno->getFecha()->format('Y-m-d'),
            ':hora'     => $turno->getHora()
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function actualizar(Turno $turno): bool
    {
        if ($turno->getId() === null) {
            return false;
        }

        $sql = "UPDATE {$this->tabla} SET 
                dni = :dni,
                nombre = :nombre,
                email = :email,
                telefono = :telefono,
                fecha = :fecha,
                hora = :hora
                WHERE id = :id";
        
        $sentencia = $this->db->prepare($sql);
        
        return $sentencia->execute([
            ':id'       => $turno->getId(),
            ':dni'      => $turno->getDni(),
            ':nombre'   => $turno->getNombre(),
            ':email'    => $turno->getEmail()->getValue(),
            ':telefono' => $turno->getTelefono(),
            ':fecha'    => $turno->getFecha()->format('Y-m-d'),
            ':hora'     => $turno->getHora()
        ]);
    }

    public function obtenerPorId(int $id): ?Turno
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE id = :id";
        $sentencia = $this->db->prepare($sql);
        $sentencia->execute([':id' => $id]);

        $fila = $sentencia->fetch(PDO::FETCH_ASSOC);
        
        if ($fila) {
            return $this->mapearAFila($fila);
        }
        
        return null;
    }

    public function obtenerTodos(array $filtros = []): array
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE 1=1";
        $parametros = [];

        if (!empty($filtros['fecha'])) {
            $sql .= " AND fecha = :fecha";
            $parametros[':fecha'] = $filtros['fecha'];
        }

        if (!empty($filtros['dni'])) {
            $sql .= " AND dni = :dni";
            $parametros[':dni'] = $filtros['dni'];
        }

        if (!empty($filtros['email'])) {
            $sql .= " AND email = :email";
            $parametros[':email'] = $filtros['email'];
        }

        $sql .= " ORDER BY fecha ASC, hora ASC";

        $sentencia = $this->db->prepare($sql);
        $sentencia->execute($parametros);

        $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        
        $turnos = [];
        foreach ($resultados as $fila) {
            $turnos[] = $this->mapearAFila($fila);
        }
        
        return $turnos;
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM {$this->tabla} WHERE id = :id";
        $sentencia = $this->db->prepare($sql);
        return $sentencia->execute([':id' => $id]);
    }

    public function horarioDisponible(DateTimeImmutable $fecha, string $hora, ?int $excluirId = null): bool
    {
        $sql = "SELECT COUNT(*) as cantidad FROM {$this->tabla} 
                WHERE fecha = :fecha AND hora = :hora";
        
        $parametros = [
            ':fecha' => $fecha->format('Y-m-d'),
            ':hora'  => $hora
        ];
        
        if ($excluirId !== null) {
            $sql .= " AND id != :excluir_id";
            $parametros[':excluir_id'] = $excluirId;
        }
        
        $sentencia = $this->db->prepare($sql);
        $sentencia->execute($parametros);

        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
        return (int) $resultado['cantidad'] === 0;
    }

    private function mapearAFila(array $fila): Turno
    {
        return new Turno(
            (int) $fila['id'],
            $fila['dni'],
            $fila['nombre'],
            new Email($fila['email']),
            $fila['telefono'],
            new DateTimeImmutable($fila['fecha']),
            $fila['hora'],
            isset($fila['creado_en']) ? new DateTimeImmutable($fila['creado_en']) : null,
            isset($fila['actualizado_en']) ? new DateTimeImmutable($fila['actualizado_en']) : null
        );
    }
}
