<?php
declare(strict_types=1);

namespace App\Presentation\Controllers;

use App\Application\DTOs\CrearTurnoDTO;
use App\Application\UseCases\CrearTurnoUseCase;
use App\Application\UseCases\ObtenerTurnosUseCase;
use App\Application\UseCases\CancelarTurnoUseCase;
use App\Infrastructure\Persistence\TurnoRepositoryMySQL;
use App\Infrastructure\Database\BaseDeDatos;
use App\Infrastructure\Security\CaptchaService;
use App\Domain\Exceptions\DomainException;
use App\Infrastructure\Security\RateLimiter;
use Exception;
use ControladorBase;

class TurnoController extends ControladorBase
{
    private TurnoRepositoryMySQL $repository;

    public function __construct()
    {
        // Dependency Injection can be improved with a Container, but instantiating here for simplicity
        $db = BaseDeDatos::obtenerInstancia()->obtenerConexion();
        $this->repository = new TurnoRepositoryMySQL($db);
    }

    public function index()
    {
        $this->cargarVista('turnos/index');
    }

    public function obtenerTodos()
    {
        try {
            $filtros = [];
            if (isset($_GET['fecha'])) $filtros['fecha'] = $_GET['fecha'];
            if (isset($_GET['estado'])) $filtros['estado'] = $_GET['estado'];
            if (isset($_GET['email'])) $filtros['email'] = $_GET['email'];

            $useCase = new ObtenerTurnosUseCase($this->repository);
            $turnos = $useCase->execute($filtros);
            
            // Map Entity to Array for JSON Response
            $datos = array_map(function($turno) {
                return [
                    'id' => $turno->getId(),
                    'dni' => $turno->getDni(),
                    'nombre' => $turno->getNombre(),
                    'email' => $turno->getEmail()->getValue(),
                    'telefono' => $turno->getTelefono(),
                    'fecha' => $turno->getFecha()->format('Y-m-d'),
                    'hora' => $turno->getHora()
                ];
            }, $turnos);
            
            $this->respuestaJson([
                'exito' => true,
                'datos' => $datos
            ]);
        } catch (Exception $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    public function obtenerPorId()
    {
        try {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
            if (!$id) {
                $this->respuestaJson(['exito' => false, 'mensaje' => 'ID requerido'], 400);
            }

            $turno = $this->repository->obtenerPorId($id);
            if (!$turno) {
                $this->respuestaJson(['exito' => false, 'mensaje' => 'Turno no encontrado'], 404);
            }

            $this->respuestaJson([
                'exito' => true,
                'datos' => [
                    'dni' => $turno->getDni(),
                    'nombre' => $turno->getNombre(),
                    'email' => $turno->getEmail()->getValue(),
                    'telefono' => $turno->getTelefono(),
                    'fecha' => $turno->getFecha()->format('Y-m-d'),
                    'hora' => $turno->getHora()
                ]
            ]);
        } catch (Exception $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    public function crear()
    {
        try {
            // Medida de seguridad: Rate Limiting (Ignorar loopback para testing)
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'ip_desconocida';
            $isLoopback = in_array($ip, ['127.0.0.1', '::1'], true);
            
            if (!$isLoopback) {
                $rateLimiter = new RateLimiter(10); // Límite de 10 creación de turnos por día
                if (!$rateLimiter->intentar($ip)) {
                    $this->respuestaJson([
                        'exito' => false,
                        'mensaje' => 'Por seguridad su conexión ha sido bloqueada. Se ha alcanzado el límite máximo de 10 solicitudes de creación por día.'
                    ], 429); // 429 Too Many Requests
                    return; // Detener ejecución
                }
            }

            $datos = $this->obtenerDatosPeticion();
            $faltantes = $this->validarCampos($datos, ['dni', 'nombre', 'email', 'telefono', 'fecha', 'hora', 'captcha']);
            
            if (!empty($faltantes)) {
                $this->respuestaJson([
                    'exito' => false,
                    'mensaje' => 'Campos requeridos faltantes: ' . implode(', ', $faltantes)
                ], 400);
            }

            // Validar restricción de horario (08:00 a 13:00)
            $horaPeticion = strtotime($datos['hora']);
            $horaApertura = strtotime('08:00');
            $horaCierre = strtotime('13:00');
            if ($horaPeticion < $horaApertura || $horaPeticion > $horaCierre) {
                $this->respuestaJson([
                    'exito' => false,
                    'mensaje' => 'El horario de atención es exclusivamente de 08:00 a 13:00 hs.'
                ], 400);
                return;
            }

            // Validar Captcha
            $captchaService = new CaptchaService();
            if (!$captchaService->validar($datos['captcha'])) {
                $this->respuestaJson([
                    'exito' => false,
                    'mensaje' => 'El código de seguridad (Captcha) es incorrecto o ha expirado.'
                ], 400);
                return;
            }

            $dto = new CrearTurnoDTO(
                $datos['dni'],
                $datos['nombre'],
                $datos['email'],
                $datos['telefono'],
                $datos['fecha'],
                $datos['hora']
            );

            $useCase = new CrearTurnoUseCase($this->repository);
            $id = $useCase->execute($dto);

            $this->respuestaJson([
                'exito' => true,
                'mensaje' => 'Turno creado exitosamente',
                'id' => $id
            ], 201);
            
        } catch (DomainException $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 400);
        } catch (Exception $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    public function actualizar()
    {
        try {
            $datos = $this->obtenerDatosPeticion();
            if (empty($datos['id'])) {
                $this->respuestaJson(['exito' => false, 'mensaje' => 'ID requerido'], 400);
                return;
            }

            $turnoPrevio = $this->repository->obtenerPorId((int)$datos['id']);
            if (!$turnoPrevio) {
                $this->respuestaJson(['exito' => false, 'mensaje' => 'Turno no encontrado'], 404);
                return;
            }

            // Validar restricción de horario (08:00 a 13:00) si existe actualización
            if (isset($datos['hora'])) {
                $horaPeticion = strtotime($datos['hora']);
                if ($horaPeticion < strtotime('08:00') || $horaPeticion > strtotime('13:00')) {
                    $this->respuestaJson([
                        'exito' => false,
                        'mensaje' => 'El horario de atención es exclusivamente de 08:00 a 13:00 hs.'
                    ], 400);
                    return;
                }
            }

            $fechaNueva = isset($datos['fecha']) ? new \DateTimeImmutable($datos['fecha']) : $turnoPrevio->getFecha();
            $horaNueva = $datos['hora'] ?? $turnoPrevio->getHora();

            if (($fechaNueva->format('Y-m-d') !== $turnoPrevio->getFecha()->format('Y-m-d') || $horaNueva !== $turnoPrevio->getHora())) {
                if (!$this->repository->horarioDisponible($fechaNueva, $horaNueva, $turnoPrevio->getId())) {
                    throw new DomainException("El horario seleccionado no está disponible");
                }
            }

            // Crear entidad fresca para actualizar
            $turnoActualizado = new \App\Domain\Entities\Turno(
                $turnoPrevio->getId(),
                $datos['dni'] ?? $turnoPrevio->getDni(),
                $datos['nombre'] ?? $turnoPrevio->getNombre(),
                new \App\Domain\ValueObjects\Email($datos['email'] ?? $turnoPrevio->getEmail()->getValue()),
                $datos['telefono'] ?? $turnoPrevio->getTelefono(),
                $fechaNueva,
                $horaNueva,
                $turnoPrevio->getCreadoEn(),
                null // Forzado para actualización
            );

            $this->repository->actualizar($turnoActualizado);

            $this->respuestaJson([
                'exito' => true,
                'mensaje' => 'Turno actualizado'
            ]);
        } catch (DomainException $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 400);
        } catch (Exception $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }

    public function eliminar()
    {
        try {
            $datos = $this->obtenerDatosPeticion();
            if (empty($datos['id'])) {
                $this->respuestaJson(['exito' => false, 'mensaje' => 'ID requerido'], 400);
            }

            $this->repository->eliminar((int)$datos['id']);
            $this->respuestaJson(['exito' => true, 'mensaje' => 'Turno eliminado exitosamente']);
        } catch (Exception $e) {
            $this->respuestaJson(['exito' => false, 'mensaje' => $e->getMessage()], 500);
        }
    }
}
