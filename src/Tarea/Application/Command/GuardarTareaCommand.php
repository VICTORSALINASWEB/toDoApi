<?php

namespace App\Tarea\Application\Command;

final class GuardarTareaCommand
{
    public function __construct(
        public readonly ?int $idTarea,
        public readonly int $idUsuario,
        public readonly string $titulo,
        public readonly ?string $descripcion,
        public readonly int $prioridad,
    ) {}
}
