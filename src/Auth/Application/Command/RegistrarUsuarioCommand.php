<?php

namespace App\Auth\Application\Command;

final class RegistrarUsuarioCommand
{
    public function __construct(
        public readonly string $usuario,
        public readonly string $contrasenaPlana,
    ) {}
}
