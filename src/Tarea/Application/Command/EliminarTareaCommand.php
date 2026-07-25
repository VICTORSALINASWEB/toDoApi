<?php

namespace App\Tarea\Application\Command;

final class EliminarTareaCommand
{
    public function __construct(
        public readonly int $idTarea,
        public readonly int $idUsuario,
    ) {}
}
