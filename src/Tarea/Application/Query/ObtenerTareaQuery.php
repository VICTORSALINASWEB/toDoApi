<?php

namespace App\Tarea\Application\Query;

final class ObtenerTareaQuery
{
    public function __construct(
        public readonly int $idTarea,
        public readonly int $idUsuario,
    ) {}
}
