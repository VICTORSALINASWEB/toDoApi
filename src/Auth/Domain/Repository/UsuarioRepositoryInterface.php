<?php

namespace App\Auth\Domain\Repository;

use App\Auth\Domain\Entity\Usuario;

interface UsuarioRepositoryInterface
{
    /**
     * Registra un nuevo usuario. Lanza \DomainException si el usuario ya existe.
     */
    public function registrar(string $usuario, string $contrasenaHash): Usuario;

    /**
     * Busca un usuario por su nombre de usuario. Devuelve null si no existe.
     */
    public function buscarPorUsuario(string $usuario): ?Usuario;
}
