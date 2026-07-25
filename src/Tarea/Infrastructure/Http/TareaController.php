<?php

namespace App\Tarea\Infrastructure\Http;

use App\Tarea\Application\Command\GuardarTareaCommand;
use App\Tarea\Application\Command\GuardarTareaHandler;
use App\Tarea\Application\Command\MarcarTareaCompletadaCommand;
use App\Tarea\Application\Command\MarcarTareaCompletadaHandler;
use App\Tarea\Application\Command\EliminarTareaCommand;
use App\Tarea\Application\Command\EliminarTareaHandler;
use App\Tarea\Application\Query\ListarTareasQuery;
use App\Tarea\Application\Query\ListarTareasHandler;
use App\Tarea\Application\Query\ObtenerTareaQuery;
use App\Tarea\Application\Query\ObtenerTareaHandler;
use App\Tarea\Infrastructure\Persistence\MySqlTareaRepository;
use App\Shared\Http\JsonResponse;

final class TareaController
{
    // GET /api/tasks
    public function listar(?int $idUsuario = null): void
    {
        $handler = new ListarTareasHandler(new MySqlTareaRepository());
        $tareas = $handler->handle(new ListarTareasQuery($idUsuario));

        JsonResponse::success([
            'aTarea' => array_map(fn($t) => $t->toArray(), $tareas),
        ]);
    }

    // GET /api/tasks/{id}
    public function obtener(int $id, ?int $idUsuario = null): void
    {
        $handler = new ObtenerTareaHandler(new MySqlTareaRepository());
        $tarea = $handler->handle(new ObtenerTareaQuery($id, $idUsuario));

        if (!$tarea) {
            JsonResponse::error('Tarea no encontrada', 404);
            return;
        }

        JsonResponse::success(['obtTarea' => $tarea->toArray()]);
    }

    // POST /api/tasks
    public function crear(?int $idUsuario = null): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        $command = new GuardarTareaCommand(
            idTarea: null,
            idUsuario: $idUsuario,
            titulo: trim($body['titulo'] ?? ''),
            descripcion: $body['descripcion'] ?? null,
            prioridad: (int) ($body['prioridad'] ?? 1),
        );

        try {
            $handler = new GuardarTareaHandler(new MySqlTareaRepository());
            $tarea = $handler->handle($command);

            JsonResponse::success(
                ['obtTarea' => $tarea->toArray()],
                'Tarea creada correctamente',
                201
            );
        } catch (\InvalidArgumentException $e) {
            JsonResponse::error($e->getMessage(), 422);
        }
    }

    // PUT /api/tasks/{id}
    public function actualizar(int $id, ?int $idUsuario = null): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        $command = new GuardarTareaCommand(
            idTarea: $id,
            idUsuario: $idUsuario,
            titulo: trim($body['titulo'] ?? ''),
            descripcion: $body['descripcion'] ?? null,
            prioridad: (int) ($body['prioridad'] ?? 1),
        );

        try {
            $handler = new GuardarTareaHandler(new MySqlTareaRepository());
            $tarea = $handler->handle($command);

            JsonResponse::success(
                ['obtTarea' => $tarea->toArray()],
                'Tarea actualizada correctamente'
            );
        } catch (\InvalidArgumentException $e) {
            JsonResponse::error($e->getMessage(), 422);
        } catch (\DomainException $e) {
            JsonResponse::error($e->getMessage(), 404);
        }
    }

    // PATCH /api/tasks/{id}/completar
    public function marcarCompletada(int $id, ?int $idUsuario = null): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $completada = (bool) ($body['completada'] ?? true);

        try {
            $handler = new MarcarTareaCompletadaHandler(new MySqlTareaRepository());
            $tarea = $handler->handle(new MarcarTareaCompletadaCommand($id, $idUsuario, $completada));

            JsonResponse::success(
                ['obtTarea' => $tarea->toArray()],
                'Estado de la tarea actualizado correctamente'
            );
        } catch (\DomainException $e) {
            JsonResponse::error($e->getMessage(), 404);
        }
    }

    // DELETE /api/tasks/{id}
    public function eliminar(int $id, ?int $idUsuario = null): void
    {
        try {
            $handler = new EliminarTareaHandler(new MySqlTareaRepository());
            $handler->handle(new EliminarTareaCommand($id, $idUsuario));

            JsonResponse::success([], 'Tarea eliminada correctamente');
        } catch (\DomainException $e) {
            JsonResponse::error($e->getMessage(), 404);
        }
    }
}
