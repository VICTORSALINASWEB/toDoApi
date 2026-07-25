<?php

namespace App\Tarea\Application\Command;

use App\Tarea\Domain\Entity\Tarea;
use App\Tarea\Domain\Repository\TareaRepositoryInterface;

final class GuardarTareaHandler
{
    public function __construct(
        private TareaRepositoryInterface $repository
    ) {}

    public function handle(GuardarTareaCommand $command): Tarea
    {
        $this->validar($command);

        return $this->repository->guardar(
            $command->idTarea,
            $command->idUsuario,
            $command->titulo,
            $command->descripcion,
            $command->prioridad,
        );
    }

    private function validar(GuardarTareaCommand $command): void
    {
        if (trim($command->titulo) === '') {
            throw new \InvalidArgumentException('El título es requerido');
        }

        if ($command->prioridad < 1 || $command->prioridad > 3) {
            throw new \InvalidArgumentException('La prioridad debe estar entre 1 y 3');
        }
    }
}
