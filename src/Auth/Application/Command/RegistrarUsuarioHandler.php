<?php

namespace App\Auth\Application\Command;

use App\Auth\Domain\Entity\Usuario;
use App\Auth\Domain\Repository\UsuarioRepositoryInterface;

final class RegistrarUsuarioHandler
{
    public function __construct(
        private UsuarioRepositoryInterface $repository
    ) {}

    public function handle(RegistrarUsuarioCommand $command): Usuario
    {
        $this->validar($command);

        $contrasenaHash = password_hash($command->contrasenaPlana, PASSWORD_BCRYPT);

        return $this->repository->registrar($command->usuario, $contrasenaHash);
    }

    private function validar(RegistrarUsuarioCommand $command): void
    {
        if (mb_strlen($command->usuario) < 4) {
            throw new \InvalidArgumentException('El usuario debe tener al menos 4 caracteres');
        }

        if (mb_strlen($command->contrasenaPlana) < 6) {
            throw new \InvalidArgumentException('La contraseña debe tener al menos 6 caracteres');
        }
    }
}
