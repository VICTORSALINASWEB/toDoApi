<?php

namespace App\Tarea\Application\Command;

use App\Tarea\Domain\Entity\Tarea;
use App\Tarea\Domain\Repository\TareaRepositoryInterface;

final class MarcarTareaCompletadaHandler
{
    public function __construct(
        private TareaRepositoryInterface $repository
    ) {}

    public function handle(MarcarTareaCompletadaCommand $command): Tarea
    {
        return $this->repository->marcarCompletada(
            $command->idTarea,
            $command->idUsuario,
            $command->completada,
        );
    }
}
