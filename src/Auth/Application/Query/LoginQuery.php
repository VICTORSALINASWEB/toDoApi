<?php

namespace App\Auth\Application\Query;

final class LoginQuery
{
    public function __construct(
        public readonly string $usuario,
        public readonly string $contrasenaPlana,
    ) {}
}
