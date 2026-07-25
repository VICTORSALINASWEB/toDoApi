<?php

namespace App\Tarea\Domain\Repository;

use App\Tarea\Domain\Entity\Tarea;

interface TareaRepositoryInterface
{
    /**
     * Crea o actualiza una tarea (según si $idTarea es null).
     * Lanza \DomainException si se intenta actualizar una tarea
     * que no existe o no pertenece al usuario.
     */
    public function guardar(
        ?int $idTarea,
        int $idUsuario,
        string $titulo,
        ?string $descripcion,
        int $prioridad
    ): Tarea;

    public function marcarCompletada(int $idTarea, int $idUsuario, bool $completada): Tarea;

    public function eliminar(int $idTarea, int $idUsuario): void;

    public function listarPorUsuario(int $idUsuario): array;

    public function obtenerPorUsuario(int $idTarea, int $idUsuario): ?Tarea;
}
