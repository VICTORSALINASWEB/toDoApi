<?php

namespace App\Tarea\Application\Command;

use App\Tarea\Domain\Repository\TareaRepositoryInterface;

final class EliminarTareaHandler
{
    public function __construct(
        private TareaRepositoryInterface $repository
    ) {}

    public function handle(EliminarTareaCommand $command): void
    {
        $this->repository->eliminar($command->idTarea, $command->idUsuario);
    }
}
