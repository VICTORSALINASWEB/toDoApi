<?php

namespace App\Tarea\Application\Query;

use App\Tarea\Domain\Entity\Tarea;
use App\Tarea\Domain\Repository\TareaRepositoryInterface;

final class ObtenerTareaHandler
{
    public function __construct(
        private TareaRepositoryInterface $repository
    ) {}

    public function handle(ObtenerTareaQuery $query): ?Tarea
    {
        return $this->repository->obtenerPorUsuario($query->idTarea, $query->idUsuario);
    }
}
