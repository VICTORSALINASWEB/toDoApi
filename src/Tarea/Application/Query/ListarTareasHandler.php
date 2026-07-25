<?php

namespace App\Tarea\Application\Query;

use App\Tarea\Domain\Repository\TareaRepositoryInterface;

final class ListarTareasHandler
{
    public function __construct(
        private TareaRepositoryInterface $repository
    ) {}

    /** @return \App\Tarea\Domain\Entity\Tarea[] */
    public function handle(ListarTareasQuery $query): array
    {
        return $this->repository->listarPorUsuario($query->idUsuario);
    }
}
