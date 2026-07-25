<?php

namespace App\Tarea\Application\Query;

final class ListarTareasQuery
{
    public function __construct(
        public readonly int $idUsuario,
    ) {}
}
