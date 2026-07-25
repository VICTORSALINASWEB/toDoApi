<?php

namespace App\Tarea\Application\Command;

final class MarcarTareaCompletadaCommand
{
    public function __construct(
        public readonly int $idTarea,
        public readonly int $idUsuario,
        public readonly bool $completada,
    ) {}
}
